<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Friendship;
use App\Entity\User;
use App\Enum\FriendshipStatus;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class FriendController extends AbstractController
{
    #[Route('/friends', name: 'app_friends', methods: ['GET'])]
    public function index(Request $request, #[CurrentUser] User $user, EntityManagerInterface $em): Response
    {
        $query = trim($request->query->getString('q'));
        $relationships = $em->getRepository(Friendship::class)->createQueryBuilder('f')
            ->where('f.requester = :user OR f.recipient = :user')
            ->setParameter('user', $user)
            ->orderBy('f.id', 'DESC')
            ->getQuery()->getResult();

        $linkedUsers = [$user->getId()];
        foreach ($relationships as $relationship) {
            $linkedUsers[] = $relationship->getRequester()->getId() === $user->getId()
                ? $relationship->getRecipient()->getId()
                : $relationship->getRequester()->getId();
        }

        $results = [];
        if ($query !== '' && mb_strlen($query) <= 60) {
            $prefix = strtr(User::normalizeUsername($query), ['!' => '!!', '%' => '!%', '_' => '!_']);
            $results = $em->getRepository(User::class)->createQueryBuilder('u')
                ->where("u.usernameKey LIKE :prefix ESCAPE '!'")
                ->andWhere('u.id NOT IN (:linked)')
                ->setParameter('prefix', $prefix.'%')
                ->setParameter('linked', $linkedUsers)
                ->orderBy('u.usernameKey', 'ASC')
                ->setMaxResults(20)->getQuery()->getResult();
        }

        return $this->render('friends/index.html.twig', [
            'query' => $query,
            'results' => $results,
            'relationships' => $relationships,
        ]);
    }

    #[Route('/friends/invite/{id}', name: 'app_friend_invite', methods: ['POST'])]
    public function invite(int $id, Request $request, #[CurrentUser] User $user, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('invite-friend-'.$id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $recipient = $em->find(User::class, $id);
        if ($recipient === null || $recipient->getId() === $user->getId()) {
            throw $this->createNotFoundException();
        }

        $relationship = new Friendship($user, $recipient);
        if ($em->getRepository(Friendship::class)->findOneBy(['pairKey' => $relationship->getPairKey()]) === null) {
            $em->persist($relationship);
            try {
                $em->flush();
            } catch (UniqueConstraintViolationException) {
                // Both users can send the same invitation concurrently.
            }
        }

        return $this->redirectToRoute('app_friends', status: Response::HTTP_SEE_OTHER);
    }

    #[Route('/friends/invitations/{id}/accept', name: 'app_friend_accept', methods: ['POST'])]
    public function accept(int $id, Request $request, #[CurrentUser] User $user, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('accept-friend-'.$id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $relationship = $em->getRepository(Friendship::class)->findOneBy(['id' => $id, 'recipient' => $user])
            ?? throw $this->createNotFoundException();
        if ($relationship->getStatus() === FriendshipStatus::Pending) {
            $relationship->accept();
            $em->flush();
        }

        return $this->redirectToRoute('app_friends', status: Response::HTTP_SEE_OTHER);
    }
}

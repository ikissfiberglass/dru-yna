<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Unit;
use App\Entity\User;
use App\Entity\Variable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Validator\Constraints as Assert;

final class VariableController extends AbstractController
{
    #[Route('/variables', name: 'app_variables', methods: ['GET'])]
    public function index(#[CurrentUser] User $user, EntityManagerInterface $em): Response
    {
        return $this->render('variables/index.html.twig', [
            'variables' => $em->getRepository(Variable::class)->findBy(['owner' => $user], ['name' => 'ASC', 'id' => 'ASC']),
        ]);
    }

    #[Route('/variables/new', name: 'app_variable_new', methods: ['GET', 'POST'])]
    #[Route('/variables/{id}/edit', name: 'app_variable_edit', requirements: ['id' => '\\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, #[CurrentUser] User $user, EntityManagerInterface $em, ?int $id = null): Response
    {
        $variable = $id === null ? null : $this->findOwned($em, $user, $id);
        $form = $this->createFormBuilder([
            'name' => $variable?->getName(),
            'unit' => $variable?->getUnit()->getSymbol(),
            'kind' => $variable?->getKind() ?? 'number',
        ])
            ->add('name', TextType::class, [
                'label' => 'variable.name',
                'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 100)],
            ])
            ->add('unit', TextType::class, [
                'label' => 'variable.unit',
                'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 24)],
            ])
            ->add('kind', ChoiceType::class, [
                'label' => 'variable.kind',
                'choices' => ['variable.number' => 'number', 'variable.duration' => 'duration', 'variable.count' => 'count'],
            ])
            ->getForm()->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $units = $em->getRepository(Unit::class);
            $unit = $units->findOneBy(['symbol' => $data['unit'], 'owner' => $user])
                ?? $units->findOneBy(['symbol' => $data['unit'], 'owner' => null]);
            if ($unit === null) {
                $unit = new Unit($data['unit'], $user);
                $em->persist($unit);
            }

            if ($variable === null) {
                $em->persist(new Variable($user, $data['name'], $unit, $data['kind']));
            } else {
                $variable->updateDefinition($data['name'], $unit, $data['kind']);
            }
            $em->flush();

            return $this->redirectToRoute('app_variables', status: Response::HTTP_SEE_OTHER);
        }

        return $this->render('variables/edit.html.twig', [
            'form' => $form,
            'editing' => $variable !== null,
        ]);
    }

    #[Route('/variables/{id}/delete', name: 'app_variable_confirm_delete', methods: ['GET'])]
    public function confirmDelete(int $id, #[CurrentUser] User $user, EntityManagerInterface $em): Response
    {
        return $this->render('variables/confirm_delete.html.twig', [
            'variable' => $this->findOwned($em, $user, $id),
        ]);
    }

    #[Route('/variables/{id}/delete', name: 'app_variable_delete', methods: ['POST'])]
    public function delete(int $id, Request $request, #[CurrentUser] User $user, EntityManagerInterface $em): Response
    {
        $variable = $this->findOwned($em, $user, $id);
        if (!$this->isCsrfTokenValid('delete-variable-'.$id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $em->remove($variable);
        $em->flush();

        return $this->redirectToRoute('app_variables', status: Response::HTTP_SEE_OTHER);
    }

    private function findOwned(EntityManagerInterface $em, User $user, int $id): Variable
    {
        return $em->getRepository(Variable::class)->findOneBy(['id' => $id, 'owner' => $user])
            ?? throw $this->createNotFoundException();
    }
}

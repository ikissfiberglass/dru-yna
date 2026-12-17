<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Notification\FirebaseConfiguration;
use App\Notification\NotificationRegistration;
use App\Profile\ProfileDetailsEditor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET', 'POST'])]
    public function index(
        #[CurrentUser] User $user,
        Request $request,
        ProfileDetailsEditor $details,
        FirebaseConfiguration $firebase,
        NotificationRegistration $registrations,
    ): Response {
        $goalsUrl = $this->generateUrl('app_home', ['_fragment' => 'cele']);
        $form = $details->goalsForm($user, $goalsUrl);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $details->save($user, $form)) {
            $this->addFlash('goals_success', 'dashboard.goals.saved');

            return $this->redirect($goalsUrl, Response::HTTP_SEE_OTHER);
        }

        return $this->render('home.html.twig', [
            'goalsForm' => $form,
            'firebase' => $firebase,
            'pushActive' => $registrations->isActive($user, $request->getSession()),
        ]);
    }
}

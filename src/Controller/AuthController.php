<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Delivery;
use App\Form\ClientRegistrationFormType;
use App\Form\DeliveryRegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class AuthController extends AbstractController
{
    #[Route('/login/{type}', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils, string $type = 'client'): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        $template = match($type) {
            'delivery' => 'delivery/login.html.twig',
            default => 'client/login.html.twig',
        };

        return $this->render($template, [
            'last_username' => $lastUsername,
            'error' => $error,
            'user_type' => $type,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method is intercepted by the firewall logout key.');
    }

    #[Route('/register/{type}', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $em,
        string $type = 'client'
    ): Response {
        $user = match($type) {
            'delivery' => new Delivery(),
            default => new Client(),
        };

        $formClass = match($type) {
            'delivery' => DeliveryRegistrationFormType::class,
            default => ClientRegistrationFormType::class,
        };

        $form = $this->createForm($formClass, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword(
                $userPasswordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );

            $roles = match($type) {
                'delivery' => ['ROLE_DELIVERY'],
                default => ['ROLE_CLIENT'],
            };
            $user->setRoles($roles);

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', ucfirst($type).' registration successful! You can now log in.');

            return $this->redirectToRoute('app_login', ['type' => $type]);
        }

        $template = match($type) {
            'delivery' => 'delivery/register.html.twig',
            default => 'client/register.html.twig',
        };

        return $this->render($template, [
            'registrationForm' => $form->createView(),
            'user_type' => $type,
        ]);
    }
}

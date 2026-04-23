<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DeliveryAccountController extends AbstractController
{
    #[Route('/delivery/account', name: 'delivery_account')]
    public function index(): Response
    {
        $delivery = $this->getUser();

        return $this->render('delivery/account.html.twig', [
            'delivery' => $delivery
        ]);
    }
}


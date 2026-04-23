<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ClientDashboardController extends AbstractController
{
    #[Route('/client/dashboard', name: 'client_dashboard')]
    public function dashboard(ProductRepository $productRepository): Response
    {
        $products = $productRepository->findAvailableProducts();

        return $this->render('client/dashboard.html.twig', [
            'products' => $products,
        ]);
    }
}

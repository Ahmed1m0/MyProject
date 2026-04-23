<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DeliveryDashboardController extends AbstractController
{
    #[Route('/delivery/dashboard', name: 'delivery_dashboard')]
    public function dashboard(ProductRepository $productRepository): Response
    {
        $products = $productRepository->findAvailableProducts();

        return $this->render('delivery/dashboard.html.twig', [
            'products' => $products,
        ]);
    }
}

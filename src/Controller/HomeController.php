<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return $this->render('home_page/index.html.twig');
    }

    #[Route('/client/dashboard', name: 'client_dashboard')]
    public function clientDashboard(): Response
    {
        return $this->render('client/dashboard.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/delivery/dashboard', name: 'delivery_dashboard')]
    public function deliveryDashboard(): Response
    {
        return $this->render('delivery/dashboard.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function adminDashboard(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'user' => $this->getUser(),
        ]);
    }
}

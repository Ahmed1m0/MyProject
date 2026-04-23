<?php

namespace App\Controller;

use App\Entity\Order;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DeliveryOrderController extends AbstractController
{
    #[Route('/delivery/orders', name: 'delivery_orders')]
    public function index(OrderRepository $orderRepository): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException("Vous devez être connecté en tant que livreur.");
        }

        // Récupérer les commandes assignées à ce livreur
        $orders = $orderRepository->findBy(['delivery' => $user]);

        return $this->render('delivery_order/index.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/delivery/order/{id}/update', name: 'delivery_order_update', methods: ['POST'])]
    public function updateOrderStatus(Order $order, Request $request, EntityManagerInterface $em): Response
    {
        $status = $request->request->get('status');
        $order->setStatus($status);
        $em->flush();

        $this->addFlash('success', 'Statut de la commande mis à jour.');
        return $this->redirectToRoute('delivery_orders');
    }

}

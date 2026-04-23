<?php

namespace App\Controller;

use App\Entity\Order;
use App\Repository\ClientRepository;
use App\Repository\OrderRepository;
use App\Repository\DeliveryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminController extends AbstractController
{
    #[Route('/admin/orders', name: 'admin_orders')]
    public function index(OrderRepository $orderRepository, DeliveryRepository $deliveryRepository): Response
    {
        $orders = $orderRepository->findAll();
        $deliveries = $deliveryRepository->findAll();

        return $this->render('admin_order/index.html.twig', [
            'orders' => $orders,
            'deliveries' => $deliveries
        ]);
    }

    #[Route('/admin/order/{id}/assign', name: 'admin_order_assign', methods: ['POST'])]
    public function assign(
        Order $order,
        Request $request,
        EntityManagerInterface $em,
        DeliveryRepository $deliveryRepository
    ): Response {
        $deliveryId = $request->request->get('delivery_id');
        $delivery = $deliveryRepository->find($deliveryId);

        if ($delivery) {
            $order->setDelivery($delivery);
            $order->setStatus('assigned');
            $em->flush();

            $this->addFlash('success', 'Livreur assigné avec succès !');
        }

        return $this->redirectToRoute('admin_orders');
    }
    #[Route('/admin/clients', name: 'admin_clients')]
    public function clients(ClientRepository $clientRepo): Response
    {
        return $this->render('admin/clients.html.twig', [
            'clients' => $clientRepo->findAll(),
        ]);
    }

    #[Route('/admin/deliveries', name: 'admin_deliveries')]
    public function deliveries(DeliveryRepository $deliveryRepo): Response
    {
        return $this->render('admin/deliveries.html.twig', [
            'deliveries' => $deliveryRepo->findAll(),
        ]);
    }

}

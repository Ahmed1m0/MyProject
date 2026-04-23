<?php

namespace App\Controller;

use App\Entity\Delivery;
use App\Entity\Order;
use App\Entity\Product;
use App\Service\OrderService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/orders')]
#[IsGranted('ROLE_CLIENT')]
class OrderController extends AbstractController
{

    #[Route('/create/{id}', name: 'order_create', methods: ['POST'])]
    public function create(
        Product $product,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$product->isAvailable()) {
            $this->addFlash('error', 'Ce produit n\'est plus disponible.');
            return $this->redirectToRoute('client_product_index');
        }

        $client = $this->getUser(); // le client connecté

        $order = new Order();
        $order->setProduct($product);
        $order->setClient($client);
        $order->setQuantity(1);
        $order->setStatus('pending');

        $entityManager->persist($order);
        $entityManager->flush();

        $this->addFlash('success', 'Commande créée avec succès !');

        return $this->redirectToRoute('client_product_index');
    }
    #[Route('/admin/order/{id}/assign/{deliveryId}', name: 'order_assign_delivery', methods: ['POST'])]
    public function assignDelivery(Order $order, Delivery $delivery, OrderService $orderService): Response
    {
        try {
            $orderService->assignDelivery($order, $delivery);
            $this->addFlash('success', 'Livreur assigné et notification envoyée !');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('admin_order_index');
    }

    #[Route('/delivery/order/{id}/delivered', name: 'order_mark_delivered', methods: ['POST'])]
    public function markAsDelivered(Order $order, OrderService $orderService): Response
    {
        try {
            $orderService->markAsDelivered($order);
            $this->addFlash('success', 'Commande marquée comme livrée et notification envoyée à l’admin !');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        } catch (TransportExceptionInterface $e) {
        }

        return $this->redirectToRoute('delivery_order_index');
    }
}

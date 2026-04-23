<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\Delivery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class OrderService
{
    private EntityManagerInterface $em;
    private MailerService $notificationService;
    private string $adminEmail;

    public function __construct(EntityManagerInterface $em, MailerService $notificationService, string $adminEmail = 'admin@gmail.com')
    {
        $this->em = $em;
        $this->notificationService = $notificationService;
        $this->adminEmail = $_ENV['ADMIN_EMAIL'] ?? $adminEmail;
    }

    public function assignDelivery(Order $order, Delivery $delivery): void
    {
        if ($order->getStatus() === 'delivered') {
            throw new \Exception('Impossible de réassigner une commande déjà livrée.');
        }

        $order->setDelivery($delivery);
        $order->setStatus('assigned');
        $this->em->flush();

        // Envoi de la notification au livreur
        $this->notificationService->notifyDeliveryAssignment(
            $delivery->getEmail(),
            $order->getClient()->getFirstName() . ' ' . $order->getClient()->getLastName(),
            implode(', ', $order->getProducts()->map(fn($p) => $p->getName())->toArray())
        );
    }

    /**
     * @throws TransportExceptionInterface
     * @throws \Exception
     */
    public function markAsDelivered(Order $order): void
    {
        if ($order->getStatus() === 'delivered') {
            throw new \Exception('Commande déjà livrée.');
        }

        $order->setStatus('delivered');
        $this->em->flush();

        // Envoi de la notification à l’admin
        $this->notificationService->notifyOrderDelivered(
            $this->adminEmail,
            $order->getDelivery()->getFirstName() . ' ' . $order->getDelivery()->getLastName(),
            implode(', ', $order->getProducts()->map(fn($p) => $p->getName())->toArray())
        );
    }
}

<?php

namespace App\Controller;

use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ClientController extends AbstractController
{
    #[Route('/client/account', name: 'client_account')]
    public function account(Request $request, EntityManagerInterface $em, Security $security): Response
    {
        $client = $security->getUser();

        if ($request->isMethod('POST')) {
            $lat = $request->request->get('latitude');
            $lon = $request->request->get('longitude');

            if ($lat && $lon) {
                $client->setLatitude($lat);
                $client->setLongitude($lon);
                $em->flush();
            }

            return $this->redirectToRoute('client_account');
        }

        return $this->render('client/account.html.twig', [
            'client' => $client,
        ]);
    }

    #[Route('/client/order/tracking', name: 'client_order_tracking')]
    public function tracking(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        $order = $em->getRepository(Order::class)
            ->findOneBy(['client' => $user], ['id' => 'DESC']);


        return $this->render('client/tracking.html.twig', [
            'order' => $order
        ]);
    }

}

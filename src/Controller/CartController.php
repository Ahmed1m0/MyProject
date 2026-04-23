<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/client/cart/add/{id}', name: 'client_cart_add', methods: ['GET'])]
    public function addToCart(int $id, Request $request, ProductRepository $productRepository): Response
    {
        $product = $productRepository->find($id);
        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        $cart = $request->getSession()->get('cart', []);
        $cart[] = $product->getId();
        $request->getSession()->set('cart', $cart);

        $this->addFlash('success', sprintf('%s a été ajouté au panier.', $product->getName()));

        return $this->redirectToRoute('client_cart');
    }

    #[Route('/client/cart', name: 'client_cart', methods: ['GET'])]
    public function viewCart(Request $request, ProductRepository $productRepository): Response
    {
        $cartIds = $request->getSession()->get('cart', []);
        $products = [];
        if (!empty($cartIds)) {
            $products = $productRepository->findBy(['id' => $cartIds]);
        }

        return $this->render('client/cart.html.twig', [
            'products' => $products,
            'client'   => $this->getUser(),
        ]);
    }

    #[Route('/client/cart/finalize', name: 'client_cart_finalize', methods: ['POST','GET'])]
    public function finalizeCart(
        Request $request,
        ProductRepository $productRepository,
        EntityManagerInterface $em,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $client = $this->getUser();

        if (!$client->getLatitude() || !$client->getLongitude()) {
            $this->addFlash('danger', '⚠️ Vous devez partager votre localisation avant de finaliser votre commande.');
            return $this->redirectToRoute('client_account');
        }

        $cartIds = $request->getSession()->get('cart', []);
        if (empty($cartIds)) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('client_cart');
        }

        $products = $productRepository->findBy(['id' => $cartIds]);

        $order = new Order();
        $order->setClient($client);
        $order->setStatus('pending');

        foreach ($products as $product) {
            $order->addProduct($product);
        }

        $em->persist($order);
        $em->flush();



        $request->getSession()->remove('cart');

        $this->addFlash('success', 'Votre commande a été finalisée et envoyée à l’admin.');
        return $this->redirectToRoute('client_product_index');
    }





}

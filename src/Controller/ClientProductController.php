<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/client/products')]
class ClientProductController extends AbstractController
{
    #[Route('/', name: 'client_product_index', methods: ['GET'])]
    public function index(Request $request, ProductRepository $productRepository): Response
    {
        $search = $request->query->get('search');
        $type = $request->query->get('type');

        if ($search) {
            $products = $productRepository->searchProducts($search);
        } elseif ($type) {
            $products = $productRepository->findByType($type);
        } else {
            $products = $productRepository->findAvailableProducts();
        }

        $types = $productRepository->createQueryBuilder('p')
            ->select('DISTINCT p.type')
            ->where('p.isAvailable = true')
            ->getQuery()
            ->getResult();

        return $this->render('client_product/index.html.twig', [
            'products' => $products,
            'types' => array_column($types, 'type'),
            'current_search' => $search,
            'current_type' => $type,
        ]);
    }

    #[Route('/{id}', name: 'client_product_show', methods: ['GET'])]
    public function show(int $id, ProductRepository $productRepository): Response
    {
        $product = $productRepository->findOneBy([
            'id' => $id,
            'isAvailable' => true,
        ]);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable ou non disponible.');
        }

        return $this->render('client_product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/client/product/{id}/order', name: 'client_product_order')]
    public function order(Product $product, EntityManagerInterface $em, Security $security): Response
    {
        $client = $security->getUser();

        $order = new Order();
        $order->setClient($client);
        $order->addProduct($product);
        $order->setStatus('pending');

        $em->persist($order);
        $em->flush();

        $this->addFlash('success', 'Votre commande a été enregistrée !');
        return $this->redirectToRoute('client_product_index');
    }





}

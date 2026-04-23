<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Routing\Attribute\Route;

#[Route("admin/products")]
class ProductController extends AbstractController
{
    #[Route("/", name: "product_index", methods: ["GET"])]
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

        return $this->render('products/index.html.twig', [
            'products' => $products,
            'types' => array_column($types, 'type'),
            'current_search' => $search,
            'current_type' => $type,
        ]);
    }

    #[Route("/new", name: "product_new", methods: ["GET", "POST"])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle file upload
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                try {
                    $imageFile->move(
                        $this->getParameter('product_images_directory'),
                        $newFilename
                    );
                    $product->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors du téléchargement de l\'image');
                }
            }

            $entityManager->persist($product);
            $entityManager->flush();

            $this->addFlash('success', 'Produit créé avec succès !');
            return $this->redirectToRoute('product_index');

        }

        return $this->render('products/new.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
            'current_type' => null,
        ]);
    }

    #[Route("/{id}", name: "product_show", methods: ["GET"])]
    public function show(Product $product): Response
    {
        return $this->render('products/show.html.twig', ['product' => $product]);
    }

    #[Route("/{id}/edit", name: "product_edit", methods: ["GET", "POST"])]
    public function edit(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle file upload
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();
                try {
                    $imageFile->move(
                        $this->getParameter('product_images_directory'),
                        $newFilename
                    );
                    $product->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors du téléchargement de l\'image');
                }
            }

            $entityManager->flush();

            $this->addFlash('success', 'Produit modifié avec succès !');
            return $this->redirectToRoute('product_index');
        }

        return $this->render('products/edit.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }

    #[Route("/{id}", name: "product_delete", methods: ["POST"])]
    public function delete(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$product->getId(), $request->request->get('_token'))) {
            $entityManager->remove($product);
            $entityManager->flush();
            $this->addFlash('success', 'Produit supprimé avec succès !');
        }

        return $this->redirectToRoute('product_index');
    }
}

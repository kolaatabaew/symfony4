<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Warehouse;
use App\Form\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class WarehouseController extends AbstractController
{
    #[Route('/', name: 'product_index', methods: ['GET'])]
    public function products(EntityManagerInterface $em): Response
    {
        return $this->render('warehouse/products.html.twig', [
            'products' => $em->getRepository(Product::class)->findAll(),
        ]);
    }

    #[Route('/warehouses', name: 'warehouse_index', methods: ['GET'])]
    public function warehouses(EntityManagerInterface $em): Response
    {
        return $this->render('warehouse/warehouses.html.twig', [
            'warehouses' => $em->getRepository(Warehouse::class)->findAll(),
        ]);
    }

    #[Route('/products/new', name: 'product_new', methods: ['GET', 'POST'])]
    public function addProduct(Request $request, EntityManagerInterface $em): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($product);
            $em->flush();

            $this->addFlash('success', 'Товар успешно добавлен на склад!');
            return $this->redirectToRoute('product_index');
        }

        return $this->render('warehouse/form.html.twig', [
            'form' => $form,
        ]);
    }
}
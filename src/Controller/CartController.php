<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(CartHandler $cartHandler, ProductRepository $productRepository): Response
    {
        $items = $cartHandler->getItems();

        // Build cart details: fetch each product from DB
        $cartDetails = [];
        $total = 0;
        foreach ($items as $productId => $quantity) {
            $product = $productRepository->find($productId);
            if ($product) {
                $subtotal = $product->getPrice() * $quantity;
                $total += $subtotal;
                $cartDetails[] = [
                    'product'  => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return $this->render('cart.html.twig', [
            'cartDetails' => $cartDetails,
            'total'       => $total,
        ]);
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->remove($id);

        return $this->redirectToRoute('app_cart');
    }
}

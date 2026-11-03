<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $allProducts = CatalogService::getRefurbishedProducts();
        $cartItems = [
            [
                'product' => $allProducts[0], // Samsung 43" 4K Smart TV
                'quantity' => 1,
                'warranty_extended' => false
            ],
            [
                'product' => $allProducts[1], // Voltas 1.5 Ton AC
                'quantity' => 1,
                'warranty_extended' => true
            ]
        ];

        return view('pages.cart', compact('cartItems'));
    }
}

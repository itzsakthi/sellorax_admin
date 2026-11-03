<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Buy Product Page - Refurbished electronics storefront
     */
    public function buyProduct(Request $request)
    {
        $products = CatalogService::getRefurbishedProducts();
        $selectedCategory = $request->query('category', 'all');

        if ($selectedCategory !== 'all') {
            $products = array_filter($products, fn($p) => $p['category'] === $selectedCategory);
        }

        return view('pages.buy-product', compact('products', 'selectedCategory'));
    }

    /**
     * Sell Scrap Page - 10 scrap appliances
     */
    public function sellScrap(Request $request)
    {
        $scrapProducts = CatalogService::getScrapProducts();
        $selectedCategory = $request->query('category', 'all');

        if ($selectedCategory !== 'all') {
            $scrapProducts = array_filter($scrapProducts, fn($p) => $p['category'] === $selectedCategory);
        }

        return view('pages.sell-scrap', compact('scrapProducts', 'selectedCategory'));
    }

    /**
     * Show Scrap Product Page - Diagnostic drop-down & dynamic fixed price calculator
     */
    public function showScrapProduct(string $slug)
    {
        $product = CatalogService::findScrapProductBySlug($slug);
        $allScrapProducts = CatalogService::getScrapProducts();

        return view('pages.product-show', compact('product', 'allScrapProducts'));
    }
}

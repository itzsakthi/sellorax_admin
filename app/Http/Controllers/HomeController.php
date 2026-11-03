<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $scrapProducts = CatalogService::getScrapProducts();
        $refurbishedProducts = array_slice(CatalogService::getRefurbishedProducts(), 0, 4);
        $chennaiPincodes = CatalogService::getChennaiPincodes();

        return view('pages.home', compact('scrapProducts', 'refurbishedProducts', 'chennaiPincodes'));
    }
}

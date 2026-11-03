<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $purchasedDevices = CatalogService::getPurchasedDevices();
        $chennaiPincodes = CatalogService::getChennaiPincodes();

        return view('pages.service-request', compact('purchasedDevices', 'chennaiPincodes'));
    }
}

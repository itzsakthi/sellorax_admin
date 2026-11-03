<?php

namespace App\Http\Controllers;

use App\Services\AdminDataService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = AdminDataService::getStats();
        $recentScrap = array_slice(AdminDataService::getScrapRequests(), 0, 5);
        $recentSecondHand = array_slice(AdminDataService::getSecondHandProducts(), 0, 4);

        return view('admin.dashboard', compact('stats', 'recentScrap', 'recentSecondHand'));
    }

    public function products()
    {
        $products = AdminDataService::getProducts();
        return view('admin.products', compact('products'));
    }

    public function createProduct()
    {
        return view('admin.add-product');
    }

    public function storeProduct(Request $request)
    {
        $name = $request->input('name', 'Custom Appliance');
        $category = $request->input('category', 'Electronics');
        $brand = $request->input('brand', 'EasySell OEM');
        $imageUrl = $request->input('image_url');

        // Handle file upload or image URL
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $fileName);
            $imageUrl = asset('uploads/products/' . $fileName);
        }

        if (empty($imageUrl)) {
            $imageUrl = 'https://lh3.googleusercontent.com/aida-public/AB6AXuCQz2_7z7Uv1rE5y6mIe35F7kQ2jD1k4E3wN1P9Q6qZg1i6aN6qF2pP1o8sL8R2hT6jU7y9zM4tP5aW';
        }

        // Dynamic sizes and prices array
        $sizesInput = $request->input('sizes', []);
        $pricesInput = $request->input('prices', []);
        $scrapPricesInput = $request->input('scrap_prices', []);

        $sizes = [];
        if (is_array($sizesInput)) {
            foreach ($sizesInput as $index => $sizeVal) {
                if (!empty(trim($sizeVal))) {
                    $sizes[] = [
                        'size' => trim($sizeVal),
                        'price' => (int) ($pricesInput[$index] ?? 12000),
                        'scrap_price' => (int) ($scrapPricesInput[$index] ?? 2500),
                    ];
                }
            }
        }

        if (empty($sizes)) {
            $sizes = [
                ['size' => 'Standard Unit', 'price' => 15000, 'scrap_price' => 3000]
            ];
        }

        $newProduct = [
            'name' => $name,
            'category' => $category,
            'brand' => $brand,
            'image' => $imageUrl,
            'status' => 'In Stock',
            'sizes' => $sizes,
        ];

        AdminDataService::addProduct($newProduct);

        return redirect()->route('admin.products')->with('success', "Product '{$name}' created with " . count($sizes) . " size variants successfully!");
    }

    public function productDetails()
    {
        $products = AdminDataService::getProducts();
        return view('admin.product-details', compact('products'));
    }

    public function requestView()
    {
        $requests = AdminDataService::getScrapRequests();
        return view('admin.request-view', compact('requests'));
    }

    public function secondHand()
    {
        $products = AdminDataService::getSecondHandProducts();
        return view('admin.second-hand', compact('products'));
    }

    public function storeSecondHand(Request $request)
    {
        $title = $request->input('title', 'Refurbished Appliance');
        $brand = $request->input('brand', 'EasySell Certified');
        $size = $request->input('size', 'Standard');
        $condition = $request->input('condition', 'Grade A (Certified)');
        $price = (int) $request->input('price', 14900);
        $originalPrice = (int) $request->input('original_price', 28000);
        $stock = (int) $request->input('stock', 5);
        $warranty = $request->input('warranty', '6 Months Standard');
        $imageUrl = $request->input('image_url');

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/secondhand'), $fileName);
            $imageUrl = asset('uploads/secondhand/' . $fileName);
        }

        if (empty($imageUrl)) {
            $imageUrl = 'https://lh3.googleusercontent.com/aida-public/AB6AXuB26zXU1d77cKqG1tq7WvJ8k3M6Lq7oZp_Zk1p9p7eQ8rV4fN3mB9xX1d6pQ5r7sT8uW2y4zA9bC6dE';
        }

        $item = [
            'title' => $title,
            'brand' => $brand,
            'size' => $size,
            'condition' => $condition,
            'price' => $price,
            'original_price' => $originalPrice,
            'image' => $imageUrl,
            'stock' => $stock,
            'warranty' => $warranty,
        ];

        AdminDataService::addSecondHandProduct($item);

        return redirect()->route('admin.second-hand')->with('success', "2nd Hand Product '{$title}' added to catalog successfully!");
    }

    public function activeList()
    {
        $activeUsers = AdminDataService::getActiveUsers();
        return view('admin.active-list', compact('activeUsers'));
    }

    public function inactiveList()
    {
        $inactiveUsers = AdminDataService::getInactiveUsers();
        return view('admin.inactive-list', compact('inactiveUsers'));
    }

    public function serviceRequests()
    {
        $requests = AdminDataService::getServiceRequests();
        return view('admin.service-requests', compact('requests'));
    }

    public function logout()
    {
        return redirect()->route('admin.dashboard')->with('info', 'Logged out of Admin Portal.');
    }
}

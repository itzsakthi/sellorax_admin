<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ClearanceProduct;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ScrapRequest;
use App\Models\SecondHandProduct;
use App\Models\ServiceAppliance;
use App\Models\ServiceIssue;
use App\Models\ServiceRequest;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private const PER_PAGE_OPTIONS = [5, 10, 25, 50];

    private function resolvePerPage(Request $request, int $default = 10): int
    {
        $perPage = (int) $request->query('per_page', $default);
        return in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : $default;
    }

    /**
     * Dashboard with Apt Metrics and Real-time Activity
     */
    public function dashboard()
    {
        $oneMonthAgo = now()->subDays(30);

        try {
            $totalUsers = User::count();
            $activeUsers = User::where('last_active_at', '>=', $oneMonthAgo)->count();
            $inactiveUsers = User::where(function ($q) use ($oneMonthAgo) {
                $q->where('last_active_at', '<', $oneMonthAgo)->orWhereNull('last_active_at');
            })->count();

            $scrapCount = ScrapRequest::count();
            $serviceCount = ServiceRequest::count();
            $ordersReceived = Order::count();
            $ordersCompleted = Order::where('order_status', 'completed')->count();

            // Clearance stock metrics
            $clearanceCount = ClearanceProduct::count();
            $clearanceStockTotal = ClearanceProduct::sum('stock');

            // 3 Separate Amount Received Metrics
            $amountSecondHand = (float) OrderItem::where(function ($q) {
                $q->where('product_type', 'second_hand')->orWhereNotNull('second_hand_product_id');
            })->sum(DB::raw('price * quantity'));

            $amountClearance = (float) OrderItem::where(function ($q) {
                $q->where('product_type', 'clearance')->orWhereNotNull('clearance_product_id');
            })->sum(DB::raw('price * quantity'));

            $amountService = (float) ServiceRequest::sum('estimated_amount');

            $recentScrap = ScrapRequest::latest()->take(5)->get();
            $recentService = ServiceRequest::latest()->take(5)->get();
            $recentOrders = Order::latest()->take(5)->get();
        } catch (\Throwable $e) {
            $totalUsers = 0;
            $activeUsers = 0;
            $inactiveUsers = 0;
            $scrapCount = 0;
            $serviceCount = 0;
            $ordersReceived = 0;
            $ordersCompleted = 0;
            $clearanceCount = 0;
            $clearanceStockTotal = 0;
            $amountSecondHand = 0;
            $amountClearance = 0;
            $amountService = 0;
            $recentScrap = collect();
            $recentService = collect();
            $recentOrders = collect();
        }

        $stats = [
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'inactive_users' => $inactiveUsers,
            'scrap_requests' => $scrapCount,
            'service_requests' => $serviceCount,
            'orders_received' => $ordersReceived,
            'orders_completed' => $ordersCompleted,
            'clearance_count' => $clearanceCount,
            'clearance_stock' => $clearanceStockTotal,
            'amount_second_hand' => $amountSecondHand,
            'amount_clearance' => $amountClearance,
            'amount_service' => $amountService,
        ];

        return view('admin.dashboard', compact('stats', 'recentScrap', 'recentService', 'recentOrders'));
    }

    // ==========================================
    // SELL PRODUCTS: 1. CATEGORIES
    // ==========================================

    public function categories(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));

        $query = Category::with('attribute')->withCount('subCategories', 'products');
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhereHas('attribute', fn ($aq) => $aq->where('name', 'like', $like));
            });
        }

        $categories = $query->latest()->paginate($perPage)->withQueryString();
        $attributes = Attribute::orderBy('name')->get();

        return view('admin.categories', compact('categories', 'attributes', 'perPage', 'perPageOptions', 'search'));
    }

    public function storeCategory(Request $request)
    {
        $attributeCount = Attribute::count();
        if ($attributeCount === 0) {
            return redirect()->route('admin.attributes')->with('error', 'Please create at least one Attribute with options before adding a Category.');
        }

        $request->validate([
            'name' => 'required|string|max:191',
            'attribute_id' => 'required|exists:attributes,id',
            'max_price' => 'required|numeric',
        ]);

        $imageUrl = $this->handleImageUpload($request, 'picture', 'image_url', 'categories');

        Category::create([
            'name' => trim($request->name),
            'attribute_id' => $request->attribute_id,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'image' => $imageUrl,
            'max_price' => (float) $request->max_price,
        ]);

        return redirect()->route('admin.categories')->with('success', "Category '{$request->name}' added successfully!");
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:191',
            'attribute_id' => 'required|exists:attributes,id',
            'max_price' => 'required|numeric',
        ]);

        $data = [
            'name' => trim($request->name),
            'attribute_id' => $request->attribute_id,
            'max_price' => (float) $request->max_price,
        ];

        if ($request->hasFile('picture') || !empty($request->image_url)) {
            $data['image'] = $this->handleImageUpload($request, 'picture', 'image_url', 'categories', $category->image);
        }

        $category->update($data);

        // Auto-sync products under this category
        Product::where('category_id', $category->id)->update([
            'attribute_id' => $category->attribute_id,
        ]);

        return redirect()->route('admin.categories')->with('success', "Category '{$category->name}' updated!");
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;
        $category->delete();
        return redirect()->route('admin.categories')->with('success', "Category '{$name}' deleted.");
    }

    // ==========================================
    // SELL PRODUCTS: 2. SUB-CATEGORIES
    // ==========================================

    public function subCategories(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = (string) $request->query('category_id', '');

        $query = SubCategory::with(['category.attribute']);
        if ($selectedCategory !== '') {
            $query->where('category_id', $selectedCategory);
        }
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', $like));
            });
        }

        $subCategories = $query->latest()->paginate($perPage)->withQueryString();
        $categories = Category::with('attribute')->orderBy('name')->get();

        return view('admin.sub-categories', compact('subCategories', 'categories', 'perPage', 'perPageOptions', 'search', 'selectedCategory'));
    }

    public function storeSubCategory(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:191',
            'price' => 'required|numeric',
        ]);

        $imageUrl = $this->handleImageUpload($request, 'picture', 'image_url', 'subcategories');

        $sub = SubCategory::create([
            'category_id' => $request->category_id,
            'name' => trim($request->name),
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'image' => $imageUrl,
            'price' => (float) $request->price,
        ]);

        // Automatically create product under this Category with its attribute_id
        $category = Category::find($request->category_id);
        Product::create([
            'category_id' => $sub->category_id,
            'sub_category_id' => $sub->id,
            'attribute_id' => $category?->attribute_id,
            'name' => $sub->name,
            'slug' => Str::slug($sub->name) . '-' . rand(100, 999),
            'status' => 'active',
        ]);

        return redirect()->route('admin.sub-categories')->with('success', "Sub-Category '{$request->name}' added and product catalog synchronized!");
    }

    public function updateSubCategory(Request $request, $id)
    {
        $sub = SubCategory::findOrFail($id);
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:191',
            'price' => 'required|numeric',
        ]);

        $data = [
            'category_id' => $request->category_id,
            'name' => trim($request->name),
            'price' => (float) $request->price,
        ];

        if ($request->hasFile('picture') || !empty($request->image_url)) {
            $data['image'] = $this->handleImageUpload($request, 'picture', 'image_url', 'subcategories', $sub->image);
        }

        $sub->update($data);

        // Synchronize product
        $category = Category::find($request->category_id);
        Product::updateOrCreate(
            ['sub_category_id' => $sub->id],
            [
                'category_id' => $sub->category_id,
                'attribute_id' => $category?->attribute_id,
                'name' => $sub->name,
                'status' => 'active',
            ]
        );

        return redirect()->route('admin.sub-categories')->with('success', "Sub-Category '{$sub->name}' updated and product catalog synchronized!");
    }

    public function destroySubCategory($id)
    {
        $sub = SubCategory::findOrFail($id);
        $name = $sub->name;
        Product::where('sub_category_id', $sub->id)->delete();
        $sub->delete();
        return redirect()->route('admin.sub-categories')->with('success', "Sub-Category '{$name}' deleted.");
    }

    // ==========================================
    // SELL PRODUCTS: 3. ATTRIBUTES (Dynamic Options Repeater)
    // ==========================================

    public function attributes(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));

        $query = Attribute::query();
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('options', 'like', $like);
            });
        }

        $attributes = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.attributes', compact('attributes', 'perPage', 'perPageOptions', 'search'));
    }

    public function storeAttribute(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'options' => 'required|array|min:1',
        ]);

        $cleanedOptions = array_values(array_filter(array_map('trim', $request->options)));

        Attribute::create([
            'name' => trim($request->name),
            'options' => $cleanedOptions,
        ]);

        return redirect()->route('admin.attributes')->with('success', "Attribute '{$request->name}' created with " . count($cleanedOptions) . " options!");
    }

    public function updateAttribute(Request $request, $id)
    {
        $attr = Attribute::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:191',
            'options' => 'required|array|min:1',
        ]);

        $cleanedOptions = array_values(array_filter(array_map('trim', $request->options)));

        $attr->update([
            'name' => trim($request->name),
            'options' => $cleanedOptions,
        ]);

        return redirect()->route('admin.attributes')->with('success', "Attribute '{$attr->name}' updated!");
    }

    public function destroyAttribute($id)
    {
        $attr = Attribute::findOrFail($id);
        $name = $attr->name;
        $attr->delete();
        return redirect()->route('admin.attributes')->with('success', "Attribute '{$name}' deleted.");
    }

    // ==========================================
    // SELL PRODUCTS: 4. BRANDS
    // ==========================================

    public function brands(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));

        $query = Brand::withCount('products');
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $brands = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.brands', compact('brands', 'perPage', 'perPageOptions', 'search'));
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191|unique:brands,name',
        ]);

        Brand::create([
            'name' => trim($request->name),
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.brands')->with('success', "Brand '{$request->name}' added successfully!");
    }

    public function updateBrand(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:191|unique:brands,name,' . $id,
        ]);

        $brand->update([
            'name' => trim($request->name),
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.brands')->with('success', "Brand '{$brand->name}' updated!");
    }

    public function destroyBrand($id)
    {
        $brand = Brand::findOrFail($id);
        $name = $brand->name;
        $brand->delete();
        return redirect()->route('admin.brands')->with('success', "Brand '{$name}' deleted.");
    }

    // ==========================================
    // SELL PRODUCTS: 5. PRODUCTS (Category-wise grouping)
    // ==========================================

    public function products(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = (string) $request->query('category_id', '');

        $query = Product::with(['category', 'subCategory', 'attribute', 'brand']);
        if ($selectedCategory !== '') {
            $query->where('category_id', $selectedCategory);
        }
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', $like))
                  ->orWhereHas('subCategory', fn ($sq) => $sq->where('name', 'like', $like))
                  ->orWhereHas('brand', fn ($bq) => $bq->where('name', 'like', $like));
            });
        }

        $products = $query->latest()->paginate($perPage)->withQueryString();

        $allCategories = Category::with('subCategories')->orderBy('name')->get();
        $allSubCategories = SubCategory::with('category')->orderBy('name')->get();
        $allAttributes = Attribute::orderBy('name')->get();
        $allBrands = Brand::orderBy('name')->get();

        $totalProductCount = $products->total();

        return view('admin.products', compact(
            'products',
            'allCategories',
            'allSubCategories',
            'allAttributes',
            'allBrands',
            'totalProductCount',
            'perPage',
            'perPageOptions',
            'search',
            'selectedCategory'
        ));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'attribute_id' => 'required|exists:attributes,id',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $sub = SubCategory::findOrFail($request->sub_category_id);
        $brand = Brand::findOrFail($request->brand_id);

        $name = $brand->name . ' ' . $sub->name;

        Product::create([
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'attribute_id' => $request->attribute_id,
            'brand_id' => $request->brand_id,
            'name' => $name,
            'slug' => Str::slug($name) . '-' . rand(100, 999),
            'status' => 'active',
        ]);

        return redirect()->route('admin.products')->with('success', "Product '{$name}' added to catalog under {$sub->category?->name}!");
    }

    public function updateProduct(Request $request, $id)
    {
        $prod = Product::findOrFail($id);
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'attribute_id' => 'required|exists:attributes,id',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $sub = SubCategory::findOrFail($request->sub_category_id);
        $brand = Brand::findOrFail($request->brand_id);
        $name = $brand->name . ' ' . $sub->name;

        $prod->update([
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'attribute_id' => $request->attribute_id,
            'brand_id' => $request->brand_id,
            'name' => $name,
        ]);

        return redirect()->route('admin.products')->with('success', "Product updated successfully!");
    }

    public function destroyProduct($id)
    {
        $prod = Product::findOrFail($id);
        $name = $prod->name;
        $prod->delete();
        return redirect()->route('admin.products')->with('success', "Product '{$name}' deleted.");
    }

    // ==========================================
    // BUY PRODUCTS: 2ND HAND PRODUCTS
    // ==========================================

    public function secondHand(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));

        $query = SecondHandProduct::query();
        if ($selectedCategory !== '') {
            $query->where('category', $selectedCategory);
        }
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                  ->orWhere('brand', 'like', $like)
                  ->orWhere('category', 'like', $like)
                  ->orWhere('size', 'like', $like);
            });
        }

        $products = $query->latest()->paginate($perPage)->withQueryString();
        $filterCategories = SecondHandProduct::whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category');
        $brands = Brand::orderBy('name')->get();

        return view('admin.second-hand', compact('products', 'brands', 'filterCategories', 'selectedCategory', 'perPage', 'perPageOptions', 'search'));
    }
 
    public function storeSecondHand(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'size' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'picture' => 'nullable|image|max:5120',
            'image_files' => 'nullable|array|max:5',
            'image_files.*' => 'image|max:5120',
        ]);

        $images = $this->handleMultiImageUpload(
            $request,
            'image_files',
            'picture',
            'image_url',
            'secondhand',
            [],
            'https://placehold.co/600x500?text=Refurbished+Appliance'
        );

        SecondHandProduct::create([
            'category' => trim($request->category),
            'title' => trim($request->title),
            'brand' => trim($request->brand),
            'size' => trim($request->size),
            'price' => (float) $request->price,
            'stock' => (int) ($request->stock ?: 5),
            'warranty' => $request->warranty ?: '6 Months Standard',
            'image' => $images[0],
            'images' => $images,
            'status' => 'active',
        ]);

        if ($request->expectsJson()) {
            session()->flash('success', "2nd Hand Product '{$request->title}' added successfully!");
            return response()->json(['success' => true, 'message' => "2nd Hand Product '{$request->title}' added successfully!"]);
        }

        return redirect()->route('admin.second-hand')->with('success', "2nd Hand Product '{$request->title}' added successfully!");
    }

    public function updateSecondHand(Request $request, $id)
    {
        $prod = SecondHandProduct::findOrFail($id);
        $request->validate([
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'size' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'picture' => 'nullable|image|max:5120',
            'image_files' => 'nullable|array|max:5',
            'image_files.*' => 'image|max:5120',
        ]);

        $existing = $request->has('keep_images_submitted')
            ? array_values(array_filter((array) $request->input('keep_images', [])))
            : (is_array($prod->images) && !empty($prod->images) ? $prod->images : ($prod->image ? [$prod->image] : []));

        $images = $this->handleMultiImageUpload(
            $request,
            'image_files',
            'picture',
            'image_url',
            'secondhand',
            $existing,
            $prod->image ?: 'https://placehold.co/600x500?text=Refurbished+Appliance'
        );

        $prod->update([
            'category' => trim($request->category),
            'title' => trim($request->title),
            'brand' => trim($request->brand),
            'size' => trim($request->size),
            'price' => (float) $request->price,
            'stock' => (int) ($request->stock ?: 5),
            'warranty' => $request->warranty ?: '6 Months Standard',
            'image' => $images[0],
            'images' => $images,
        ]);

        if ($request->expectsJson()) {
            session()->flash('success', "2nd Hand Product '{$prod->title}' updated!");
            return response()->json(['success' => true, 'message' => "2nd Hand Product '{$prod->title}' updated!"]);
        }

        return redirect()->route('admin.second-hand')->with('success', "2nd Hand Product '{$prod->title}' updated!");
    }

    public function destroySecondHand($id)
    {
        $prod = SecondHandProduct::findOrFail($id);
        $title = $prod->title;
        $prod->delete();
        return redirect()->route('admin.second-hand')->with('success', "2nd Hand Product '{$title}' removed.");
    }

    // ==========================================
    // OPERATIONS: ORDERS (2nd Hand Purchases)
    // ==========================================

    public function orders(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedStatus = trim((string) $request->query('status', ''));

        $query = Order::with('items');
        if ($selectedStatus !== '') {
            $query->where('order_status', $selectedStatus);
        }
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('order_number', 'like', $like)
                  ->orWhere('user_name', 'like', $like)
                  ->orWhere('phone', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('locality', 'like', $like)
                  ->orWhere('shipping_address', 'like', $like)
                  ->orWhereHas('items', fn ($iq) => $iq->where('product_name', 'like', $like));
            });
        }

        $orders = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.orders', compact('orders', 'perPage', 'perPageOptions', 'search', 'selectedStatus'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'order_status' => 'required|in:pending,completed,rejected',
        ]);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'status' => $order->order_status]);
        }

        return redirect()->route('admin.orders')->with('success', "Order #{$order->order_number} status updated to " . ucfirst($order->order_status));
    }

    // ==========================================
    // OPERATIONS: SCRAP REQUESTS
    // ==========================================

    public function requestView(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedStatus = trim((string) $request->query('status', ''));

        $query = ScrapRequest::query();
        if ($selectedStatus !== '') {
            $query->where('status', $selectedStatus);
        }
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('request_number', 'like', $like)
                  ->orWhere('user_name', 'like', $like)
                  ->orWhere('mobile', 'like', $like)
                  ->orWhere('product_name', 'like', $like)
                  ->orWhere('brand', 'like', $like)
                  ->orWhere('size', 'like', $like)
                  ->orWhere('address', 'like', $like)
                  ->orWhere('locality', 'like', $like)
                  ->orWhere('pincode', 'like', $like);
            });
        }

        $requests = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.request-view', compact('requests', 'perPage', 'perPageOptions', 'search', 'selectedStatus'));
    }

    public function updateScrapStatus(Request $request, $id)
    {
        $scrap = ScrapRequest::findOrFail($id);
        $scrap->update([
            'status' => $request->input('status', 'Inspection Scheduled'),
        ]);

        return redirect()->route('admin.request-view')->with('success', "Scrap request updated successfully!");
    }

    // ==========================================
    // OPERATIONS: SERVICE REQUESTS
    // ==========================================

    public function serviceRequests(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedStatus = trim((string) $request->query('status', ''));

        $query = ServiceRequest::query();
        if ($selectedStatus !== '') {
            $query->where('status', $selectedStatus);
        }
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('booking_number', 'like', $like)
                  ->orWhere('customer_name', 'like', $like)
                  ->orWhere('mobile', 'like', $like)
                  ->orWhere('appliance', 'like', $like)
                  ->orWhere('issue', 'like', $like)
                  ->orWhere('address', 'like', $like)
                  ->orWhere('locality', 'like', $like)
                  ->orWhere('pincode', 'like', $like)
                  ->orWhere('slot', 'like', $like)
                  ->orWhere('technician', 'like', $like);
            });
        }

        $requests = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.service-requests', compact('requests', 'perPage', 'perPageOptions', 'search', 'selectedStatus'));
    }

    public function updateServiceStatus(Request $request, $id)
    {
        $service = ServiceRequest::where('id', $id)->orWhere('booking_number', $id)->firstOrFail();
        $service->update([
            'status' => $request->input('status', 'Completed & Verified'),
            'technician' => $request->input('technician', $service->technician),
        ]);

        return redirect()->route('admin.service-requests')->with('success', "Service booking status updated!");
    }

    public function updateServiceRequest(Request $request, $id)
    {
        $service = ServiceRequest::where('id', $id)->orWhere('booking_number', $id)->firstOrFail();
        $isLocked = in_array($service->status, ['Completed & Verified', 'Cancelled'], true);

        $service->update([
            'customer_name' => $request->input('customer_name', $service->customer_name),
            'mobile' => $request->input('mobile', $service->mobile),
            'appliance' => $request->input('appliance', $service->appliance),
            'issue' => $request->input('issue', $service->issue),
            'address' => $request->input('address', $service->address),
            'slot' => $request->input('slot', $service->slot),
            'estimated_amount' => $isLocked ? $service->estimated_amount : $request->input('estimated_amount', $service->estimated_amount),
            'technician' => $request->input('technician', $service->technician),
            'status' => $request->input('status', $service->status),
        ]);

        return redirect()->route('admin.service-requests')->with('success', "Service request updated successfully!");
    }

    public function destroyServiceRequest($id)
    {
        $service = ServiceRequest::where('id', $id)->orWhere('booking_number', $id)->firstOrFail();
        $service->delete();

        return redirect()->route('admin.service-requests')->with('success', "Service request deleted successfully!");
    }

    // ==========================================
    // OPERATIONS: SERVICE CATALOG (Appliances & Issues)
    // ==========================================

    public function serviceCatalog(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));

        $query = ServiceAppliance::with(['issues' => function ($q) {
            $q->orderBy('id');
        }]);

        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhereHas('issues', fn ($iq) => $iq->where('issue_name', 'like', $like));
            });
        }

        $appliances = $query->orderBy('sort_order')->orderBy('id')->paginate($perPage)->withQueryString();

        return view('admin.service-catalog', compact('appliances', 'perPage', 'perPageOptions', 'search'));
    }

    public function storeServiceAppliance(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'icon' => 'nullable|string|max:50',
        ]);

        ServiceAppliance::create([
            'name' => trim($request->name),
            'icon' => $request->filled('icon') ? trim($request->icon) : '🔧',
            'sort_order' => (int) (ServiceAppliance::max('sort_order') + 1),
            'is_active' => true,
        ]);

        return redirect()->route('admin.service-catalog')->with('success', 'Service appliance added!');
    }

    public function updateServiceAppliance(Request $request, $id)
    {
        $appliance = ServiceAppliance::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:191',
            'icon' => 'nullable|string|max:50',
        ]);

        $appliance->update([
            'name' => trim($request->name),
            'icon' => $request->filled('icon') ? trim($request->icon) : $appliance->icon,
        ]);

        return redirect()->route('admin.service-catalog')->with('success', 'Service appliance updated!');
    }

    public function destroyServiceAppliance($id)
    {
        $appliance = ServiceAppliance::findOrFail($id);
        ServiceIssue::where('service_appliance_id', $appliance->id)->delete();
        $appliance->delete();

        return redirect()->route('admin.service-catalog')->with('success', 'Service appliance and its issues deleted!');
    }

    public function storeServiceIssue(Request $request)
    {
        $request->validate([
            'service_appliance_id' => 'required|integer|exists:service_appliances,id',
            'issue_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        ServiceIssue::create([
            'service_appliance_id' => (int) $request->service_appliance_id,
            'issue_name' => trim($request->issue_name),
            'price' => (float) $request->price,
            'is_active' => true,
        ]);

        return redirect()->route('admin.service-catalog')->with('success', 'Service issue added!');
    }

    public function updateServiceIssue(Request $request, $id)
    {
        $issue = ServiceIssue::findOrFail($id);
        $request->validate([
            'issue_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $issue->update([
            'issue_name' => trim($request->issue_name),
            'price' => (float) $request->price,
        ]);

        return redirect()->route('admin.service-catalog')->with('success', 'Service issue & price updated!');
    }

    public function destroyServiceIssue($id)
    {
        $issue = ServiceIssue::findOrFail($id);
        $issue->delete();

        return redirect()->route('admin.service-catalog')->with('success', 'Service issue deleted!');
    }

    // ==========================================
    // BUY PRODUCTS: CLEARANCE STOCK
    // ==========================================

    public function clearanceStock(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));

        $query = ClearanceProduct::query();
        if ($selectedCategory !== '') {
            $query->where('category', $selectedCategory);
        }
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                  ->orWhere('brand', 'like', $like)
                  ->orWhere('category', 'like', $like)
                  ->orWhere('size', 'like', $like);
            });
        }

        $products = $query->latest()->paginate($perPage)->withQueryString();
        $filterCategories = ClearanceProduct::whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category');
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.clearance', compact('products', 'categories', 'brands', 'filterCategories', 'selectedCategory', 'perPage', 'perPageOptions', 'search'));
    }

    public function storeClearanceStock(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:191',
            'brand' => 'nullable|string|max:191',
            'size' => 'nullable|string|max:191',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'warranty' => 'nullable|string|max:191',
            'image_file' => 'nullable|image|max:5120',
            'image_files' => 'nullable|array|max:5',
            'image_files.*' => 'image|max:5120',
            'image_url' => 'nullable|string',
        ]);

        if ($request->filled('original_price') && (float) $request->price >= (float) $request->original_price) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'price' => ['Clearance price must be less than MRP / Market Price.'],
            ]);
        }

        $images = $this->handleMultiImageUpload(
            $request,
            'image_files',
            'image_file',
            'image_url',
            'clearance',
            [],
            'https://placehold.co/400x300?text=Clearance+Stock'
        );

        ClearanceProduct::create([
            'title' => trim($request->title),
            'category' => trim($request->category),
            'brand' => $request->filled('brand') ? trim($request->brand) : 'OEM',
            'size' => $request->filled('size') ? trim($request->size) : 'Standard',
            'price' => (float) $request->price,
            'original_price' => $request->filled('original_price') ? (float) $request->original_price : ((float) $request->price * 1.35),
            'stock' => (int) $request->stock,
            'warranty' => $request->filled('warranty') ? trim($request->warranty) : '1 Year Brand Warranty',
            'image' => $images[0],
            'images' => $images,
            'status' => 'active',
        ]);

        if ($request->expectsJson()) {
            session()->flash('success', 'Clearance product added successfully!');
            return response()->json(['success' => true, 'message' => 'Clearance product added successfully!']);
        }

        return redirect()->route('admin.clearance')->with('success', "Clearance product added successfully!");
    }

    public function updateClearanceStock(Request $request, $id)
    {
        $product = ClearanceProduct::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:191',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_file' => 'nullable|image|max:5120',
            'image_files' => 'nullable|array|max:5',
            'image_files.*' => 'image|max:5120',
            'image_url' => 'nullable|string',
        ]);

        $effectiveMrp = $request->filled('original_price') ? (float) $request->original_price : (float) $product->original_price;
        if ($effectiveMrp > 0 && (float) $request->price >= $effectiveMrp) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'price' => ['Clearance price must be less than MRP / Market Price.'],
            ]);
        }

        $existing = $request->has('keep_images_submitted')
            ? array_values(array_filter((array) $request->input('keep_images', [])))
            : (is_array($product->images) && !empty($product->images) ? $product->images : ($product->image ? [$product->image] : []));

        $images = $this->handleMultiImageUpload(
            $request,
            'image_files',
            'image_file',
            'image_url',
            'clearance',
            $existing,
            $product->image ?: 'https://placehold.co/400x300?text=Clearance+Stock'
        );

        $product->update([
            'title' => trim($request->title),
            'category' => trim($request->category),
            'brand' => $request->filled('brand') ? trim($request->brand) : $product->brand,
            'size' => $request->filled('size') ? trim($request->size) : $product->size,
            'price' => (float) $request->price,
            'original_price' => $request->filled('original_price') ? (float) $request->original_price : $product->original_price,
            'stock' => (int) $request->stock,
            'warranty' => $request->filled('warranty') ? trim($request->warranty) : $product->warranty,
            'image' => $images[0],
            'images' => $images,
            'status' => $request->input('status', $product->status),
        ]);

        if ($request->expectsJson()) {
            session()->flash('success', 'Clearance product updated successfully!');
            return response()->json(['success' => true, 'message' => 'Clearance product updated successfully!']);
        }

        return redirect()->route('admin.clearance')->with('success', "Clearance product updated successfully!");
    }

    public function destroyClearanceStock($id)
    {
        $product = ClearanceProduct::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.clearance')->with('success', "Clearance product deleted successfully!");
    }

    // ==========================================
    // CUSTOMERS: ACTIVE & INACTIVE LISTS
    // ==========================================

    public function activeList(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $oneMonthAgo = now()->subDays(30);

        $query = User::where('last_active_at', '>=', $oneMonthAgo);
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('phone', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('locality', 'like', $like);
            });
        }

        $activeUsers = $query->latest('last_active_at')->paginate($perPage)->withQueryString();
        return view('admin.active-list', compact('activeUsers', 'perPage', 'perPageOptions', 'search'));
    }

    public function inactiveList(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $oneMonthAgo = now()->subDays(30);

        $query = User::where(function ($q) use ($oneMonthAgo) {
            $q->where('last_active_at', '<', $oneMonthAgo)->orWhereNull('last_active_at');
        });
        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('phone', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('locality', 'like', $like);
            });
        }

        $inactiveUsers = $query->latest('created_at')->paginate($perPage)->withQueryString();
        return view('admin.inactive-list', compact('inactiveUsers', 'perPage', 'perPageOptions', 'search'));
    }

    // ==========================================
    // HELPER: IMAGE UPLOAD
    // ==========================================

    private function handleImageUpload(Request $request, string $fileKey, string $urlKey, string $folder, ?string $default = null): string
    {
        if ($request->hasFile($fileKey)) {
            $file = $request->file($fileKey);
            $fileName = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = public_path("uploads/{$folder}");
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $file->move($path, $fileName);
            return asset("uploads/{$folder}/{$fileName}");
        }

        if (!empty($request->input($urlKey))) {
            return trim($request->input($urlKey));
        }

        return $default ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCQz2_7z7Uv1rE5y6mIe35F7kQ2jD1k4E3wN1P9Q6qZg1i6aN6qF2pP1o8sL8R2hT6jU7y9zM4tP5aW';
    }

    /**
     * Save up to 5 images (uploaded files + optional URLs + kept existing images).
     */
    private function handleMultiImageUpload(
        Request $request,
        string $filesKey,
        string $singleFileKey,
        string $urlKey,
        string $folder,
        array $existingImages = [],
        ?string $default = null
    ): array {
        $images = array_values(array_filter($existingImages));
        $destPath = public_path("uploads/{$folder}");

        $saveFile = function ($file) use ($destPath, $folder) {
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            $fileName = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($destPath, $fileName);
            return asset("uploads/{$folder}/{$fileName}");
        };

        if ($request->hasFile($filesKey)) {
            foreach ((array) $request->file($filesKey) as $file) {
                if ($file && $file->isValid() && count($images) < 5) {
                    $images[] = $saveFile($file);
                }
            }
        }

        if ($request->hasFile($singleFileKey) && count($images) < 5) {
            $single = $request->file($singleFileKey);
            if ($single && $single->isValid()) {
                $images[] = $saveFile($single);
            }
        }

        $rawUrlInput = $request->input($urlKey);
        if (!empty($rawUrlInput)) {
            $urls = is_array($rawUrlInput)
                ? $rawUrlInput
                : preg_split('/[\r\n,]+/', (string) $rawUrlInput);
            foreach ($urls as $u) {
                $u = trim((string) $u);
                if ($u !== '' && filter_var($u, FILTER_VALIDATE_URL) && !in_array($u, $images, true) && count($images) < 5) {
                    $images[] = $u;
                }
            }
        }

        if (empty($images)) {
            $images[] = $default ?: 'https://placehold.co/600x500?text=Sellorax+Appliance';
        }

        return array_slice($images, 0, 5);
    }
}

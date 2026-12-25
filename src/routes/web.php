<?php

use Illuminate\Support\Facades\Route;
use App\Services\StorefrontApi;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

Route::post('/locale', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', 'in:vi,en,cs'],
    ]);

    $request->session()->put('locale', $data['locale']);
    app()->setLocale($data['locale']);

    return back();
})->name('locale.set');

Route::get('/login/{role?}', [AuthController::class, 'loginForm'])->where('role', 'user|dealer')->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register/{role?}', [AuthController::class, 'registerForm'])->where('role', 'user|dealer')->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', function () {
        $orders = auth()->user()->orders()->latest()->with('items')->get();
        return view('account', compact('orders'));
    })->name('account');
    Route::get('/account/orders/{order}', function (\App\Models\Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items');
        return view('account.order-detail', compact('order'));
    })->name('account.orders.show');
    Route::put('/account/profile', function (Request $request) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.auth()->id()],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:2000'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'tax_id' => ['nullable', 'string', 'max:100'],
        ]);

        auth()->user()->update($data);

        return back()->with('profile_updated', 'Thông tin tài khoản đã được cập nhật.');
    })->name('account.profile.update');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/favorites/{slug}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/favorites/ids', [FavoriteController::class, 'ids'])->name('favorites.ids');
    Route::get('/favorites', function (StorefrontApi $api) {
        $slugs = auth()->user()->favorites()->pluck('product_slug');
        $products = $slugs->map(fn ($slug) => $api->product($slug))->filter();
        return view('favorites', ['products' => $products]);
    })->name('favorites.index');
});

Route::middleware(['auth', 'role:dealer'])->group(function () {
    Route::get('/dealer/dashboard', function () {
        $orders = auth()->user()->orders()->latest()->with('items')->get();
        return view('dealer.dashboard', compact('orders'));
    })->name('dealer.dashboard');
});

Route::get('/', function (StorefrontApi $api) {
    return view('home', [
        'categories' => $api->categories(),
        'featured' => $api->products('featured'),
        'snacks' => $api->products('snacks'),
        'drinks' => $api->products('drinks'),
        'household' => $api->products('household'),
    ]);
});

Route::get('/products', function (StorefrontApi $api) {
    $category = request('category');
    $brand = request('brand');
    $sort = request('sort');
    $products = $api->products('all', ['category' => $category, 'brand' => $brand, 'q' => request('q')]);

    if ($sort === 'price_asc') usort($products, fn ($a, $b) => (float) $a['price'] <=> (float) $b['price']);
    if ($sort === 'price_desc') usort($products, fn ($a, $b) => (float) $b['price'] <=> (float) $a['price']);
    if ($sort === 'name') usort($products, fn ($a, $b) => strcmp((string) $a['name'], (string) $b['name']));

    $brands = collect($api->products('all'))->pluck('brand')->filter()->unique()->sort()->values();

    return view('products.index', [
        'products' => $products,
        'categories' => $api->categories(),
        'selectedCategory' => $category,
        'selectedBrand' => $brand,
        'selectedSort' => $sort,
        'brands' => $brands,
    ]);
})->name('products.index');

Route::get('/products/{slug}', function (string $slug, StorefrontApi $api) {
    $product = $api->product($slug);
    abort_unless($product, 404);
    return view('products.show', compact('product'));
})->name('products.show');

Route::view('/cart', 'cart')->name('cart');
Route::middleware('auth')->group(function () {
    Route::view('/checkout', 'checkout')->name('checkout');
    Route::view('/checkout/success', 'checkout-success')->name('checkout.success');
});

Route::get('/sitemap.xml', function (StorefrontApi $api): Response {
    $urls = [
        ['loc' => url('/'), 'priority' => '1.0'],
        ['loc' => route('products.index'), 'priority' => '0.9'],
    ];

    foreach ($api->products('all') as $product) {
        $urls[] = ['loc' => route('products.show', $product['slug']), 'priority' => '0.7'];
    }

    $xml = view('sitemap', ['urls' => $urls])->render();

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});

Route::get('/robots.txt', function (): Response {
    $content = "User-agent: *\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n";

    return response($content, 200, ['Content-Type' => 'text/plain']);
});


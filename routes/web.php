<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{AdminController,AuthsController,AdminOrderController};
use App\Http\Controllers\{
    CartController,
    AuthController,
   AccountController,
    WishlistController,
    ContactController,
    CheckoutController,
    MyAccountController,
    CategoryController,

    ProductController,
    OrderController,
   AdminAuthController
};


/*
|--------------------------------------------------------------------------
| MAIN PAGES
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('sharks'));
Route::get('/layout/main', fn() => view('cart'));

Route::view('/shoes', 'shoes');
Route::view('/men', 'men');
Route::view('/women', 'women');
Route::view('/kids', 'kids');
Route::view('/outlets', 'outlets');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/
Route::get('/signin', [AuthController::class, 'showSignInForm'])->name('signin');
Route::post('/signin', [AuthController::class, 'signin'])->name('signin.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/search', [ProductController::class, 'search'])->name('search');

/*
|--------------------------------------------------------------------------
| USER ACCOUNT (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/myaccount', [MyAccountController::class, 'index'])->name('myaccount.index');
    Route::post('/myaccount/update', [MyAccountController::class, 'update'])->name('myaccount.update');

    Route::get('/home', [AuthController::class, 'home'])->name('dashboard');
    Route::post('/profile/upload', [AuthController::class, 'uploadProfile'])->name('profile.upload');
    Route::post('/profile/remove', [AuthController::class, 'removeProfile'])->name('profile.remove');
});

/*
|--------------------------------------------------------------------------
| CART
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
Route::get('/cart/total', [CartController::class, 'getTotal'])->name('cart.total');

Route::middleware('auth')->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/buy-now', [CartController::class, 'buyNow'])->name('cart.buyNow');
});

/*
|--------------------------------------------------------------------------
| CHECKOUT (FINALIZED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // 🛒 Show cart checkout (multiple items)
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');

    // 🛍️ Single product checkout (Buy Now)
   // Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::get('/checkout/{id}', [CheckoutController::class, 'show'])->name('checkout.single');

    // 🧾 Temporarily store selected cart items
    Route::post('/checkout/store', [CheckoutController::class, 'storeCart'])->name('checkout.store');

    // ✅ Complete the checkout process
    Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');

    // 📦 Orders list + cancel
    Route::get('/orders', [CheckoutController::class, 'list'])->name('orders.list');
    Route::delete('/orders/{id}/cancel', [CheckoutController::class, 'cancel'])->name('orders.cancel');
});
Route::get('/checkout/{id}', [CheckoutController::class, 'show'])->name('checkout.single');

// ✅ For "checkout all" from cart (AJAX)
Route::post('/checkout/cart', [CheckoutController::class, 'storeCart'])->name('checkout.cart');

// ✅ For placing the order (from checkout page)
Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');
/*
|--------------------------------------------------------------------------
| WISHLIST
|--------------------------------------------------------------------------
*/
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::middleware('auth')->group(function () {
    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::get('/wishlist/fetch', [WishlistController::class, 'fetch'])->name('wishlist.fetch');
});


/*
|--------------------------------------------------------------------------
| FOOTER PAGES
|--------------------------------------------------------------------------
*/
Route::view('/contact', 'footer.contactus')->name('footer.contactus');
Route::post('/contact/send', [ContactController::class, 'send'])->name('footer.contact.send');
Route::view('/about', 'footer.aboutus')->name('footer.aboutus');
Route::view('/ourstore', 'footer.ourstore')->name('footer.ourstore');
Route::view('/shipping', 'footer.shipping')->name('footer.shipping');
Route::view('/return-policy', 'footer.returnpolicy')->name('footer.returnpolicy');
Route::view('/privacy-policy', 'footer.privacypolicy')->name('footer.privacypolicy');
Route::view('/cookiespolicy', 'footer.cookiespolicy')->name('footer.cookiespolicy');
Route::view('/faq', 'footer.faq')->name('footer.faq');
Route::view('/terms', 'footer.terms&condition')->name('footer.terms&condition');
Route::view('/counterfeiting', 'footer.counterfeiting')->name('footer.counterfeiting');

/*
|--------------------------------------------------------------------------
| LANGUAGE & CURRENCY
|--------------------------------------------------------------------------
*/
Route::get('/set-lang/{lang}', function ($lang, Request $request) {
    $allowed = ['en', 'ja', 'ko', 'es'];
    if (in_array($lang, $allowed)) {
        session(['applocale' => $lang]);
        app()->setLocale($lang);
        return redirect()->back()->withCookie(cookie('applocale', $lang, 60 * 24 * 30));
    }
    return redirect()->back();
})->name('set.lang');

Route::get('/set-currency/{currency}', function ($currency) {
    $allowed = ['USD', 'JPY', 'GBP', 'PHP'];
    if (in_array($currency, $allowed)) {
        session(['currency' => $currency]);
        return redirect()->back()->withCookie(cookie('currency', $currency, 60 * 24 * 30));
    }
    return redirect()->back();
})->name('set.currency');

/*
|--------------------------------------------------------------------------
| CATEGORIES
|--------------------------------------------------------------------------
*/
Route::get('/category/boots', [CategoryController::class, 'boots'])->name('category.boots');

Route::get('/category/lowcut', [CategoryController::class, 'lowcut']);
// Shoes
Route::view('/category/slippers', 'categories.slippers');
Route::view('/category/sneakers', 'categories.sneakers');
Route::view('/category/loafers', 'categories.loafers');

// Men
Route::view('/mentshirts', 'categories.mentshirts');
Route::view('/mensleeveless', 'categories.mensleeveless');
Route::view('/mensweatshirts', 'categories.mensweatshirts');
Route::view('/menjeans', 'categories.menjeans');
Route::view('/menjoggers', 'categories.menjoggers');
Route::view('/menjorts', 'categories.menjorts');
Route::view('/menbags', 'categories.menbags');
Route::view('/menwatches', 'categories.menwatches');
Route::view('/menhats', 'categories.menhats');

// Women
Route::view('/womentshirts', 'categories.womentshirts');
Route::view('/womencroptops', 'categories.womencroptops');
Route::view('/womensweaters', 'categories.womensweaters');
Route::view('/womenjeans', 'categories.womenjeans');
Route::view('/womenshorts', 'categories.womenshorts');
Route::view('/womenskirts', 'categories.womenskirts');
Route::view('/womenbags', 'categories.womenbags');
Route::view('/womennecklaces', 'categories.womennecklaces');
Route::view('/womensunglasses', 'categories.womensunglasses');

// Kids
Route::view('/kidstshirts', 'categories.kidstshirts');
Route::view('/kidssweatshirts', 'categories.kidssweatshirts');
Route::view('/kidssleeveless', 'categories.kidssleeveless');
Route::view('/kidsjoggers', 'categories.kidsjoggers');
Route::view('/kidsshorts', 'categories.kidsshorts');
Route::view('/kidsjeans', 'categories.kidsjeans');
Route::view('/kidssocks', 'categories.kidssocks');
Route::view('/kidstoys', 'categories.kidstoys');
Route::view('/kidsbags', 'categories.kidsbags');


//--------------------------------------------------------------------------
Route::post('/checkout/store', [CheckoutController::class, 'storeCart'])->name('checkout.store');
//Route::get('/checkout/{id?}', [CheckoutController::class, 'show'])->name('checkout.show');

//------------------------------------------------------------------------- -
Route::get('/womentshirts', [CategoryController::class, 'womentshirts'])->name('womentshirts');
Route::get('/mentshirts', [CategoryController::class, 'mentshirts'])->name('mentshirts');
Route::get('/mentanktops', [CategoryController::class, 'mentanktops'])->name('mentanktops');
use App\Models\Product;

Route::get('/mensweatshirts', function () {
    $products = Product::where('category', 'mensweatshirts')->get();
    return view('categories.mensweatshirts', compact('products'));
});
Route::get('/menjeans', function () {
    $products = Product::where('category', 'menjeans')->get();
    return view('categories.menjeans', compact('products'));
});
Route::get('/menjoggers', function () {
    $products = Product::where('category', 'menjoggers')->get();
    return view('categories.menjoggers', compact('products'));
});
Route::get('/menjorts', function () {
    $products = Product::where('category', 'menjorts')->get();
    return view('categories.menjorts', compact('products'));
});
Route::get('/menbags', function () {
    $products = Product::where('category', 'menbags')->get();
    return view('categories.menbags', compact('products'));
});
Route::get('/menwatches', function () {
    $products = Product::where('category', 'menwatches')->get();
    return view('categories.menwatches', compact('products'));
});
Route::get('/mencaps', function () {
    $products = Product::where('category', 'mencaps')->get();
    return view('categories.mencaps', compact('products'));
});
Route::get('/womencroptops', function () {
    $products = Product::where('category', 'womencroptops')->get();
    return view('categories.womencroptops', compact('products'));
});
Route::get('/womensweaters', function () {
    $products = Product::where('category', 'womensweaters')->get();
    return view('categories.womensweaters', compact('products'));
});
Route::get('/womenjeans', function () {
    $products = Product::where('category', 'womenjeans')->get();
    return view('categories.womenjeans', compact('products'));
});
Route::get('/womenshorts', function () {
    $products = Product::where('category', 'womenshorts')->get();
    return view('categories.womenshorts', compact('products'));
});
Route::get('/womenskirts', function () {
    $products = Product::where('category', 'womenskirts')->get();
    return view('categories.womenskirts', compact('products'));
});
Route::get('/womenbags', function () {
    $products = Product::where('category', 'womenbags')->get();
    return view('categories.womenbags', compact('products'));
});
Route::get('/womennecklaces', function () {
    $products = Product::where('category', 'womennecklaces')->get();
    return view('categories.womennecklaces', compact('products'));
});
Route::get('/womensunglasses', function () {
    $products = Product::where('category', 'womensunglasses')->get();
    return view('categories.womensunglasses', compact('products'));
});
Route::get('/kidstshirts', function () {
    $products = Product::where('category', 'kidstshirts')->get();
    return view('categories.kidstshirts', compact('products'));
});
Route::get('/kidstanktops', function () {
    $products = Product::where('category', 'kidstanktops')->get();
    return view('categories.kidstanktops', compact('products'));
});
Route::get('/kidssweatshirts', function () {
    $products = Product::where('category', 'kidssweatshirts')->get();
    return view('categories.kidssweatshirts', compact('products'));
});
Route::get('/kidsjeans', function () {
    $products = Product::where('category', 'kidsjeans')->get();
    return view('categories.kidsjeans', compact('products'));
});
Route::get('/kidsjoggers', function () {
    $products = Product::where('category', 'kidsjoggers')->get();
    return view('categories.kidsjoggers', compact('products'));
});
Route::get('/kidsshorts', function () {
    $products = Product::where('category', 'kidsshorts')->get();
    return view('categories.kidsshorts', compact('products'));
});
Route::get('/kidsbackpacks', function () {
    $products = Product::where('category', 'kidsbackpacks')->get();
    return view('categories.kidsbackpacks', compact('products'));
});
Route::get('/kidssocks', function () {
    $products = Product::where('category', 'kidssocks')->get();
    return view('categories.kidssocks', compact('products'));
});
Route::get('/kidstoys', function () {
    $products = Product::where('category', 'kidstoys')->get();
    return view('categories.kidstoys', compact('products'));
});


/*
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| USER ORDERS (Normal users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.list');
    Route::delete('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTH (Login & Logout)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    // 🔐 Admin Auth Routes
    Route::get('/login', [AuthsController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthsController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthsController::class, 'logout'])->name('admin.logout');

    // 🧭 Admin Protected Routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
        Route::patch('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])
            ->name('admin.orders.updateStatus');
        Route::patch('/orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])
            ->name('admin.orders.verifyPayment');
    });
Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders'); 
Route::patch('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.updateStatus'); 
Route::patch('/orders/{order}/update-payment', [AdminOrderController::class, 'updatePayment'])->name('admin.orders.updatePayment');
Route::patch('/admin/orders/{order}/confirm', [App\Http\Controllers\Admin\AdminOrderController::class, 'confirm'])
    ->name('admin.orders.confirm');


});

Route::patch('/admin/orders/{id}/status', [App\Http\Controllers\Admin\AdminOrderController::class, 'updateStatus'])
    ->name('admin.orders.updateStatus');




<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

// ===== SEO =====
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// ===== BOUTIQUE PUBLIQUE =====
Route::get('/', [PagesController::class, 'home'])->name('home');
Route::get('/apropos', [PagesController::class, 'apropos'])->name('apropos');
Route::get('/produits', [PagesController::class, 'services'])->name('services');
Route::get('/produits/{id}', [PagesController::class, 'show'])->name('produit.show');
Route::redirect('/services', '/produits', 301);

// ===== AUTHENTIFICATION =====
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [RegisterController::class, 'create'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'store']);
    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store']);
});
Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// ===== PANIER =====
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/panier/modifier/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/supprimer/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/panier/vider', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/panier/coupon', [CouponController::class, 'apply'])->name('coupon.apply');
Route::delete('/panier/coupon', [CouponController::class, 'remove'])->name('coupon.remove');

// ===== AVIS PRODUITS (auth requise) =====
Route::post('/produits/{id}/avis', [ReviewController::class, 'store'])->name('reviews.store')->middleware('auth');

// ===== COMMANDE & PAIEMENT (auth requise) =====
Route::middleware('auth')->group(function () {
    Route::get('/commander', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/commander', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/commander/succes', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/mes-commandes', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/mes-commandes/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ===== STRIPE WEBHOOK =====
Route::post('/webhook/stripe', [WebhookController::class, 'stripe'])->name('webhook.stripe');

// ===== ADMIN =====
Route::get('/admin/connexion', [LoginController::class, 'create'])->name('admin.login');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produits', ProductController::class)->parameters(['produits' => 'product'])->names([
        'index' => 'products.index', 'create' => 'products.create', 'store' => 'products.store',
        'edit'  => 'products.edit',  'update' => 'products.update', 'destroy' => 'products.destroy',
    ]);

    Route::resource('categories', CategoryController::class)->except(['show'])->names([
        'index' => 'categories.index', 'create' => 'categories.create', 'store' => 'categories.store',
        'edit'  => 'categories.edit',  'update' => 'categories.update', 'destroy' => 'categories.destroy',
    ]);

    Route::get('commandes', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('commandes/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('commandes/{order}/statut', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('avis', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('avis/{review}/approuver', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('avis/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::resource('coupons', AdminCouponController::class)->except(['show'])->names([
        'index' => 'coupons.index', 'create' => 'coupons.create', 'store' => 'coupons.store',
        'edit'  => 'coupons.edit',  'update' => 'coupons.update', 'destroy' => 'coupons.destroy',
    ]);
});

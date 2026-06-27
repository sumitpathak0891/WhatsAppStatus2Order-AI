<?php

use App\Http\Controllers\AiProductController;
use App\Http\Controllers\WhatsAppLogController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\PublicCollectionController;
use App\Http\Controllers\ShareStatusController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\N8nWorkflowController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Settings\AiSettingController;
use App\Http\Controllers\Settings\GeneralSettingController;
use App\Http\Controllers\Settings\GoogleSettingController;
use App\Http\Controllers\Settings\N8nSettingController;
use App\Http\Controllers\Settings\ShippingSettingController;
use App\Http\Controllers\Settings\SystemInfoController;
use App\Http\Controllers\Settings\WhatsAppSettingController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard
Route::get('/', fn () => redirect()->route('dashboard'));

// ── Public product page (no auth required) ────────────────────────────────────
Route::get('/p/{slug}', [PublicProductController::class, 'show'])->name('product.show');
Route::post('/p/{slug}/track', [PublicProductController::class, 'trackInteraction'])->name('product.track');

// ── Public collection pages (no auth required) ────────────────────────────────
Route::get('/c/{slug}', [PublicCollectionController::class, 'show'])->name('collection.show');
Route::get('/c/{slug}/checkout', [PublicCollectionController::class, 'checkout'])->name('collection.checkout');
Route::post('/c/{slug}/place', [PublicCollectionController::class, 'placeOrder'])->name('collection.place');
Route::get('/order-success/{order_number}', [PublicCollectionController::class, 'orderSuccess'])->name('order.success');

// Google OAuth
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// ── Authenticated routes ──────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Products ──────────────────────────────────────────────────────────────
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/',                           [ProductController::class, 'index'])->name('index');
        Route::get('/create',                     [ProductController::class, 'create'])->name('create');
        Route::post('/',                          [ProductController::class, 'store'])->name('store');
        Route::get('/{product}',                  [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit',             [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}',                  [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}',               [ProductController::class, 'destroy'])->name('destroy');

        // Image management (AJAX)
        Route::post('/{product}/images',          [ProductImageController::class, 'store'])->name('images.store');
        Route::post('/{product}/images/reorder',  [ProductImageController::class, 'reorder'])->name('images.reorder');
        Route::delete('/images/{image}',          [ProductImageController::class, 'destroy'])->name('images.destroy');
        Route::post('/images/{image}/primary',    [ProductImageController::class, 'setPrimary'])->name('images.primary');

        // AI enrichment (AJAX)
        Route::post('/{product}/ai/enrich',       [AiProductController::class, 'enrich'])->name('ai.enrich');
        Route::post('/{product}/ai/apply',        [AiProductController::class, 'apply'])->name('ai.apply');

        // Share Status (Module 6)
        Route::get('/{product}/share',            [ShareStatusController::class, 'show'])->name('share');
        Route::post('/{product}/share/track',     [ShareStatusController::class, 'trackShare'])->name('share.track');
        Route::post('/{product}/ai-caption',      [ShareStatusController::class, 'aiCaption'])->name('ai-caption');
        Route::patch('/{product}/publish',        [ProductController::class, 'publish'])->name('publish');

        // Product AJAX autocomplete
        Route::get('/autocomplete/search',        [OrderController::class, 'autocompleteProducts'])->name('autocomplete');
    });

    // ── Collections ───────────────────────────────────────────────────────────
    Route::prefix('collections')->name('collections.')->group(function () {
        Route::get('/',                    [CollectionController::class, 'index'])->name('index');
        Route::get('/create',              [CollectionController::class, 'create'])->name('create');
        Route::post('/',                   [CollectionController::class, 'store'])->name('store');
        Route::get('/{collection}',        [CollectionController::class, 'show'])->name('show');
        Route::get('/{collection}/edit',   [CollectionController::class, 'edit'])->name('edit');
        Route::put('/{collection}',        [CollectionController::class, 'update'])->name('update');
        Route::delete('/{collection}',     [CollectionController::class, 'destroy'])->name('destroy');
        Route::post('/{collection}/products', [CollectionController::class, 'updateProducts'])->name('products');
        Route::post('/{collection}/regenerate-token', [CollectionController::class, 'regenerateToken'])->name('regenerate-token');
    });

    // ── Orders ────────────────────────────────────────────────────────────────
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/',                           [OrderController::class, 'index'])->name('index');
        Route::get('/create',                     [OrderController::class, 'create'])->name('create');
        Route::post('/',                          [OrderController::class, 'store'])->name('store');
        Route::get('/export-csv',                 [OrderController::class, 'exportCsv'])->name('export-csv');
        Route::get('/autocomplete/products',      [OrderController::class, 'autocompleteProducts'])->name('autocomplete-products');
        Route::get('/autocomplete/customers',     [OrderController::class, 'autocompleteCustomers'])->name('autocomplete-customers');
        Route::get('/{order}',                    [OrderController::class, 'show'])->name('show');
        Route::patch('/{order}/status',           [OrderController::class, 'updateStatus'])->name('update-status');
        Route::post('/{order}/notify-dealer',     [OrderController::class, 'notifyDealer'])->name('notify-dealer');
        Route::post('/{order}/sync-sheet',        [OrderController::class, 'syncSheet'])->name('sync-sheet');
    });

    // ── Customers ─────────────────────────────────────────────────────────────
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/',                           [CustomerController::class, 'index'])->name('index');
        Route::get('/create',                     [CustomerController::class, 'create'])->name('create');
        Route::post('/',                          [CustomerController::class, 'store'])->name('store');
        Route::get('/export-csv',                 [CustomerController::class, 'exportCsv'])->name('export-csv');
        Route::get('/autocomplete',               [CustomerController::class, 'autocomplete'])->name('autocomplete');
        Route::get('/{customer}',                 [CustomerController::class, 'show'])->name('show');
        Route::put('/{customer}',                 [CustomerController::class, 'update'])->name('update');
    });

    // ── Dealers ───────────────────────────────────────────────────────────────
    Route::prefix('dealers')->name('dealers.')->group(function () {
        Route::get('/',                           [DealerController::class, 'index'])->name('index');
        Route::get('/create',                     [DealerController::class, 'create'])->name('create');
        Route::post('/',                          [DealerController::class, 'store'])->name('store');
        Route::get('/{dealer}',                   [DealerController::class, 'show'])->name('show');
        Route::get('/{dealer}/edit',              [DealerController::class, 'edit'])->name('edit');
        Route::put('/{dealer}',                   [DealerController::class, 'update'])->name('update');
        Route::delete('/{dealer}',                [DealerController::class, 'destroy'])->name('destroy');
        Route::post('/{dealer}/toggle-active',    [DealerController::class, 'toggleActive'])->name('toggle-active');
    });

    // ── Reports ───────────────────────────────────────────────────────────────
    Route::get('/reports',            [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Settings ──────────────────────────────────────────────────────────────
    Route::prefix('settings')->name('settings.')->group(function () {

        // General
        Route::get('general', [GeneralSettingController::class, 'index'])->name('general');
        Route::post('general', [GeneralSettingController::class, 'update'])->name('general.update');

        // AI
        Route::get('ai', [AiSettingController::class, 'index'])->name('ai');
        Route::post('ai', [AiSettingController::class, 'update'])->name('ai.update');
        Route::post('ai/test', [AiSettingController::class, 'testConnection'])->name('ai.test');

        // WhatsApp
        Route::get('whatsapp', [WhatsAppSettingController::class, 'index'])->name('whatsapp');
        Route::post('whatsapp', [WhatsAppSettingController::class, 'update'])->name('whatsapp.update');
        Route::post('whatsapp/test', [WhatsAppSettingController::class, 'testConnection'])->name('whatsapp.test');

        // Google
        Route::get('google', [GoogleSettingController::class, 'index'])->name('google');
        Route::post('google', [GoogleSettingController::class, 'update'])->name('google.update');
        Route::post('google/test', [GoogleSettingController::class, 'testConnection'])->name('google.test');

        // n8n
        Route::get('n8n', [N8nSettingController::class, 'index'])->name('n8n');
        Route::post('n8n', [N8nSettingController::class, 'update'])->name('n8n.update');
        Route::post('n8n/test', [N8nSettingController::class, 'testConnection'])->name('n8n.test');

        // Shipping
        Route::get('shipping', [ShippingSettingController::class, 'index'])->name('shipping');
        Route::post('shipping', [ShippingSettingController::class, 'update'])->name('shipping.update');
        Route::post('shipping/test', [ShippingSettingController::class, 'testConnection'])->name('shipping.test');

        // System Info
        Route::get('system', [SystemInfoController::class, 'index'])->name('system');
    });

    // ── WhatsApp Automation Logs ──────────────────────────────────────────────
    Route::get('/whatsapp-logs', [WhatsAppLogController::class, 'index'])->name('whatsapp.logs');

    // ── Automation / n8n Workflows ────────────────────────────────────────────
    Route::prefix('automation')->name('automation.')->group(function () {
        Route::get('/', [N8nWorkflowController::class, 'index'])->name('index');
        Route::get('{id}/download', [N8nWorkflowController::class, 'download'])->name('download');
        Route::get('{id}/preview', [N8nWorkflowController::class, 'preview'])->name('preview');
    });

});

require __DIR__ . '/auth.php';

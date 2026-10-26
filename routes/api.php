<?php

use App\Http\Controllers\Api\MobileAccountController;
use App\Http\Controllers\Api\MobileAuthController;
use App\Http\Controllers\Api\MobileCartController;
use App\Http\Controllers\Api\MobileHomeController;
use App\Http\Controllers\Api\MobileNotificationController;
use App\Http\Controllers\Api\MobileWishlistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'Hyper Mazaya',
        'version' => '1.0.0',
        'status' => 'online',
    ]);
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toIso8601String(),
    ]);
});

/*
|--------------------------------------------------------------------------
| Mobile (Flutter) API — guest-browse / login-at-checkout, same as website
|--------------------------------------------------------------------------
*/
Route::prefix('mobile')->group(function () {
    // Version check — force update gate
    Route::get('/version', [MobileHomeController::class, 'version']);

    // Public (guest can browse the storefront without logging in)
    Route::get('/home', [MobileHomeController::class, 'index']);
    Route::get('/categories', [MobileHomeController::class, 'categories']);
    Route::get('/search', [MobileHomeController::class, 'search']);
    Route::get('/offers', [MobileHomeController::class, 'offers']);
    Route::get('/announcements', [MobileHomeController::class, 'announcements']);

    // Barcode / item-code lookup for the app's "Scan Item" flow
    Route::get('/product', [MobileHomeController::class, 'product']);

    // Cart (guest via X-Guest-Id, or logged-in via Bearer token)
    Route::get('/cart', [MobileCartController::class, 'data']);
    Route::post('/cart/add', [MobileCartController::class, 'add']);
    Route::post('/cart/update', [MobileCartController::class, 'update']);
    Route::post('/cart/remove', [MobileCartController::class, 'remove']);
    Route::post('/cart/clear', [MobileCartController::class, 'clear']);

    // Wishlist (guest via X-Guest-Id, or logged-in via Bearer token)
    Route::get('/wishlist', [MobileWishlistController::class, 'index']);
    Route::post('/wishlist/add', [MobileWishlistController::class, 'add']);
    Route::post('/wishlist/remove', [MobileWishlistController::class, 'remove']);
    Route::post('/wishlist/clear', [MobileWishlistController::class, 'clear']);

    // Auth
    Route::post('/register', [MobileAuthController::class, 'register'])
        ->middleware('throttle:10,1');
    Route::post('/login', [MobileAuthController::class, 'login'])
        ->middleware('throttle:10,1');
    Route::post('/login/2fa', [MobileAuthController::class, 'verify2fa'])
        ->middleware('throttle:10,1');
    Route::post('/login/2fa/resend', [MobileAuthController::class, 'resend2fa'])
        ->middleware('throttle:5,1');
    Route::post('/forgot-password', [MobileAuthController::class, 'forgotPassword'])
        ->middleware('throttle:5,1');

    // Token-protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [MobileAuthController::class, 'me']);
        Route::post('/logout', [MobileAuthController::class, 'logout']);
        Route::post('/checkout', [MobileCartController::class, 'checkout']);
        Route::get('/account/orders', [MobileAccountController::class, 'orders']);
        Route::get('/account/orders/{id}', [MobileAccountController::class, 'order']);
        Route::post('/account/orders/{id}/reorder', [MobileAccountController::class, 'reorder']);
        Route::post('/account/returns', [MobileAccountController::class, 'requestReturn']);
        Route::post('/push/token', [MobileAccountController::class, 'registerPushToken']);

        // In-app notification feed for the top-bar bell (no Firebase required)
        Route::get('/notifications', [MobileNotificationController::class, 'index']);
        Route::post('/notifications/read-all', [MobileNotificationController::class, 'markAllRead']);
        Route::post('/notifications/{id}/read', [MobileNotificationController::class, 'markRead']);
        Route::get('/account/addresses', [MobileAccountController::class, 'addresses']);
        Route::get('/account/addresses/default', [MobileAccountController::class, 'defaultAddress']);
        Route::post('/account/addresses', [MobileAccountController::class, 'storeAddress']);
        Route::put('/account/addresses/{id}', [MobileAccountController::class, 'updateAddress']);
        Route::delete('/account/addresses/{id}', [MobileAccountController::class, 'deleteAddress']);
        Route::post('/account/addresses/{id}/default', [MobileAccountController::class, 'setDefaultAddress']);
        Route::get('/account/payment-methods', [MobileAccountController::class, 'paymentMethods']);
        Route::put('/profile', [MobileAccountController::class, 'updateProfile']);
        Route::get('/orders/{id}/payment-url', [MobileCartController::class, 'paymentUrl']);
        Route::post('/verify-phone/send', [MobileAuthController::class, 'sendPhoneVerifyOtp'])
            ->middleware('throttle:5,1');
        Route::post('/verify-phone/confirm', [MobileAuthController::class, 'confirmPhoneVerify'])
            ->middleware('throttle:10,1');
        Route::post('/verify-email/send', [MobileAuthController::class, 'sendEmailVerifyOtp'])
            ->middleware('throttle:5,1');
        Route::post('/verify-email/confirm', [MobileAuthController::class, 'confirmEmailVerify'])
            ->middleware('throttle:10,1');
    });
});


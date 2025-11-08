<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\HomePageController;
use App\Http\Controllers\Frontend\SubscriptionController;
use App\Http\Controllers\Frontend\UserDashboardController;
use App\Http\Controllers\Frontend\UserPayoutController;
use App\Http\Controllers\Frontend\WishListController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['maintenance.mode', 'translation']], function () {

    Route::controller(HomePageController::class)->group(function () {
        Route::get('/', 'index')->name('home');
        Route::get('change-theme/{name}', 'changeTheme')->name('change-theme');

        Route::get('about', 'about')->name('about');
        Route::get('faq', 'faq')->name('faq');
        Route::get('pricing-plan', 'pricing_plan')->name('pricing-plan');

        Route::get('privacy-policy', 'privacyPolicy')->name('privacy-policy');
        Route::get('terms-conditions', 'termsCondition')->name('terms-condition');
        Route::get('page/{slug}', 'customPage')->name('custom-page');

    });
    Route::view('contact', 'frontend.pages.contact')->name('contact');

    Route::controller(BlogController::class)->group(function () {
        Route::get('blogs', 'index')->name('blogs');
        Route::get('blogs/{slug}', 'show')->name('single.blog');
        Route::post('blogs/{slug}', 'blogCommentStore')->name('blog.comment.store')->middleware(['auth:web', 'verified']);
    });

    Route::middleware('auth:web')->group(function () {
        Route::controller(UserDashboardController::class)->group(function () {
            Route::get('dashboard', 'dashboard')->name('dashboard');
            Route::middleware('multi.vendor')->group(function () {
                Route::middleware('kyc.verify')->group(function () {
                    Route::get('become-an-author', 'become_an_author_page')->name('become.author.page');
                    Route::post('become-an-author', 'become_an_author')->name('become.author');
                    Route::get('select-product-category', 'select_product_category')->name('select.product.category');
                });
                Route::get('reviews', 'reviews')->name('reviews');

                Route::controller(UserPayoutController::class)->group(function () {
                    Route::get('payouts', 'payouts')->name('payouts');
                    Route::get('payouts-request', 'create_payout')->name('create-payout');
                    Route::get('get-withdraw-info/{id}', 'getWithDrawAccountInfo')->name('get-withdraw-info');
                    Route::post('payouts-request', 'store')->name('store-payout');
                });
                Route::controller(SubscriptionController::class)->group(function () {
                    Route::get('subscription', 'index')->name('subscription');
                    Route::get('set-feature-product', 'set_feature')->name('set-feature-product');
                    Route::post('set-feature-store', 'set_feature_store')->name('set-feature-store');
                });
            });
            Route::post('contact-with-author', 'contact_with_author')->name('contact-with-author');
            Route::post('product-comment', 'product_comment')->name('product-comment');

            Route::get('orders', 'orders')->name('orders');
            Route::get('orders/{order_id}', 'order_show')->name('order.show');
            Route::get('download', 'download')->name('download');
            Route::get('download/{slug}', 'downloadProduct')->name('download.product');
            Route::post('product-review/{slug}', 'productReview')->name('product-review');
        });
        Route::controller(WishListController::class)->group(function () {
            Route::get('wishlist', 'index')->name('wishlist.index');
            Route::get('wishlist/{product:slug}', 'update')->name('wishlist.update');
            Route::delete('wishlist/remove/{product:slug}', 'destroy')->name('wishlist.remove');
        });

        Route::controller(CartController::class)->group(function () {
            Route::get('carts', 'index')->name('carts');
            Route::post('add-to-cart/{product:slug}', 'addToCart')->name('add.cart')->withoutMiddleware('auth:web');
            Route::get('remove-from-cart/{product:slug}', 'removeFromCart')->name('remove.cart');
            Route::post('apply-coupon', 'apply_coupon')->name('apply-coupon');
            Route::get('checkout', 'checkout')->name('checkout');
        });

        //Profile route
        Route::get('account', [ProfileController::class, 'index'])->name('account.edit');
        Route::patch('account', [ProfileController::class, 'update'])->name('account.update');
        Route::patch('account-social-media', [ProfileController::class, 'updateSocialMedia'])->name('account.social.update');
        Route::delete('account', [ProfileController::class, 'destroy'])->name('account.destroy');
        Route::post('update-password', [ProfileController::class, 'update_password'])->name('update.account-password');
        Route::post('update-account-image', [ProfileController::class, 'update_image'])->name('update.account-image');
        Route::post('submit-account-kyc', [ProfileController::class, 'submit_kyc_verification'])->name('submit.account-kyc');
    });
    Route::controller(FrontendController::class)->group(function () {
        Route::get('products', 'products')->name('products.index');
        Route::get('products/{slug}', 'show_product')->name('products.show');
        Route::get('seller/{username}/profile', 'author_profile')->name('author-profile');
        Route::get('seller/{username}/portfolio', 'author_portfolio')->name('author-portfolio');
    });

});

Route::controller(DashboardController::class)->group(function () {
    Route::get('set-language', 'setLanguage')->name('set-language');
    Route::get('set-currency', 'setCurrency')->name('set-currency');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';

//maintenance mode route
Route::get('maintenance-mode', function () {
    $setting = cache()->get('setting', null);
    return $setting?->maintenance_mode ? view('global.maintenance') : redirect()->route('home');
})->name('maintenance.mode');

Route::fallback(function () {
    abort(404);
});

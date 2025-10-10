<?php

use App\Http\Controllers\Api\Category\CategoryController;
use App\Http\Controllers\Api\Chat\ChatController;
use App\Http\Controllers\Api\Company\CheckoutController;
use App\Http\Controllers\Api\Company\CompanyProfileController;
use App\Http\Controllers\Api\Contact\ContactController;
use App\Http\Controllers\Api\Country\CountryController;
use App\Http\Controllers\Api\Currency\CurrencyController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\Interest\InterestController;
use App\Http\Controllers\Api\Language\LanguageController;
use App\Http\Controllers\Api\OurVideo\OurVideoController;
use App\Http\Controllers\Api\ProductType\ProductTypeController;
use App\Http\Controllers\Api\State\StateController;
use App\Http\Controllers\Api\StripeConnectController;
use App\Http\Controllers\Api\StripeWebhookController;
use App\Http\Controllers\Api\UGC\OrderController;
use App\Http\Controllers\Api\UGC\OverviewController;
use App\Http\Controllers\Api\UGC\TransactionController;
use App\Http\Controllers\Api\UGCCreator\PortfolioController;
use App\Http\Controllers\Api\UGCCreator\ProductController;
use App\Http\Controllers\Api\UGCCreator\UGCProfileController;
use App\Http\Controllers\Api\UGCCreatorController;
use App\Http\Controllers\Api\VideoFile\VideoFileController;
use App\Http\Controllers\Api\VideoLength\VideoLengthController;
use App\Http\Controllers\Api\VideoQuantity\VideoQuantityController;
use Illuminate\Support\Facades\Route;
use PhpOffice\PhpSpreadsheet\Calculation\Functions;

Route::post('/contact', [ContactController::class, 'store']);

Route::middleware('jwt.verify')->group(function () {

    Route::middleware('company')->prefix('/company')->group(function () {
        Route::get('/details', [CompanyProfileController::class, 'index']);
        Route::post('/update/details', [CompanyProfileController::class, 'update']);

        Route::controller(CheckoutController::class)->group(function(){
            Route::post("/order/service",'orderService');
        });

        Route::controller(\App\Http\Controllers\Api\Company\OrderController::class)->group(function(){
            Route::get('/all-orders','index');
            Route::get('/order/{id}','orderDetails');
            Route::post('/review','storeReview');
            Route::post('/order/{id}/change-status','changeOrderStatus');
        });

    });

    Route::middleware('ugc')->prefix('/ugc')->group(function () {
        Route::get('/details', [UGCProfileController::class, 'index']);
        Route::post('/update/details', [UGCProfileController::class, 'update']);
        Route::get('/update/availability', [UGCProfileController::class, 'updateAvailability']);
        // UGC Creator portfolio routes
        Route::controller(PortfolioController::class)->group(function () {
            Route::post('/create/portfolio', 'store');
            Route::get('/get/portfolio/{id}', 'show');
            Route::get('/download/portfolio/{id}', 'download');
            Route::post('/update/portfolio/{id}', 'update');
            Route::delete('/delete/portfolio/{id}', 'destroy');
            Route::get('/portfolios', 'index');
        });
        Route::controller(ProductController::class)->group(function () {
            Route::post('/create/product', 'store');
            Route::get('/product/lists', 'index');
            Route::get('/single/product/{id}', 'show');
            Route::post('/update/product/{id}', 'update');
        });
        Route::post('/stripe/connect', [StripeConnectController::class, 'connect']);
        Route::controller(TransactionController::class)->group(function(){
            Route::get('/transaction-history','index');
        });
        Route::controller(OrderController::class)->group(function(){
            Route::get('/all-orders','index');
            Route::get('/order/{id}','orderDetails');
            Route::post('/order/{id}/change-status','changeOrderStatus');
        });
        Route::get('/overview',[OverviewController::class,'index']);
    });

    Route::controller(ChatController::class)->group(function () {
        Route::post('/send-message/{id}', 'sendMessage');
        Route::get('/chat/{id}', 'getChat');
        Route::get('/conversations', 'conversations');
    });
});



Route::get('/all-portfolios',[PortfolioController::class,'allPortfolios']);

// Categories api
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/ugc/categories', [CategoryController::class, 'show']);
Route::get('/product-types', [ProductTypeController::class, 'index']);
Route::get('/product-types/{id}/video-length', [ProductTypeController::class, 'videoTypeWiseVideoLength']);
Route::get('/video-files', [VideoFileController::class, 'index']);
Route::get('/video-lengths', [VideoLengthController::class, 'index']);
Route::get('/video/type/{id}/length',[VideoLengthController::class,'typeWiseVideoLength']);
Route::get('/interests', [InterestController::class, 'index']);
Route::get('/currencies', [CurrencyController::class, 'index']);
Route::get('/languages', [LanguageController::class, 'index']);
Route::get('/countries', [CountryController::class, 'index']);
Route::get('/states', [StateController::class, 'index']);

Route::get('/video-quantity',[VideoQuantityController::class,'index']);
Route::get('/video-quantity/{id}/extra-video-length',[VideoQuantityController::class,'videoQuantityWiseExtraLength']);

// UGC Creator public route

Route::get('/ugc/creators', [UGCCreatorController::class, 'index']);
// Route::get('/all/creators',[UGCCreatorController::class,'allCreators']);
Route::get('/creator/details/{id}',[UGCCreatorController::class,'creatorDetails'])->middleware('jwt.verify');

Route::controller(StripeConnectController::class)->group(function () {
    Route::get('/connect/success', 'success')->name('connect.success');
    Route::get('/connect/cancel', 'cancel')->name('connect.cancel');
});

Route::get('/home-content',[HomeController::class,'index']);
Route::get('/privacy-policy',[HomeController::class,'privacyPolicy']);
Route::get('/faqs',[HomeController::class,'faqs']);
Route::get('/dynamic-pages',[HomeController::class,'dynamicPages']);
Route::get('/dynamic-page/{slug}',[HomeController::class,'dynamicPage']);

Route::controller(CheckoutController::class)->group(function(){
    Route::get('/checkout/success','checkoutSuccess')->name('checkout.success');
    Route::get('/checkout/cancel','checkoutCancel')->name('checkout.cancel');
});
Route::get('/our-videos',[OurVideoController::class,'index']);
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleWebhook']);
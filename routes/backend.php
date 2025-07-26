<?php

use App\Http\Controllers\Api\Chat\ChatController;
use App\Http\Controllers\Web\Backend\Buyout\BuyoutController;
use App\Http\Controllers\Web\Backend\Category\CategoryController;
use App\Http\Controllers\Web\Backend\CMS\HomeBannerController;
use App\Http\Controllers\Web\Backend\CMS\HomeSkabeWorksController;
use App\Http\Controllers\Web\Backend\CMS\HomeUGCAdvantageController;
use App\Http\Controllers\Web\Backend\CMS\HomeUGCController;
use App\Http\Controllers\Web\Backend\Currency\CurrencyController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\ExtraVideoLength\ExtraVideoLengthController;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\Interest\InterestController;
use App\Http\Controllers\Web\Backend\OurVideo\OurVideoController;
use App\Http\Controllers\Web\Backend\ProductType\ProductTypeController;
use App\Http\Controllers\Web\Backend\Revision\RevisionController;
use App\Http\Controllers\Web\Backend\VideoFile\VideoFileController;
use App\Http\Controllers\Web\Backend\VideoLength\VideoLengthController;
use App\Http\Controllers\Web\Backend\VideoQuantity\VideoQuantityController;
use App\Http\Controllers\Web\Backend\VideoType\VideoTypeController;
use App\Http\Controllers\Web\Backend\VideoTypeLength\VideoTypeLengthController;
use App\Models\Revision;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
// FAQ Routes
Route::controller(FaqController::class)->group(function () {
    Route::get('/faqs', 'index')->name('admin.faqs.index');
    Route::get('/faqs/create', 'create')->name('admin.faqs.create');
    Route::post('/faqs/store', 'store')->name('admin.faqs.store');
    Route::get('/faqs/edit/{id}', 'edit')->name('admin.faqs.edit');
    Route::post('/faqs/update/{id}', 'update')->name('admin.faqs.update');
    Route::post('/faqs/status/{id}', 'status')->name('admin.faqs.status');
    Route::post('/faqs/destroy/{id}', 'destroy')->name('admin.faqs.destroy');
});

Route::prefix('/admin')->name('admin.cms.')->group(function () {
    Route::controller(HomeBannerController::class)->prefix('/home/banner/')->group(function () {
        Route::get('/', 'index')->name('home.banner.index');
        Route::post('/store', 'store')->name('home.banner.store');
    });

    Route::controller(HomeUGCController::class)->prefix('/home/ugc/')->group(function () {
        Route::get('/', 'index')->name('home.ugc.index');
        Route::post('/store', 'store')->name('home.ugc.store');
    });

    Route::controller(HomeUGCAdvantageController::class)->prefix('/home/advantage/')->group(function () {
        Route::get('/', 'index')->name('home.advantage.index');
        Route::get('/create', 'create')->name('home.advantage.create');
        Route::post('/store', 'store')->name('home.advantage.store');
        Route::get('/edit/{id}', 'edit')->name('home.advantage.edit');
        Route::post('/update/{id}', 'update')->name('home.advantage.update');
        Route::post('/delete/{id}', 'destroy')->name('home.advantage.destroy');
        Route::post('/change_status/{id}', 'change_status')->name('home.advantage.change_status');
    });

    Route::controller(HomeSkabeWorksController::class)->prefix('/home/skabe/')->group(function () {
        Route::get('/', 'index')->name('home.skabe.index');
        Route::get('/create', 'create')->name('home.skabe.create');
        Route::post('/store', 'store')->name('home.skabe.store');
        Route::get('/edit/{id}', 'edit')->name('home.skabe.edit');
        Route::post('/update/{id}', 'update')->name('home.skabe.update');
        Route::post('/delete/{id}', 'destroy')->name('home.skabe.destroy');
        Route::post('/change_status/{id}', 'change_status')->name('home.skabe.change_status');
    });
});

Route::resource('categories', CategoryController::class)->names('admin.categories');
Route::post('/category/status/{id}', [CategoryController::class, 'status'])->name('admin.categories.status');

// Currency routes
Route::resource('currencies', CurrencyController::class)->names('admin.currencies');
Route::post('/currency/status/{id}', [CurrencyController::class, 'status'])->name('admin.currencies.status');

// Interest routes
Route::resource('interests', InterestController::class)->names('admin.interests');
Route::post('/interest/status/{id}', [InterestController::class, 'status'])->name('admin.interests.status');

// Product Type routes
Route::resource('product-types', VideoTypeController::class)->names('admin.product-types');
Route::post('/product-types/status/{id}', [VideoTypeController::class, 'status'])->name('admin.product-types.status');

// video length routes
Route::resource('video-lengths', VideoLengthController::class)->names('admin.video-lengths');
Route::post('/video-lengths/status/{id}', [VideoLengthController::class, 'status'])->name('admin.video-lengths.status');

// video files routes
Route::resource('video-files', VideoFileController::class)->names('admin.video-files');
Route::post('/video-files/status/{id}', [VideoFileController::class, 'status'])->name('admin.video-files.status');

// video quantity routes
Route::resource('video-quantity', VideoQuantityController::class)->names('admin.video_quantity');
Route::post('/video-quantity/status/{id}', [VideoQuantityController::class, 'status'])->name('admin.video_quantity.status');

// Extra video quantity routes
Route::resource('extra-video-length', ExtraVideoLengthController::class)->names('admin.extra_video_length');
Route::post('/extra-video-length/status/{id}', [ExtraVideoLengthController::class, 'status'])->name('admin.extra_video_length.status');

// video types length routes
Route::resource('video-type-length', VideoTypeLengthController::class)->names('admin.video_type_length');
Route::post('/video-type-length/status/{id}', [VideoTypeLengthController::class, 'status'])->name('admin.video_type_length.status');

// Revision routes
Route::resource('revision', RevisionController::class)->names('admin.revision');
Route::post('/revision/status/{id}', [RevisionController::class, 'status'])->name('admin.revision.status');

Route::controller(BuyoutController::class)->group(function () {
        Route::get('/buyout', 'index')->name('admin.buyout.index');
        Route::post('/buyout-store', 'store')->name('admin.buyout.store');
    });
Route::get('/conversations',[ChatController::class,'conversations']);


Route::resource('our-video', OurVideoController::class)->names('admin.our_video');
Route::post('/our-video/status/{id}', [OurVideoController::class, 'status'])->name('admin.our_video.status');

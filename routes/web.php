<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FarmerController;
use App\Http\Controllers\Admin\FertilizerController;
use App\Http\Controllers\Admin\MachineryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\SeedController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\Website\WAboutController;
use App\Http\Controllers\Website\WBankController;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Website\WFertilizerController;
use App\Http\Controllers\Website\WInformationController;
use App\Http\Controllers\Website\WMachineryController;
use App\Http\Controllers\Website\WSeedController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('dashboard', function () {
//         return Inertia::render('dashboard');
//     })->name('dashboard');
// });

// admin routes start

Route::get('dashboard', [AdminController::class, 'index']);

// user
Route::get('dashboard/user', [UserController::class, 'index'])->middleware('auth');
Route::get('dashboard/user/add', [UserController::class, 'add'])->middleware('auth');
Route::get('dashboard/user/edit', [UserController::class, 'edit']);
Route::get('dashboard/user/view', [UserController::class, 'view']);
Route::post('dashboard/user/submit', [UserController::class, 'insert']);
Route::post('dashboard/user/update', [UserController::class, 'update']);
Route::post('dashboard/user/softdelete', [UserController::class, 'softdelete']);
Route::post('dashboard/user/restore', [UserController::class, 'restore']);
Route::post('dashboard/user/delete', [UserController::class, 'delete']);

// banner
Route::get('dashboard/banner', [BannerController::class, 'index']);
Route::get('dashboard/banner/add', [BannerController::class, 'add']);
Route::get('dashboard/banner/edit', [BannerController::class, 'edit']);
Route::get('dashboard/banner/view', [BannerController::class, 'view']);
Route::post('dashboard/banner/submit', [BannerController::class, 'insert']);
Route::post('dashboard/banner/update', [BannerController::class, 'update']);
Route::post('dashboard/banner/softdelete', [BannerController::class, 'softdelete']);
Route::post('dashboard/banner/restore', [BannerController::class, 'restore']);
Route::post('dashboard/banner/delete', [BannerController::class, 'delete']);

// farmer

Route::get('dashboard/farmer', [FarmerController::class, 'index']);
Route::get('dashboard/farmer/add', [FarmerController::class, 'add']);
Route::get('dashboard/farmer/edit', [FarmerController::class, 'edit']);
Route::get('dashboard/farmer/view', [FarmerController::class, 'view']);
Route::match(['get', 'post'], 'dashboard/farmer/submit', [FarmerController::class, 'insert']);
Route::post('dashboard/farmer/update', [FarmerController::class, 'update']);
Route::post('dashboard/farmer/softdelete', [FarmerController::class, 'softdelete']);
Route::post('dashboard/farmer/restore', [FarmerController::class, 'restore']);
Route::post('dashboard/farmer/delete', [FarmerController::class, 'delete']);

// fertilizer
Route::get('dashboard/fertilizer', [FertilizerController::class, 'index']);
Route::get('dashboard/fertilizer/add', [FertilizerController::class, 'add']);
Route::get('dashboard/fertilizer/edit', [FertilizerController::class, 'edit']);
Route::get('dashboard/fertilizer/view', [FertilizerController::class, 'view']);
Route::match(['get', 'post'], 'dashboard/fertilizer/submit', [FertilizerController::class, 'insert']);
Route::post('dashboard/fertilizer/update', [FertilizerController::class, 'update']);
Route::post('dashboard/fertilizer/softdelete', [FertilizerController::class, 'softdelete']);
Route::post('dashboard/fertilizer/restore', [FertilizerController::class, 'restore']);
Route::post('dashboard/fertilizer/delete', [FertilizerController::class, 'delete']);

// machinery
Route::get('dashboard/machinery', [MachineryController::class, 'index']);
Route::get('dashboard/machinery/add', [MachineryController::class, 'add']);
Route::get('dashboard/machinery/edit', [MachineryController::class, 'edit']);
Route::get('dashboard/machinery/view', [MachineryController::class, 'view']);
Route::match(['get', 'post'], 'dashboard/machinery/submit', [MachineryController::class, 'insert']);
Route::post('dashboard/machinery/update', [MachineryController::class, 'update']);
Route::post('dashboard/machinery/softdelete', [MachineryController::class, 'softdelete']);
Route::post('dashboard/machinery/restore', [MachineryController::class, 'restore']);
Route::post('dashboard/machinery/delete', [MachineryController::class, 'delete']);

// seed
Route::get('dashboard/seed', [SeedController::class, 'index']);
Route::get('dashboard/seed/add', [SeedController::class, 'add']);
Route::get('dashboard/seed/edit', [SeedController::class, 'edit']);
Route::get('dashboard/seed/view', [SeedController::class, 'view']);
Route::match(['get', 'post'], 'dashboard/seed/submit', [SeedController::class, 'insert']);
Route::post('dashboard/seed/update', [SeedController::class, 'update']);
Route::post('dashboard/seed/softdelete', [SeedController::class, 'softdelete']);
Route::post('dashboard/seed/restore', [SeedController::class, 'restore']);
Route::post('dashboard/seed/delete', [SeedController::class, 'delete']);

//  order
Route::get('dashboard/order', [OrderController::class, 'index']);
// vendor
Route::get('dashboard/vendor', [VendorController::class, 'index']);
// payment
Route::get('dashboard/payment', [PaymentController::class, 'index']);

// website part

// Farmer- web site
Route::get('dashboards', [WebsiteController::class, 'index']);

Route::get('dashboards/farmer/order', [WMachineryController::class, 'order']);
Route::get('dashboards/farmer/details', [WMachineryController::class, 'details']);
Route::get('dashboards/farmer/confirm', [WMachineryController::class, 'confirm']);
Route::get('dashboards/farmer/payment', [WMachineryController::class, 'payment']);
Route::get('dashboards/farmer/message', [WMachineryController::class, 'message']);

// Machinery-web site
Route::get('dashboards/machinery', [WMachineryController::class, 'index']);

Route::get('dashboards/machinery/add', [MachineryController::class, 'add']);
Route::get('dashboards/machinery/edit', [MachineryController::class, 'edit']);
Route::get('dashboards/machinery/view', [MachineryController::class, 'view']);
Route::match(['get', 'post'], 'dashboards/machinery/submit', [MachineryController::class, 'insert']);
Route::post('dashboards/machinery/update', [MachineryController::class, 'update']);
Route::post('dashboards/machinery/softdelete', [MachineryController::class, 'softdelete']);
Route::post('dashboards/machinery/restore', [MachineryController::class, 'restore']);
Route::post('dashboards/machinery/delete', [MachineryController::class, 'delete']);

Route::get('dashboards/machinery/order', [WMachineryController::class, 'order']);
Route::get('dashboards/machinery/details', [WMachineryController::class, 'details']);
Route::get('dashboards/machinery/confirm', [WMachineryController::class, 'confirm']);
Route::get('dashboards/machinery/payment', [WMachineryController::class, 'payment']);
Route::get('dashboards/machinery/message', [WMachineryController::class, 'message']);

// Fertilizer- Web site

Route::get('dashboards/fertilizer', [WFertilizerController::class, 'index']);

Route::get('dashboards/fertilizer/order', [WMachineryController::class, 'order']);
Route::get('dashboards/fertilizer/details', [WMachineryController::class, 'details']);
Route::get('dashboards/fertilizer/confirm', [WMachineryController::class, 'confirm']);
Route::get('dashboards/fertilizer/payment', [WMachineryController::class, 'payment']);
Route::get('dashboards/fertilizer/message', [WMachineryController::class, 'message']);

// Seed- web site
Route::get('dashboards/seed', [WSeedController::class, 'index']);

Route::get('dashboards/seed/order', [WMachineryController::class, 'order']);
Route::get('dashboards/seed/details', [WMachineryController::class, 'details']);
Route::get('dashboards/seed/confirm', [WMachineryController::class, 'confirm']);
Route::get('dashboards/seed/payment', [WMachineryController::class, 'payment']);
Route::get('dashboards/seed/message', [WMachineryController::class, 'message']);

// About-Web site
Route::get('dashboards/about', [WAboutController::class, 'index']);

// Bank -Web site
Route::get('dashboards/bank', [WBankController::class, 'index']);
Route::get('dashboards/bank/agrani', [WBankController::class, 'agrani']);
Route::get('dashboards/bank/asia', [WBankController::class, 'asia']);
Route::get('dashboards/bank/brac', [WBankController::class, 'brac']);
Route::get('dashboards/bank/grameen', [WBankController::class, 'grameen']);
Route::get('dashboards/bank/janata', [WBankController::class, 'janata']);
Route::get('dashboards/bank/prime', [WBankController::class, 'prime']);
Route::get('dashboards/bank/rupali', [WBankController::class, 'rupali']);
Route::get('dashboards/bank/sonali', [WBankController::class, 'sonali']);
Route::get('dashboards/bank/trust', [WBankController::class, 'trust']);

// Information-Web site
Route::get('dashboards/information', [WInformationController::class, 'index']);

// payment
// routes/web.php

Route::get('/checkout', [StripeController::class, 'index'])->name('stripe.index');
Route::post('/charge', [StripeController::class, 'createCharge'])->name('stripe.create-charge');

require __DIR__.'/settings.php';

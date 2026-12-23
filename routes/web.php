<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AgentPointController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FoodController as AdminFoodController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SpecialOfferController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AgentDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SupplierDashboardController;
use Illuminate\Support\Facades\Route;

// Public Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/apply/{type}', [HomeController::class, 'showApplicationPage'])->name('apply.page');
Route::post('/apply/welfare', [HomeController::class, 'submitPublicWelfare'])->name('public.welfare.store');
Route::post('/apply/overseas', [HomeController::class, 'submitPublicOverseas'])->name('public.overseas.store');

// Auth Routes (General + Dedicated Portal Login URLs)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login.admin');
    Route::get('/supplier/login', [AuthController::class, 'showLogin'])->name('login.supplier');
    Route::get('/agent/login', [AuthController::class, 'showLogin'])->name('login.agent');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showCustomerRegister'])->name('register.customer');
    Route::post('/register', [AuthController::class, 'registerCustomer'])->name('register.customer.submit');

    Route::get('/supplier/register', [AuthController::class, 'showSupplierRegister'])->name('register.supplier');
    Route::post('/supplier/register', [AuthController::class, 'registerSupplier'])->name('register.supplier.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/dashboard', [AuthController::class, 'redirectDashboard'])->middleware('auth')->name('dashboard.redirect');

// Customer Panel
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::post('/profile-picture', [CustomerDashboardController::class, 'updateProfilePicture'])->name('profile-picture.update');
    Route::post('/orders', [CustomerDashboardController::class, 'storeOrder'])->name('orders.store');
    Route::post('/welfare-applications', [CustomerDashboardController::class, 'storeWelfareApplication'])->name('welfare.store');
    Route::post('/overseas-applications', [CustomerDashboardController::class, 'storeOverseasApplication'])->name('overseas.store');
});

// Supplier Panel
Route::middleware(['auth', 'role:supplier'])->prefix('supplier')->name('supplier.')->group(function () {
    Route::get('/dashboard', [SupplierDashboardController::class, 'index'])->name('dashboard');
    Route::post('/foods', [SupplierDashboardController::class, 'storeFood'])->name('foods.store');
    Route::put('/foods/{food}', [SupplierDashboardController::class, 'updateFood'])->name('foods.update');
});

// Agent Point Panel
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/orders/{order}/status', [AgentDashboardController::class, 'updateOrderStatus'])->name('orders.status');
    Route::patch('/dispatches/{dispatch}/receive', [AgentDashboardController::class, 'receiveDispatch'])->name('dispatches.receive');
    Route::post('/settlements', [AgentDashboardController::class, 'storeSettlement'])->name('settlements.store');
});

// Admin Panel
Route::middleware(['auth', 'role:super_admin,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Website Settings (Logo, Header, Footer, Social Media)
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Sliders (Image Only)
    Route::get('/sliders', [SliderController::class, 'index'])->name('sliders.index');
    Route::post('/sliders', [SliderController::class, 'store'])->name('sliders.store');
    Route::put('/sliders/{slider}', [SliderController::class, 'update'])->name('sliders.update');
    Route::patch('/sliders/{slider}/toggle', [SliderController::class, 'toggle'])->name('sliders.toggle');
    Route::delete('/sliders/{slider}', [SliderController::class, 'destroy'])->name('sliders.destroy');

    // Special Offers (Dynamic Images)
    Route::get('/offers', [SpecialOfferController::class, 'index'])->name('offers.index');
    Route::post('/offers', [SpecialOfferController::class, 'store'])->name('offers.store');
    Route::put('/offers/{offer}', [SpecialOfferController::class, 'update'])->name('offers.update');
    Route::patch('/offers/{offer}/toggle', [SpecialOfferController::class, 'toggle'])->name('offers.toggle');
    Route::delete('/offers/{offer}', [SpecialOfferController::class, 'destroy'])->name('offers.destroy');

    // Packages (Cards showcase)
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
    Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
    Route::patch('/packages/{package}/toggle', [PackageController::class, 'toggle'])->name('packages.toggle');
    Route::delete('/packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');

    // Auto-generated Cards & Card Type Prices
    Route::get('/cards', [CardController::class, 'index'])->name('cards.index');
    Route::post('/cards/prices', [CardController::class, 'saveCardPrices'])->name('cards.prices.save');
    Route::post('/cards/generate', [CardController::class, 'generate'])->name('cards.generate');
    Route::put('/cards/{card}', [CardController::class, 'update'])->name('cards.update');
    Route::patch('/cards/{card}/toggle', [CardController::class, 'toggle'])->name('cards.toggle');
    Route::delete('/cards/{card}', [CardController::class, 'destroy'])->name('cards.destroy');

    // Customer / User List & Block/Unblock
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-block', [AdminUserController::class, 'toggleBlock'])->name('users.toggle-block');

    // Agent Points
    Route::get('/agents', [AgentPointController::class, 'index'])->name('agents.index');
    Route::post('/agents', [AgentPointController::class, 'store'])->name('agents.store');
    Route::put('/agents/{agentPoint}', [AgentPointController::class, 'update'])->name('agents.update');
    Route::patch('/agents/{agentPoint}/toggle', [AgentPointController::class, 'toggle'])->name('agents.toggle');
    Route::delete('/agents/{agentPoint}', [AgentPointController::class, 'destroy'])->name('agents.destroy');

    // Suppliers (Admin Create / Edit / Toggle / Delete)
    Route::get('/suppliers', [AdminSupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [AdminSupplierController::class, 'store'])->name('suppliers.store');
    Route::put('/suppliers/{user}', [AdminSupplierController::class, 'update'])->name('suppliers.update');
    Route::patch('/suppliers/{user}/toggle', [AdminSupplierController::class, 'toggle'])->name('suppliers.toggle');
    Route::delete('/suppliers/{user}', [AdminSupplierController::class, 'destroy'])->name('suppliers.destroy');

    // Foods & Supplier Approval + Dispatch to Agent
    Route::get('/foods', [AdminFoodController::class, 'index'])->name('foods.index');
    Route::post('/foods', [AdminFoodController::class, 'store'])->name('foods.store');
    Route::patch('/foods/{food}/approve', [AdminFoodController::class, 'approve'])->name('foods.approve');
    Route::patch('/foods/{food}/reject', [AdminFoodController::class, 'reject'])->name('foods.reject');
    Route::post('/foods/{food}/dispatch', [AdminFoodController::class, 'dispatchToAgent'])->name('foods.dispatch');
    Route::delete('/foods/{food}', [AdminFoodController::class, 'destroy'])->name('foods.destroy');

    // Customer Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // Product Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Supplier & Agent Accounts / Finance
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
    Route::post('/accounts/supplier-payments', [AccountController::class, 'storeSupplierPayment'])->name('accounts.supplier-payments.store');
    Route::patch('/accounts/settlements/{settlement}/approve', [AccountController::class, 'approveSettlement'])->name('accounts.settlements.approve');

    // Advance Payment % & Payment Methods (bKash, Nagad, Rocket, Bank)
    Route::get('/payment-settings', [PaymentSettingController::class, 'index'])->name('payment-settings.index');
    Route::post('/payment-settings/advance', [PaymentSettingController::class, 'updateAdvance'])->name('payment-settings.advance');
    Route::post('/payment-settings/methods', [PaymentSettingController::class, 'storeMethod'])->name('payment-settings.methods.store');
    Route::put('/payment-settings/methods/{method}', [PaymentSettingController::class, 'updateMethod'])->name('payment-settings.methods.update');
    Route::patch('/payment-settings/methods/{method}/toggle', [PaymentSettingController::class, 'toggleMethod'])->name('payment-settings.methods.toggle');
    Route::delete('/payment-settings/methods/{method}', [PaymentSettingController::class, 'destroyMethod'])->name('payment-settings.methods.destroy');

    // Welfare & Overseas/Scholarship Applications
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::patch('/applications/welfare/{application}', [ApplicationController::class, 'updateWelfareStatus'])->name('applications.welfare.update');
    Route::patch('/applications/overseas/{application}', [ApplicationController::class, 'updateOverseasStatus'])->name('applications.overseas.update');
});

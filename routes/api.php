<?php

use App\Http\Controllers\Api\V1\Admin\AdminErpController;
use App\Http\Controllers\Api\V1\Agent\AgentErpController;
use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\Customer\CustomerErpController;
use App\Http\Controllers\Api\V1\Supplier\SupplierErpController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthApiController::class, 'login']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/me', [AuthApiController::class, 'me']);
            Route::post('/logout', [AuthApiController::class, 'logout']);
        });
    });

    // Public Catalog & Area Locator
    Route::get('/products', [CustomerErpController::class, 'products']);
    Route::get('/areas-and-agent-points', [CustomerErpController::class, 'areasAndAgentPoints']);

    // Admin ERP APIs
    Route::middleware(['auth:sanctum', 'role:super_admin,admin,finance_officer,case_officer'])
        ->prefix('admin')
        ->group(function () {
            Route::post('/areas', [AdminErpController::class, 'createArea']);
            Route::post('/agents', [AdminErpController::class, 'createAgentAndPoint']);
            Route::patch('/suppliers/{supplier}/approve', [AdminErpController::class, 'approveSupplier']);
            Route::patch('/products/{product}/approve', [AdminErpController::class, 'approveProduct']);
            Route::patch('/supply-requests/{supplyRequest}/approve', [AdminErpController::class, 'approveSupplyRequest']);
            Route::patch('/shipments/{shipment}/approve', [AdminErpController::class, 'approveShipment']);
            Route::patch('/stock-receipts/{receipt}/verify', [AdminErpController::class, 'verifyStockReceipt']);
            Route::post('/payment-settings', [AdminErpController::class, 'updatePaymentSettings']);
            Route::patch('/payments/{payment}/verify', [AdminErpController::class, 'verifyPayment']);
            Route::patch('/deliveries/{delivery}/approve', [AdminErpController::class, 'approveDelivery']);
            Route::post('/overseas-cases/{case}/sponsorship-emi', [AdminErpController::class, 'approveSponsorshipAndCreateEmi']);
            Route::post('/emi-installments/{installment}/pay', [AdminErpController::class, 'verifyEmiPayment']);
            Route::post('/welfare-applications/{application}/disburse', [AdminErpController::class, 'disburseWelfare']);
            Route::get('/finance/summary', [AdminErpController::class, 'financeSummary']);
            Route::get('/audit-logs', [AdminErpController::class, 'auditLogs']);
        });

    // Supplier ERP APIs
    Route::middleware(['auth:sanctum', 'role:supplier'])
        ->prefix('supplier')
        ->group(function () {
            Route::post('/products', [SupplierErpController::class, 'submitProduct']);
            Route::post('/supply-requests', [SupplierErpController::class, 'storeSupplyRequest']);
            Route::post('/supply-requests/{supplyRequest}/shipments', [SupplierErpController::class, 'dispatchShipment']);
        });

    // Agent Point ERP APIs
    Route::middleware(['auth:sanctum', 'role:agent'])
        ->prefix('agent')
        ->group(function () {
            Route::get('/stocks', [AgentErpController::class, 'stocks']);
            Route::post('/shipments/{shipment}/receipts', [AgentErpController::class, 'submitReceipt']);
            Route::get('/orders/search', [AgentErpController::class, 'searchOrders']);
            Route::post('/orders/{order}/deliveries', [AgentErpController::class, 'submitDelivery']);
        });

    // Customer / Member ERP APIs
    Route::middleware(['auth:sanctum', 'role:customer'])
        ->prefix('customer')
        ->group(function () {
            Route::post('/orders', [CustomerErpController::class, 'storeOrder']);
            Route::post('/orders/{order}/payments', [CustomerErpController::class, 'submitPayment']);
            Route::post('/overseas-applications', [CustomerErpController::class, 'applyOverseas']);
            Route::post('/welfare-applications', [CustomerErpController::class, 'applyWelfare']);
            Route::get('/emi', [CustomerErpController::class, 'emiDashboard']);
        });
});


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;
use App\Http\Controllers\Cashier\DashboardController as CashierDashboardController;
use App\Http\Controllers\Cashier\PaymentController as CashierPaymentController;
use App\Http\Controllers\Cashier\ReportController as CashierReportController;
use App\Http\Controllers\Kitchen\DashboardController as KitchenDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

// HALAMAN PILIHAN LOGIN
Route::get('/', function () {
    return view('auth.choose-login');
});

// REDIRECT LOGIN UMUM
Route::get('/login', function () {
    return redirect()->route('login.admin');
})->name('login');

// LOGIN ADMIN
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
    ->name('login.admin');

Route::post('/admin/login', [AuthController::class, 'loginAdmin'])
    ->name('admin.login.process');

// LOGIN KASIR
Route::get('/kasir/login', [AuthController::class, 'showKasirLogin'])
    ->name('login.kasir');

Route::post('/kasir/login', [AuthController::class, 'loginKasir'])
    ->name('kasir.login.process');

// LOGIN DAPUR
Route::get('/dapur/login', [AuthController::class, 'showDapurLogin'])
    ->name('login.dapur');

Route::post('/dapur/login', [AuthController::class, 'loginDapur'])
    ->name('dapur.login.process');

// ROUTE ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('menus', MenuController::class);

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::resource('users', UserController::class)
            ->except(['show']);

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        Route::get('/reports', [AdminReportController::class, 'index'])
            ->name('reports.index');
    });

// ROUTE DAPUR
Route::middleware(['auth', 'role:dapur'])
    ->prefix('dapur')
    ->name('kitchen.')
    ->group(function () {

        Route::get('/dashboard', [KitchenDashboardController::class, 'index'])
            ->name('dashboard');

        Route::patch('/orders/{order}/status', [KitchenDashboardController::class, 'updateStatus'])
            ->name('orders.update-status');
    });

// ROUTE KASIR
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        // Dashboard Kasir
        Route::get('/dashboard', [CashierDashboardController::class, 'index'])
            ->name('dashboard');

        // Daftar Pesanan
        Route::get('/orders', [CashierOrderController::class, 'index'])
            ->name('orders.index');

        // Membuat Pesanan
        Route::get('/orders/create', [CashierOrderController::class, 'create'])
            ->name('orders.create');

        // Detail Pesanan
        Route::get('/orders/{order}', [CashierOrderController::class, 'show'])
            ->name('orders.show');

        // Menyimpan Pesanan
        Route::post('/orders', [CashierOrderController::class, 'store'])
            ->name('orders.store');

        // Konfirmasi pesanan telah disajikan
        Route::patch('/orders/{order}/served', [CashierOrderController::class, 'markAsServed'])
            ->name('orders.mark-served');

        // Modul Pembayaran
        Route::get('/payments', [CashierPaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/history', [CashierPaymentController::class, 'history'])
            ->name('payments.history');

        Route::get('/payments/{order}/create', [CashierPaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('/payments/{order}', [CashierPaymentController::class, 'store'])
            ->name('payments.store');

        Route::get('/payments/history/{payment}', [CashierPaymentController::class, 'showHistory'])
            ->name('payments.history.show');

        // Laporan Penjualan
        Route::get('/reports', [CashierReportController::class, 'index'])
            ->name('reports.index');

        // Notifikasi Pesanan Siap Disajikan
        Route::get('/notifications/ready', [CashierOrderController::class, 'readyNotifications'])
            ->name('notifications.ready');
    });

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

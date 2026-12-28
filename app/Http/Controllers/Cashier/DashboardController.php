<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        // Total seluruh pesanan hari ini
        $totalOrdersToday = Order::whereDate(
            'created_at',
            $today
        )->count();

        // Pesanan baru
        $newOrdersToday = Order::whereDate(
            'created_at',
            $today
        )->where('status', 'dipesan')->count();

        // Pesanan sedang diproses
        $processingOrdersToday = Order::whereDate(
            'created_at',
            $today
        )->where('status', 'diproses')->count();

        // Pesanan siap disajikan
        $readyOrdersToday = Order::whereDate(
            'created_at',
            $today
        )->where('status', 'siap_disajikan')->count();

        // Pesanan selesai
        $completedOrdersToday = Order::whereDate(
            'created_at',
            $today
        )->where('status', 'selesai')->count();

        // Total pendapatan dari pembayaran yang berhasil hari ini
        $revenueToday = Payment::whereDate(
            'paid_at',
            $today
        )->where('status', 'paid')
            ->sum('amount');

        // Lima pesanan terbaru
        $latestOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('kasir.dashboard', compact(
            'totalOrdersToday',
            'newOrdersToday',
            'processingOrdersToday',
            'readyOrdersToday',
            'completedOrdersToday',
            'revenueToday',
            'latestOrders'
        ));
    }
}

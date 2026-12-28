<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Tanggal default: hari ini
        $startDate = $request->input(
            'start_date',
            now()->toDateString()
        );

        $endDate = $request->input(
            'end_date',
            now()->toDateString()
        );

        // Validasi tanggal laporan
       $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'payment_method' => 'nullable|in:cash,transfer,qris',
        ]);

        $startDate = $validated['start_date'] ?? $startDate;
        $endDate = $validated['end_date'] ?? $endDate;
        $paymentMethod = $validated['payment_method'] ?? null;

        // Query pembayaran yang sudah lunas
        $query = Payment::with(['order.user'])
            ->where('status', 'paid')
            ->whereDate('paid_at', '>=', $startDate)
            ->whereDate('paid_at', '<=', $endDate)
            ->when($paymentMethod, function ($query) use ($paymentMethod) {
                $query->where('payment_method', $paymentMethod);
        });

        // Total transaksi
        $totalTransactions = (clone $query)->count();

        // Total pendapatan
        $totalRevenue = (clone $query)->sum('amount');

        // Rekap penjualan harian
        $dailyReports = (clone $query)
            ->selectRaw('DATE(paid_at) as report_date')
            ->selectRaw('COUNT(*) as total_transactions')
            ->selectRaw('SUM(amount) as total_revenue')
            ->groupByRaw('DATE(paid_at)')
            ->orderBy('report_date', 'desc')
            ->get();

        // Rekap penjualan bulanan
        $monthlyReports = (clone $query)
            ->selectRaw('YEAR(paid_at) as report_year')
            ->selectRaw('MONTH(paid_at) as report_month')
            ->selectRaw('COUNT(*) as total_transactions')
            ->selectRaw('SUM(amount) as total_revenue')
            ->groupByRaw('YEAR(paid_at), MONTH(paid_at)')
            ->orderBy('report_year', 'desc')
            ->orderBy('report_month', 'desc')
            ->get();

            // Rekap menu paling laris
            $bestSellingMenus = OrderItem::query()
            ->join('payments', 'order_items.order_id', '=', 'payments.order_id')
            ->where('payments.status', 'paid')
            ->whereDate('payments.paid_at', '>=', $startDate)
            ->whereDate('payments.paid_at', '<=', $endDate)
            ->when($paymentMethod, function ($query) use ($paymentMethod) {
                    $query->where('payments.payment_method', $paymentMethod);
            })
            ->select('order_items.menu_name')
            ->selectRaw('SUM(order_items.quantity) as total_sold')
            ->selectRaw('SUM(order_items.subtotal) as total_revenue')
            ->groupBy('order_items.menu_name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();
            
        

        // Rekap metode pembayaran
        $paymentMethods = (clone $query)
            ->selectRaw('payment_method, COUNT(*) as total_transactions, SUM(amount) as total_amount')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        // Daftar transaksi
        $payments = (clone $query)
            ->latest('paid_at')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.reports.index', compact(
            'startDate',
            'endDate',
            'totalTransactions',
            'totalRevenue',
            'paymentMethods',
            'payments',
            'dailyReports',
            'monthlyReports',
            'bestSellingMenus'
        ));
    }
}

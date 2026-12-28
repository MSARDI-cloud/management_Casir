<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $newOrders = Order::with('items')
            ->where('status', 'dipesan')
            ->latest()
            ->get();

        $processingOrders = Order::with('items')
            ->where('status', 'diproses')
            ->latest()
            ->get();

        $readyOrders = Order::with('items')
            ->where('status', 'siap_disajikan')
            ->latest()
            ->get();

        return view('kitchen.dashboard', compact(
            'newOrders',
            'processingOrders',
            'readyOrders'
        ));
    }

    // Mengubah status pesanan oleh petugas dapur
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:diproses,siap_disajikan',
        ]);

        // Memastikan perubahan status sesuai urutan
        if (
            $order->status === 'dipesan' &&
            $validated['status'] === 'diproses'
        ) {
            $order->update([
                'status' => 'diproses',
            ]);
        } elseif (
            $order->status === 'diproses' &&
            $validated['status'] === 'siap_disajikan'
        ) {
            $order->update([
                'status' => 'siap_disajikan',
            ]);
        } else {
            return back()->with(
                'error',
                'Perubahan status pesanan tidak diizinkan.'
            );
        }

        return redirect()->route('kitchen.dashboard')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}

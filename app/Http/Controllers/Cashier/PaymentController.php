<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Menampilkan daftar pesanan yang belum dibayar.
     */
    public function index()
    {
        $orders = Order::with(['user', 'payment'])
            ->where(function ($query) {
                $query->whereDoesntHave('payment')
                    ->orWhereHas('payment', function ($paymentQuery) {
                        $paymentQuery->where('status', '!=', 'paid');
                    });
            })
            ->latest()
            ->paginate(10);

        return view('kasir.payments.index', compact('orders'));
    }


/**
 * Menampilkan riwayat pembayaran yang sudah lunas.
 */
public function history()
{
    $payments = Payment::with(['order.user'])
        ->where('status', 'paid')
        ->latest('paid_at')
        ->paginate(10);

    return view('kasir.payments.history', compact('payments'));
}


/**
 * Menampilkan detail riwayat pembayaran.
 */
public function showHistory(Payment $payment)
{
    $payment->load([
        'order.user',
        'order.items',
    ]);

    if ($payment->status !== 'paid') {
        abort(404);
    }

    return view('kasir.payments.show', compact('payment'));
}

    /**
     * Menampilkan halaman pembayaran.
     */
    public function create(Order $order)
    {
        $order->load(['items', 'user', 'payment']);

        if ($order->payment && $order->payment->status === 'paid') {
            return redirect()
                ->route('kasir.orders.show', $order->id)
                ->with('error', 'Pesanan ini sudah dibayar.');
        }

        return view('kasir.payments.create', compact('order'));
    }

    /**
     * Memproses dan menyimpan pembayaran.
     */
    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,transfer,qris',
            'cash_received' => 'nullable|required_if:payment_method,cash|numeric|min:0',
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'cash_received.required_if' => 'Nominal uang pelanggan wajib diisi.',
            'cash_received.numeric' => 'Nominal uang harus berupa angka.',
            'cash_received.min' => 'Nominal uang tidak boleh negatif.',
        ]);

        DB::transaction(function () use ($validated, $order) {

            // Mengunci pesanan agar tidak diproses bersamaan.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = Payment::where('order_id', $lockedOrder->id)
                ->lockForUpdate()
                ->first();

            // Mencegah pembayaran ganda.
            if ($payment && $payment->status === 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini sudah dibayar sebelumnya.',
                ]);
            }

            // Total tagihan diambil langsung dari database.
            $amount = round((float) $lockedOrder->total, 2);

            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'payment' => 'Total pesanan tidak valid.',
                ]);
            }

            $cashReceived = null;
            $changeAmount = 0;

            if ($validated['payment_method'] === 'cash') {

                $cashReceived = round(
                    (float) $validated['cash_received'],
                    2
                );

                if ($cashReceived < $amount) {
                    throw ValidationException::withMessages([
                        'cash_received' => 'Uang pelanggan masih kurang dari total tagihan.',
                    ]);
                }

                $changeAmount = round(
                    $cashReceived - $amount,
                    2
                );
            }

            $paymentData = [
                'amount' => $amount,
                'cash_received' => $cashReceived,
                'change_amount' => $changeAmount,
                'payment_method' => $validated['payment_method'],
                'status' => 'paid',
                'paid_at' => now(),
            ];

            // Memperbarui pembayaran pending atau membuat pembayaran baru.
            if ($payment) {
                $payment->update($paymentData);
            } else {
                $lockedOrder->payment()->create($paymentData);
            }
        });

        return redirect()
            ->route('kasir.orders.show', $order->id)
            ->with('success', 'Pembayaran berhasil diproses!');
    }
}
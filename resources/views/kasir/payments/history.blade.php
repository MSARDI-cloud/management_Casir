
@extends('layouts.kasir')

@section('title', 'Riwayat Pembayaran')
@section('page-heading', 'Riwayat Pembayaran')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Riwayat Pembayaran
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Daftar seluruh transaksi pembayaran yang sudah lunas.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h2 class="font-semibold text-gray-800">
                Transaksi Berhasil
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Total {{ $payments->total() }} transaksi pembayaran.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Pesanan</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Kasir</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Uang Diterima</th>
                        <th class="px-5 py-4">Kembalian</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($payments as $index => $payment)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 text-gray-500">
                                {{ $payments->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $payment->order->order_number ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $payment->order->customer_name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $payment->order->user->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold whitespace-nowrap">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ strtoupper($payment->payment_method) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($payment->payment_method === 'cash')
                                    Rp {{ number_format($payment->cash_received, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format($payment->change_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span style="background-color:#dcfce7; color:#15803d; padding:5px 10px; border-radius:20px; font-size:12px; font-weight:700;">
                                    LUNAS
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('kasir.payments.history.show', $payment->id) }}"
                                   style="display:inline-block; background-color:#2563eb; color:white; padding:8px 15px; border-radius:7px; font-size:12px; font-weight:700; text-decoration:none; white-space:nowrap;">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="px-5 py-12 text-center text-gray-500">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="border-t border-gray-100 p-5">
            {{ $payments->links() }}
        </div>

    </div>

</div>

@endsection

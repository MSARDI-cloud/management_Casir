
@extends('layouts.kasir')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#285333]">
                Detail Pesanan
            </h1>
            <p class="mt-1 text-sm text-[#66816A]">
                Informasi lengkap transaksi pelanggan.
            </p>
        </div>

        <a href="{{ route('kasir.orders.index') }}"
           class="rounded-xl border border-[#DCE9D9] bg-white px-5 py-3 text-center text-sm font-semibold text-[#568B5A] hover:bg-[#F7FBF6] transition">
            ← Kembali
        </a>
    </div>

    {{-- INFORMASI PESANAN --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- INFORMASI PESANAN --}}
        <div class="rounded-2xl bg-white border border-[#DCE9D9] p-6 shadow-sm">

            <h2 class="mb-5 font-bold text-[#285333]">
                Informasi Pesanan
            </h2>

            <div class="space-y-4 text-sm">

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Nomor Pesanan</span>
                    <span class="font-semibold text-[#285333]">
                        {{ $order->order_number }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Nama Pelanggan</span>
                    <span class="font-semibold text-[#285333]">
                        {{ $order->customer_name }}
                    </span>
                </div>

                {{-- JENIS PESANAN --}}
                <div class="flex justify-between items-center gap-4">
                    <span class="text-[#66816A]">Jenis Pesanan</span>

                    @if ($order->order_type === 'take_away')
                        <span class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-bold text-[#285333]">
                            Take Away
                        </span>
                    @else
                        <span class="rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-bold text-[#568B5A]">
                            Dine In
                        </span>
                    @endif
                </div>

                {{-- NOMOR MEJA / KETERANGAN TAKE AWAY --}}
                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">
                        {{ $order->order_type === 'take_away' ? 'Keterangan' : 'Nomor Meja' }}
                    </span>

                    <span class="font-semibold text-[#285333]">
                        {{ $order->order_type === 'take_away' ? 'Pesanan Dibawa Pulang' : ($order->table_number ?? '-') }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Kasir</span>
                    <span class="font-semibold text-[#285333]">
                        {{ $order->user->name ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Tanggal Pesanan</span>
                    <span class="font-semibold text-[#285333]">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </span>
                </div>

                <div class="flex justify-between items-center gap-4">
                    <span class="text-[#66816A]">Status Pesanan</span>

                    <span class="inline-flex items-center rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-bold text-[#285333]">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>

                <div class="border-t border-[#DCE9D9] pt-4">
                    <p class="mb-1 text-[#66816A]">Catatan Pesanan</p>
                    <p class="font-medium text-[#285333]">
                        {{ $order->notes ?: '-' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- INFORMASI PEMBAYARAN --}}
        <div class="rounded-2xl bg-white border border-[#DCE9D9] p-6 shadow-sm">

            <h2 class="mb-5 font-bold text-[#285333]">
                Informasi Pembayaran
            </h2>

            <div class="space-y-4 text-sm">

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Status Pembayaran</span>

                    <span class="font-semibold {{ $order->payment && $order->payment->status === 'paid' ? 'text-[#568B5A]' : 'text-red-500' }}">
                        {{ $order->payment ? ucfirst($order->payment->status) : 'Belum Dibayar' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Metode Pembayaran</span>
                    <span class="font-semibold text-[#285333]">
                        {{ $order->payment->payment_method ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Jumlah Dibayar</span>
                    <span class="font-semibold text-[#285333]">
                        Rp {{ number_format($order->payment->amount ?? 0, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Waktu Pembayaran</span>
                    <span class="font-semibold text-[#285333]">
                        {{ $order->payment?->paid_at?->format('d/m/Y H:i') ?? '-' }}
                    </span>
                </div>

            </div>
        </div>

    </div>

    {{-- KONFIRMASI PESANAN TELAH DISAJIKAN --}}
    @if ($order->status === 'siap_disajikan')

        <div class="rounded-2xl border border-[#C5E3C3] bg-white p-6 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h2 class="font-bold text-[#285333]">
                        Pesanan Siap Disajikan
                    </h2>

                    <p class="mt-1 text-sm text-[#66816A]">
                        Pastikan makanan sudah diantarkan kepada pelanggan sebelum melakukan konfirmasi.
                    </p>
                </div>

                <form
                    action="{{ route('kasir.orders.mark-served', $order->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah pesanan ini benar-benar sudah disajikan kepada pelanggan?')">

                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#568B5A] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#427748] sm:w-auto">

                        <span>✓</span>
                        Telah Disajikan

                    </button>

                </form>

            </div>

        </div>

    @elseif ($order->status === 'selesai')

        <div class="rounded-2xl border border-[#C5E3C3] bg-[#F7FBF6] p-5">

            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#C5E3C3] text-lg text-[#285333]">
                    ✓
                </span>

                <div>
                    <h2 class="font-bold text-[#285333]">
                        Pesanan Telah Disajikan
                    </h2>

                    <p class="mt-1 text-sm text-[#66816A]">
                        Pesanan ini sudah dikonfirmasi selesai disajikan kepada pelanggan.
                    </p>
                </div>
            </div>

        </div>

    @endif

    {{-- DAFTAR MENU --}}
    <div class="overflow-hidden rounded-2xl bg-white border border-[#DCE9D9] shadow-sm">

        <div class="border-b border-[#DCE9D9] p-6">
            <h2 class="font-bold text-[#285333]">
                Daftar Menu Pesanan
            </h2>

            <p class="mt-1 text-sm text-[#66816A]">
                Rincian seluruh menu yang dipesan pelanggan.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-xs uppercase text-[#66816A]">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Menu</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Jumlah</th>
                        <th class="px-6 py-4">Subtotal</th>
                        <th class="px-6 py-4">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($order->items as $index => $item)

                        <tr class="hover:bg-[#F7FBF6] transition">

                            <td class="px-6 py-4 text-[#66816A]">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-[#285333]">
                                {{ $item->menu_name }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $item->quantity }}
                            </td>

                            <td class="px-6 py-4 font-semibold whitespace-nowrap text-[#285333]">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-[#66816A]">
                                {{ $item->notes ?: '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-[#66816A]">
                                Belum ada item pesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- TOTAL --}}
        <div class="flex justify-end border-t border-[#DCE9D9] bg-[#F7FBF6] p-6">

            <div class="w-full sm:w-72">

                <div class="flex justify-between items-center text-lg font-bold text-[#285333]">
                    <span>Total Pesanan</span>

                    <span class="text-[#568B5A]">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection

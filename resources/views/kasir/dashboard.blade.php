
@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')
@section('page-heading', 'Dashboard Kasir')

@section('content')

<div class="space-y-6">

    {{-- Sambutan --}}
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-[#285333]">
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>

        <p class="mt-1 text-sm text-[#66816A]">
            Berikut ringkasan aktivitas penjualan Bakso Kisaran hari ini.
        </p>
    </div>

    {{-- Statistik Pesanan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Total Pesanan --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-semibold text-[#66816A]">Total Pesanan Hari Ini</p>
            <div class="mt-3 flex items-center justify-between">
                <h2 class="text-3xl font-bold text-[#285333]">
                    {{ $totalOrdersToday }}
                </h2>
                <div class="rounded-xl bg-[#EAF4E8] p-3 text-[#568B5A]">
                    <span class="text-xl">📋</span>
                </div>
            </div>
        </div>

        {{-- Pesanan Baru --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-semibold text-[#66816A]">Pesanan Baru</p>
            <div class="mt-3 flex items-center justify-between">
                <h2 class="text-3xl font-bold text-[#568B5A]">
                    {{ $newOrdersToday }}
                </h2>
                <div class="rounded-xl bg-[#EAF4E8] p-3 text-[#568B5A]">
                    <span class="text-xl">🛒</span>
                </div>
            </div>
        </div>

        {{-- Sedang Diproses --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-semibold text-[#66816A]">Sedang Diproses</p>
            <div class="mt-3 flex items-center justify-between">
                <h2 class="text-3xl font-bold text-[#285333]">
                    {{ $processingOrdersToday }}
                </h2>
                <div class="rounded-xl bg-[#C5E3C3] p-3 text-[#285333]">
                    <span class="text-xl">👨‍🍳</span>
                </div>
            </div>
        </div>

        {{-- Siap Disajikan --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-semibold text-[#66816A]">Siap Disajikan</p>
            <div class="mt-3 flex items-center justify-between">
                <h2 class="text-3xl font-bold text-[#568B5A]">
                    {{ $readyOrdersToday }}
                </h2>
                <div class="rounded-xl bg-[#EAF4E8] p-3 text-[#568B5A]">
                    <span class="text-xl">🍜</span>
                </div>
            </div>
        </div>

        {{-- Pesanan Selesai --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-semibold text-[#66816A]">Pesanan Selesai</p>
            <div class="mt-3 flex items-center justify-between">
                <h2 class="text-3xl font-bold text-[#285333]">
                    {{ $completedOrdersToday }}
                </h2>
                <div class="rounded-xl bg-[#78AD78] p-3 text-white">
                    <span class="text-xl">✅</span>
                </div>
            </div>
        </div>

        {{-- Pendapatan --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <p class="text-sm font-semibold text-[#66816A]">Pendapatan Hari Ini</p>
            <div class="mt-3">
                <h2 class="text-2xl font-bold text-[#285333]">
                    Rp {{ number_format($revenueToday, 0, ',', '.') }}
                </h2>
                <p class="mt-2 text-xs text-[#78927A]">
                    Dari pembayaran yang berhasil
                </p>
            </div>
        </div>

    </div>

    {{-- Pesanan Terbaru --}}
    <div class="overflow-hidden rounded-2xl border border-[#DCE9D9] bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-[#DCE9D9] p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#285333]">
                    Pesanan Terbaru
                </h2>
                <p class="mt-1 text-sm text-[#78927A]">
                    Lima pesanan terakhir yang masuk ke sistem.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-xs uppercase text-[#66816A]">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Pesanan</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Kasir</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($latestOrders as $index => $order)

                        <tr class="transition hover:bg-[#F7FBF6]">

                            <td class="px-5 py-4 text-[#78927A]">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                {{ $order->order_number }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $order->customer_name }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $order->user->name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#285333]">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">

                                @if ($order->status === 'dipesan')
                                    <span class="rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-semibold text-[#568B5A]">
                                        Dipesan
                                    </span>

                                @elseif ($order->status === 'diproses')
                                    <span class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-semibold text-[#285333]">
                                        Diproses
                                    </span>

                                @elseif ($order->status === 'siap_disajikan')
                                    <span class="rounded-full bg-[#78AD78] px-3 py-1 text-xs font-semibold text-white">
                                        Siap Disajikan
                                    </span>

                                @elseif ($order->status === 'selesai')
                                    <span class="rounded-full bg-[#285333] px-3 py-1 text-xs font-semibold text-white">
                                        Selesai
                                    </span>

                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center">
                                <p class="font-medium text-[#66816A]">
                                    Belum ada pesanan yang tercatat.
                                </p>
                                <p class="mt-1 text-xs text-[#78927A]">
                                    Pesanan yang dibuat akan muncul di sini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Informasi Akun --}}
    <div class="rounded-2xl border border-[#C5E3C3] bg-[#F7FBF6] p-6">

        <h2 class="font-bold text-[#285333]">
            Informasi Sistem
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-[#66816A]">
            Dashboard Kasir digunakan untuk membuat pesanan,
            memantau proses pesanan, dan melakukan pembayaran
            pelanggan Bakso Kisaran.
        </p>

        <div class="mt-4 border-t border-[#DCE9D9] pt-4">
            <p class="text-sm text-[#66816A]">
                Nama Kasir:
                <span class="font-semibold text-[#285333]">{{ auth()->user()->name }}</span>
            </p>

            <p class="mt-1 text-sm text-[#66816A]">
                Role:
                <span class="font-semibold text-[#285333]">{{ ucfirst(auth()->user()->role) }}</span>
            </p>
        </div>

    </div>

</div>

@endsection

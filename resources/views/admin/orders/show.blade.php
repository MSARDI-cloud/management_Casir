
@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold text-[#285333]">
                Detail Pesanan
            </h1>

            <p class="mt-1 text-sm text-[#78927A]">
                Informasi lengkap transaksi pelanggan.
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-[#DCE9D9] bg-white px-4 py-2.5 text-sm font-semibold text-[#66816A] transition hover:bg-[#F7FBF6]">
            ← Kembali
        </a>

    </div>

    {{-- Informasi Pesanan --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-[#DCE9D9]">

        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row">

            <div>
                <p class="text-sm text-[#78927A]">
                    Nomor Pesanan
                </p>

                <h2 class="mt-1 text-xl font-bold text-[#285333]">
                    {{ $order->order_number }}
                </h2>
            </div>

            @php
                $statusClasses = [
                    'dipesan' => 'bg-[#F7FBF6] text-[#66816A]',
                    'diproses' => 'bg-[#C5E3C3] text-[#285333]',
                    'selesai' => 'bg-[#EAF4E8] text-[#568B5A]',
                    'dihidangkan' => 'bg-[#EAF4E8] text-[#285333]',
                    'lunas' => 'bg-[#78AD78] text-white',
                ];

                $statusClass = $statusClasses[$order->status]
                    ?? 'bg-[#F7FBF6] text-[#66816A]';
            @endphp

            <div>
                <span class="inline-flex rounded-full px-4 py-2 text-sm font-semibold {{ $statusClass }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-5 border-t border-[#DCE9D9] pt-5 sm:grid-cols-2 lg:grid-cols-4">

            <div>
                <p class="text-sm text-[#78927A]">
                    Nama Pelanggan
                </p>

                <p class="mt-1 font-semibold text-[#285333]">
                    {{ $order->customer_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#78927A]">
                    Nomor Meja
                </p>

                <p class="mt-1 font-semibold text-[#285333]">
                    {{ $order->table_number ?? 'Takeaway' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#78927A]">
                    Kasir
                </p>

                <p class="mt-1 font-semibold text-[#285333]">
                    {{ $order->user?->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#78927A]">
                    Waktu Pesanan
                </p>

                <p class="mt-1 font-semibold text-[#285333]">
                    {{ $order->created_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>

        </div>

        @if($order->notes)
            <div class="mt-5 border-t border-[#DCE9D9] pt-5">
                <p class="text-sm text-[#78927A]">
                    Catatan Pesanan
                </p>

                <p class="mt-1 text-[#285333]">
                    {{ $order->notes }}
                </p>
            </div>
        @endif

    </div>

    {{-- Detail Menu --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm border border-[#DCE9D9]">

        <div class="border-b border-[#DCE9D9] p-5">
            <h2 class="font-semibold text-[#285333]">
                Daftar Menu Pesanan
            </h2>

            <p class="mt-1 text-sm text-[#78927A]">
                Rincian menu yang dipesan pelanggan.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-[#66816A]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nama Menu</th>
                        <th class="px-5 py-4 font-semibold">Harga</th>
                        <th class="px-5 py-4 font-semibold">Jumlah</th>
                        <th class="px-5 py-4 font-semibold">Subtotal</th>
                        <th class="px-5 py-4 font-semibold">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse($order->items as $item)

                        <tr class="hover:bg-[#F7FBF6] transition">

                            <td class="px-5 py-4 text-[#78927A]">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                {{ $item->menu_name }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $item->quantity }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $item->notes ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-[#78927A]">
                                Belum ada detail menu pada pesanan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Total Pesanan --}}
        <div class="flex justify-end border-t border-[#DCE9D9] bg-[#F7FBF6] p-5">

            <div class="w-full sm:w-72">

                <div class="flex items-center justify-between gap-4">
                    <span class="font-medium text-[#66816A]">
                        Total Pesanan
                    </span>

                    <span class="text-xl font-bold text-[#285333]">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection

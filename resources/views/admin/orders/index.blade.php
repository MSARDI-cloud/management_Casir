
@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page-heading', 'Manajemen Pesanan')

@section('content')

<div class="space-y-6">

    {{-- Judul Halaman --}}
    <div>
        <h1 class="text-2xl font-bold text-[#285333]">
            Manajemen Pesanan
        </h1>

        <p class="mt-1 text-sm text-[#78927A]">
            Pantau seluruh pesanan pelanggan Bakso Kisaran.
        </p>
    </div>

    {{-- Tabel Pesanan --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm border border-[#DCE9D9]">

        <div class="border-b border-[#DCE9D9] p-5">
            <h2 class="font-semibold text-[#285333]">
                Daftar Seluruh Pesanan
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Informasi pesanan pelanggan dari seluruh transaksi.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-[#66816A]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nomor Pesanan</th>
                        <th class="px-5 py-4 font-semibold">Pelanggan</th>
                        <th class="px-5 py-4 font-semibold">Meja</th>
                        <th class="px-5 py-4 font-semibold">Kasir</th>
                        <th class="px-5 py-4 font-semibold">Total</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse($orders as $order)

                        <tr class="transition hover:bg-[#F7FBF6]">

                            <td class="px-5 py-4 text-[#78927A]">
                                {{ $orders->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                {{ $order->order_number }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $order->customer_name }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $order->table_number ?? 'Takeaway' }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $order->user?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">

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

                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>

                            </td>

                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="inline-block rounded-lg bg-[#78AD78] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#568B5A]">
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">

                                <div class="flex flex-col items-center">

                                    <span class="text-4xl">📋</span>

                                    <p class="mt-3 font-semibold text-[#285333]">
                                        Belum Ada Pesanan
                                    </p>

                                    <p class="mt-1 text-sm text-[#78927A]">
                                        Pesanan pelanggan akan muncul di sini.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div class="border-t border-[#DCE9D9] p-5">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

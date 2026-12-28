
@extends('layouts.kasir')

@section('title', 'Pembayaran')
@section('page-heading', 'Pembayaran')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-[#285333]">
            Pembayaran
        </h1>

        <p class="mt-1 text-sm text-[#66816A]">
            Daftar pesanan pelanggan yang belum diselesaikan pembayarannya.
        </p>
    </div>

    {{-- TABEL PESANAN --}}
    <div class="overflow-hidden rounded-2xl border border-[#DCE9D9] bg-white shadow-sm">

        <div class="border-b border-[#DCE9D9] p-5">

            <h2 class="font-bold text-[#285333]">
                Pesanan Menunggu Pembayaran
            </h2>

            <p class="mt-1 text-sm text-[#66816A]">
                Terdapat {{ $orders->total() }} pesanan yang belum lunas.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-xs uppercase text-[#66816A]">

                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Pesanan</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Kasir</th>
                        <th class="px-5 py-4">Total Tagihan</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($orders as $index => $order)

                        <tr class="transition hover:bg-[#F7FBF6]">

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $orders->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                {{ $order->order_number }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $order->customer_name }}
                            </td>

                            <td class="px-5 py-4 text-gray-700">
                                {{ $order->user->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold whitespace-nowrap text-[#285333]">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('kasir.payments.create', $order->id) }}"
                                   class="inline-block whitespace-nowrap rounded-lg bg-[#78AD78] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#568B5A]">
                                    Bayar
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <p class="font-semibold text-[#285333]">
                                    Tidak ada pesanan yang menunggu pembayaran.
                                </p>

                                <p class="mt-1 text-sm text-[#78927A]">
                                    Semua pesanan sudah dibayar atau belum ada pesanan.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-[#DCE9D9] p-5">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection

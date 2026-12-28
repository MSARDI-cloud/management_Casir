
@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('page-heading', 'Laporan Keuangan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#285333]">
            Laporan Keuangan
        </h1>
        <p class="mt-1 text-sm text-[#78927A]">
            Ringkasan seluruh transaksi pembayaran Bakso Kisaran.
        </p>
    </div>

    {{-- Filter Tanggal --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">

        <div class="mb-5">
            <h2 class="font-semibold text-[#285333]">
                Filter Laporan
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Pilih periode dan metode pembayaran untuk menampilkan laporan.
            </p>
        </div>

        <form action="{{ route('admin.reports.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Tanggal Mulai
                </label>
                <input type="date"
                       name="start_date"
                       value="{{ $startDate }}"
                       class="w-full rounded-xl border border-[#DCE9D9] px-3 py-2.5 text-sm text-gray-700 focus:border-[#78AD78] focus:ring-2 focus:ring-[#78AD78] focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Tanggal Akhir
                </label>
                <input type="date"
                       name="end_date"
                       value="{{ $endDate }}"
                       class="w-full rounded-xl border border-[#DCE9D9] px-3 py-2.5 text-sm text-gray-700 focus:border-[#78AD78] focus:ring-2 focus:ring-[#78AD78] focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Metode Pembayaran
                </label>
                <select name="payment_method"
                        class="w-full rounded-xl border border-[#DCE9D9] bg-white px-3 py-2.5 text-sm text-gray-700 focus:border-[#78AD78] focus:ring-2 focus:ring-[#78AD78] focus:outline-none">

                    <option value="">Semua Metode</option>

                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>
                        Cash
                    </option>

                    <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>
                        Transfer
                    </option>

                    <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>
                        QRIS
                    </option>

                </select>
            </div>

            <div class="flex items-end gap-2">

                <button type="submit"
                        class="flex-1 rounded-xl bg-[#78AD78] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#568B5A]">
                    Tampilkan
                </button>

                <a href="{{ route('admin.reports.index') }}"
                   class="rounded-xl border border-[#DCE9D9] bg-[#F7FBF6] px-4 py-2.5 text-sm font-semibold text-[#66816A] transition hover:bg-[#EAF4E8]">
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- Ringkasan Keuangan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">
            <p class="text-sm font-medium text-[#78927A]">
                Total Pendapatan
            </p>
            <h2 class="mt-2 text-2xl font-bold text-[#568B5A]">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">
            <p class="text-sm font-medium text-[#78927A]">
                Total Transaksi Berhasil
            </p>
            <h2 class="mt-2 text-2xl font-bold text-[#285333]">
                {{ number_format($totalTransactions, 0, ',', '.') }}
            </h2>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">
            <p class="text-sm font-medium text-[#78927A]">
                Rata-rata Transaksi
            </p>
            <h2 class="mt-2 text-2xl font-bold text-[#568B5A]">
                Rp {{ number_format($totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    {{-- Metode Pembayaran --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-[#285333]">
                Ringkasan Metode Pembayaran
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Pendapatan berdasarkan metode pembayaran.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            @foreach ([
                'cash' => 'Cash',
                'transfer' => 'Transfer',
                'qris' => 'QRIS'
            ] as $method => $label)

                @php
                    $data = $paymentMethods->get($method);
                @endphp

                <div class="rounded-xl border border-[#DCE9D9] bg-[#F7FBF6] p-4">

                    <p class="text-sm font-medium text-[#78927A]">
                        {{ $label }}
                    </p>

                    <h3 class="mt-2 text-xl font-bold text-[#285333]">
                        Rp {{ number_format($data->total_amount ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-1 text-sm text-[#66816A]">
                        {{ $data->total_transactions ?? 0 }} transaksi
                    </p>

                </div>

            @endforeach

        </div>
    </div>

    {{-- Laporan Harian --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-[#285333]">
                Laporan Pendapatan Harian
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Rincian pendapatan berdasarkan tanggal transaksi.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-[#66816A]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Jumlah Transaksi</th>
                        <th class="px-4 py-3 font-semibold">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($dailyReports as $report)
                        <tr class="hover:bg-[#F7FBF6] transition">

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ \Carbon\Carbon::parse($report->report_date)->format('d-m-Y') }}
                            </td>

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ $report->total_transactions }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#568B5A]">
                                Rp {{ number_format($report->total_revenue, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-[#78927A]">
                                Belum ada data pendapatan harian.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Laporan Bulanan --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-[#285333]">
                Laporan Pendapatan Bulanan
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Ringkasan pendapatan berdasarkan bulan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-[#66816A]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Bulan</th>
                        <th class="px-4 py-3 font-semibold">Jumlah Transaksi</th>
                        <th class="px-4 py-3 font-semibold">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($monthlyReports as $report)
                        <tr class="hover:bg-[#F7FBF6] transition">

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ \Carbon\Carbon::createFromDate($report->report_year, $report->report_month, 1)->translatedFormat('F Y') }}
                            </td>

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ $report->total_transactions }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#568B5A]">
                                Rp {{ number_format($report->total_revenue, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-[#78927A]">
                                Belum ada data pendapatan bulanan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Menu Terlaris --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-[#285333]">
                10 Menu Terlaris
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Daftar menu berdasarkan jumlah penjualan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-[#66816A]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No.</th>
                        <th class="px-4 py-3 font-semibold">Nama Menu</th>
                        <th class="px-4 py-3 font-semibold">Jumlah Terjual</th>
                        <th class="px-4 py-3 font-semibold">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($bestSellingMenus as $menu)
                        <tr class="hover:bg-[#F7FBF6] transition">

                            <td class="px-4 py-3 text-[#78927A]">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#285333]">
                                {{ $menu->menu_name }}
                            </td>

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ $menu->total_sold }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#568B5A]">
                                Rp {{ number_format($menu->total_revenue, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-[#78927A]">
                                Belum ada data menu terjual.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Transaksi --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-[#DCE9D9]">

        <div class="mb-5">
            <h2 class="text-lg font-bold text-[#285333]">
                Detail Transaksi Pembayaran
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Daftar seluruh transaksi yang berhasil dibayar.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-[#66816A]">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No.</th>
                        <th class="px-4 py-3 font-semibold">Nomor Pesanan</th>
                        <th class="px-4 py-3 font-semibold">Pelanggan</th>
                        <th class="px-4 py-3 font-semibold">Kasir</th>
                        <th class="px-4 py-3 font-semibold">Metode</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Pembayaran</th>
                        <th class="px-4 py-3 font-semibold">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($payments as $payment)
                        <tr class="hover:bg-[#F7FBF6] transition">

                            <td class="px-4 py-3 text-[#78927A]">
                                {{ $payments->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#285333]">
                                {{ $payment->order->order_number ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ $payment->order->customer_name ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ $payment->order->user->name ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-semibold text-[#285333]">
                                    {{ strtoupper($payment->payment_method) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-[#66816A]">
                                {{ $payment->paid_at ? $payment->paid_at->format('d-m-Y H:i') : '-' }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#568B5A]">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-[#78927A]">
                                Belum ada transaksi pembayaran pada periode ini.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $payments->links() }}
        </div>
    </div>

    {{-- Tombol Cetak --}}
    <div class="flex justify-end">
        <button onclick="window.print()"
                class="rounded-xl bg-[#285333] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#568B5A]">
            Cetak Laporan
        </button>
    </div>

</div>

<style>
    @media print {
        body {
            background: white !important;
        }

        aside,
        nav,
        button,
        form,
        .no-print {
            display: none !important;
        }

        main {
            margin: 0 !important;
            padding: 0 !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .rounded-2xl {
            break-inside: avoid;
        }
    }
</style>
@endsection


@extends('layouts.kasir')

@section('title', 'Laporan Penjualan')
@section('page-heading', 'Laporan Penjualan')

@section('content')

<div class="space-y-6">

    {{-- Judul Halaman --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Laporan Penjualan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan transaksi dan pendapatan Bakso Kisaran.
        </p>
    </div>

    {{-- Filter Tanggal --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">

        <h2 class="mb-4 font-semibold text-gray-800">
            Filter Periode Laporan
        </h2>

        <form action="{{ route('kasir.reports.index') }}"
              method="GET"
              class="flex flex-wrap items-end gap-4">

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Awal
                </label>

                <input type="date"
                       name="start_date"
                       value="{{ $startDate }}"
                       required
                       class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Akhir
                </label>

                <input type="date"
                       name="end_date"
                       value="{{ $endDate }}"
                       min="{{ $startDate }}"
                       required
                       class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Metode Pembayaran
                </label>

                <select name="payment_method"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm">

                    <option value="">Semua Metode</option>

                    <option value="cash"
                        {{ request('payment_method') === 'cash' ? 'selected' : '' }}>
                        Cash
                    </option>

                    <option value="transfer"
                        {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>
                        Transfer
                    </option>

                    <option value="qris"
                        {{ request('payment_method') === 'qris' ? 'selected' : '' }}>
                        QRIS
                    </option>

                </select>
            </div>


            <button type="submit"
                    style="background:#ea580c;color:white;padding:10px 20px;border-radius:8px;font-weight:700;border:none;cursor:pointer;">
                Tampilkan Laporan
            </button>

            <a href="{{ route('kasir.reports.index') }}"
               style="background:#e5e7eb;color:#374151;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;">
                Reset
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="no-print"
                    style="background:#2563eb;color:white;padding:10px 20px;border-radius:8px;font-weight:700;border:none;cursor:pointer;">
                Cetak Laporan
            </button>

        </form>

        @if ($errors->any())
            <div class="mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </div>

    {{-- Ringkasan Laporan --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        {{-- Total Pendapatan --}}
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total Pendapatan
            </p>

            <h2 class="mt-3 text-2xl font-bold text-green-600">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>

            <p class="mt-2 text-xs text-gray-400">
                Berdasarkan pembayaran lunas.
            </p>
        </div>

        {{-- Total Transaksi --}}
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total Transaksi
            </p>

            <h2 class="mt-3 text-2xl font-bold text-blue-600">
                {{ number_format($totalTransactions, 0, ',', '.') }}
            </h2>

            <p class="mt-2 text-xs text-gray-400">
                Jumlah transaksi berhasil.
            </p>
        </div>

    </div>

    {{-- Rekap Metode Pembayaran --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">

        <h2 class="mb-5 font-semibold text-gray-800">
            Rekap Metode Pembayaran
        </h2>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            @foreach ([
                'cash' => 'Cash',
                'transfer' => 'Transfer',
                'qris' => 'QRIS'
            ] as $method => $label)

                @php
                    $data = $paymentMethods->get($method);
                @endphp

                <div class="rounded-lg border border-gray-100 p-5">

                    <p class="text-sm font-medium text-gray-500">
                        {{ $label }}
                    </p>

                    <h3 class="mt-2 text-xl font-bold text-gray-800">
                        Rp {{ number_format($data->total_amount ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-2 text-xs text-gray-500">
                        {{ number_format($data->total_transactions ?? 0) }}
                        transaksi
                    </p>

                </div>

            @endforeach

        </div>

    </div>

   
    </div>

    {{-- Rekap Penjualan Harian --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">

        <h2 class="mb-2 font-semibold text-gray-800">
            Rekap Penjualan Harian
        </h2>

        <p class="mb-5 text-sm text-gray-500">
            Ringkasan transaksi berdasarkan tanggal pembayaran.
        </p>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Jumlah Transaksi</th>
                        <th class="px-5 py-4">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($dailyReports as $index => $report)
                        <tr>
                            <td class="px-5 py-4">{{ $index + 1 }}</td>

                            <td class="px-5 py-4">
                                {{ \Carbon\Carbon::parse($report->report_date)->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ number_format($report->total_transactions, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-green-600 whitespace-nowrap">
                                Rp {{ number_format($report->total_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                                Belum ada data penjualan harian.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- Rekap Penjualan Bulanan --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">

        <h2 class="mb-2 font-semibold text-gray-800">
            Rekap Penjualan Bulanan
        </h2>

        <p class="mb-5 text-sm text-gray-500">
            Ringkasan transaksi berdasarkan bulan pembayaran.
        </p>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Bulan</th>
                        <th class="px-5 py-4">Jumlah Transaksi</th>
                        <th class="px-5 py-4">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @php
                        $namaBulan = [
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        ];
                    @endphp

                    @forelse ($monthlyReports as $index => $report)
                        <tr>
                            <td class="px-5 py-4">{{ $index + 1 }}</td>

                            <td class="px-5 py-4">
                                {{ $namaBulan[(int) $report->report_month] ?? '-' }}
                                {{ $report->report_year }}
                            </td>

                            <td class="px-5 py-4">
                                {{ number_format($report->total_transactions, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-green-600 whitespace-nowrap">
                                Rp {{ number_format($report->total_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                                Belum ada data penjualan bulanan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

    {{-- Menu Paling Laris --}}
    <div class="overflow-hidden rounded-xl bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h2 class="font-semibold text-gray-800">
                Menu Paling Laris
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Daftar 10 menu dengan jumlah penjualan tertinggi.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Peringkat</th>
                        <th class="px-5 py-4">Nama Menu</th>
                        <th class="px-5 py-4">Jumlah Terjual</th>
                        <th class="px-5 py-4">Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($bestSellingMenus as $index => $menu)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <span style="background:#ffedd5;color:#c2410c;padding:6px 12px;border-radius:20px;font-weight:700;">
                                    #{{ $index + 1 }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $menu->menu_name }}
                            </td>

                            <td class="px-5 py-4">
                                {{ number_format($menu->total_sold, 0, ',', '.') }}
                                porsi
                            </td>

                            <td class="px-5 py-4 font-semibold text-green-600 whitespace-nowrap">
                                Rp {{ number_format($menu->total_revenue, 0, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="px-5 py-10 text-center text-gray-500">
                                Belum ada data penjualan menu pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>
    </div>
        </div>
    </div>


    <div class="overflow-hidden rounded-xl bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h2 class="font-semibold text-gray-800">
                Detail Transaksi Penjualan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Periode:
                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                -
                {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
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
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Tanggal Pembayaran</th>
                        <th class="px-5 py-4">Status</th>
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

                            <td class="px-5 py-4">
                                {{ strtoupper($payment->payment_method) }}
                            </td>

                            <td class="px-5 py-4 font-semibold whitespace-nowrap">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <span style="background:#dcfce7;color:#15803d;padding:5px 10px;border-radius:20px;font-size:12px;font-weight:700;">
                                    LUNAS
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="px-5 py-12 text-center text-gray-500">
                                Tidak ada transaksi pada periode ini.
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

<style>
    @media print {

        aside,
        nav,
        header,
        button,
        .no-print,
        form,
        .pagination {
            display: none !important;
        }

        main {
            margin: 0 !important;
            width: 100% !important;
        }

        body {
            background: white !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        @page {
            size: landscape;
            margin: 12mm;
        }
    }
</style>

@endsection

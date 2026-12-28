```blade
@extends('layouts.kasir')

@section('title', 'Detail Pembayaran')
@section('page-heading', 'Detail Pembayaran')

@section('content')

<div class="mx-auto max-w-4xl">

    {{-- HEADER --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between no-print">

        <div>
            <h1 class="text-2xl font-bold text-[#285333]">
                Detail Pembayaran
            </h1>

            <p class="mt-1 text-sm text-[#66816A]">
                Informasi lengkap transaksi pembayaran.
            </p>
        </div>

        <a href="{{ route('kasir.payments.history') }}"
           class="rounded-xl bg-[#78AD78] px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-[#568B5A]">
            ← Kembali
        </a>

    </div>

    {{-- STRUK PEMBAYARAN --}}
    <div id="receipt-area"
         class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm sm:p-8">

        {{-- HEADER STRUK --}}
        <div class="mb-6 border-b border-[#DCE9D9] pb-5 text-center">

            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#C5E3C3]">
                <span class="text-3xl">🍜</span>
            </div>

            <h2 class="text-2xl font-extrabold tracking-wide text-[#285333]">
                BAKSO KISARAN
            </h2>

            <p class="mt-1 text-sm text-[#66816A]">
                Struk Pembayaran
            </p>

            <p class="mt-3 text-sm font-medium text-[#285333]">
                {{ $payment->paid_at?->format('d-m-Y H:i') ?? '-' }}
            </p>

        </div>

        {{-- INFORMASI PELANGGAN --}}
        <div class="mb-6 space-y-3 text-sm">

            <div class="flex justify-between gap-4">
                <span class="text-[#66816A]">Nomor Pesanan</span>
                <strong class="text-right text-[#285333]">
                    {{ $payment->order->order_number }}
                </strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-[#66816A]">Nama Pelanggan</span>
                <strong class="text-right text-[#285333]">
                    {{ $payment->order->customer_name }}
                </strong>
            </div>

            {{-- JENIS PESANAN --}}
            <div class="flex justify-between items-center gap-4">
                <span class="text-[#66816A]">Jenis Pesanan</span>

                @if ($payment->order->order_type === 'take_away')
                    <strong class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs text-[#285333]">
                        TAKE AWAY
                    </strong>
                @else
                    <strong class="rounded-full bg-[#EAF4E8] px-3 py-1 text-xs text-[#568B5A]">
                        DINE IN
                    </strong>
                @endif
            </div>

            {{-- NOMOR MEJA / KETERANGAN --}}
            <div class="flex justify-between gap-4">
                <span class="text-[#66816A]">
                    {{ $payment->order->order_type === 'take_away' ? 'Keterangan' : 'Nomor Meja' }}
                </span>

                <strong class="text-right text-[#285333]">
                    {{ $payment->order->order_type === 'take_away'
                        ? 'Dibawa Pulang'
                        : ($payment->order->table_number ?? '-') }}
                </strong>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-[#66816A]">Kasir</span>
                <strong class="text-right text-[#285333]">
                    {{ $payment->order->user->name ?? '-' }}
                </strong>
            </div>

        </div>

        {{-- DETAIL PESANAN --}}
        <div class="mb-6 border-y border-[#DCE9D9] py-5">

            <h3 class="mb-4 font-bold text-[#285333]">
                Detail Pesanan
            </h3>

            @foreach ($payment->order->items as $item)

                <div class="mb-4 flex justify-between gap-4 text-sm last:mb-0">

                    <div>
                        <p class="font-semibold text-[#285333]">
                            {{ $item->menu_name }}
                        </p>

                        <p class="mt-1 text-[#66816A]">
                            {{ $item->quantity }} x
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <strong class="whitespace-nowrap text-[#285333]">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </strong>

                </div>

            @endforeach

        </div>

        {{-- RINGKASAN PEMBAYARAN --}}
        <div class="space-y-3 text-sm">

            <div class="flex justify-between gap-4 text-lg font-bold">
                <span class="text-[#285333]">
                    Total Pembayaran
                </span>

                <span class="text-[#568B5A]">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-[#66816A]">Metode Pembayaran</span>

                <strong class="text-[#285333]">
                    {{ strtoupper($payment->payment_method) }}
                </strong>
            </div>

            @if ($payment->payment_method === 'cash')

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Uang Diterima</span>

                    <strong class="text-[#285333]">
                        Rp {{ number_format($payment->cash_received, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-[#66816A]">Kembalian</span>

                    <strong class="text-[#285333]">
                        Rp {{ number_format($payment->change_amount, 0, ',', '.') }}
                    </strong>
                </div>

            @endif

            <div class="flex justify-between gap-4 border-t border-[#DCE9D9] pt-4">

                <span class="font-bold text-[#285333]">
                    Status
                </span>

                <span class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-bold text-[#285333]">
                    LUNAS
                </span>

            </div>

        </div>

        {{-- FOOTER STRUK --}}
        <div class="mt-8 border-t border-[#DCE9D9] pt-5 text-center text-sm text-[#66816A]">

            <p class="font-semibold text-[#285333]">
                Terima kasih telah berkunjung ke Bakso Kisaran.
            </p>

            <p class="mt-1">
                Selamat menikmati!
            </p>

        </div>

    </div>

    {{-- TOMBOL CETAK --}}
    <div class="mt-6 text-right no-print">

        <button onclick="window.print()"
                class="rounded-xl bg-[#78AD78] px-6 py-3 font-bold text-white transition hover:bg-[#568B5A]">
            Cetak Struk
        </button>

    </div>

</div>

{{-- PENGATURAN CETAK --}}
<style>
    @media print {

        @page {
            margin: 10mm;
        }

        body * {
            visibility: hidden !important;
        }

        #receipt-area,
        #receipt-area * {
            visibility: visible !important;
        }

        #receipt-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
            border: none !important;
            padding: 10px !important;
        }

        .no-print {
            display: none !important;
        }

    }
</style>

@endsection
```
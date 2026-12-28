
@extends('layouts.kasir')

@section('title', 'Proses Pembayaran')
@section('page-heading', 'Proses Pembayaran')

@section('content')

<div
    x-data="{
        paymentMethod: 'cash',
        cashReceived: '',
        total: {{ (float) $order->total }},
        get change() {
            return Math.max(0, Number(this.cashReceived || 0) - this.total);
        },
        formatNumber(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        }
    }"
    class="mx-auto max-w-4xl space-y-6"
>

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-[#285333]">
            Proses Pembayaran
        </h1>

        <p class="mt-1 text-sm text-[#66816A]">
            Selesaikan pembayaran pesanan pelanggan.
        </p>
    </div>

    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-bold">Pembayaran belum berhasil:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DETAIL PESANAN --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm">

        <h2 class="mb-5 text-lg font-bold text-[#285333]">
            Informasi Pesanan
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <p class="text-sm text-[#78927A]">Nomor Pesanan</p>
                <p class="font-bold text-[#285333]">
                    {{ $order->order_number }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#78927A]">Nama Pelanggan</p>
                <p class="font-semibold text-gray-700">
                    {{ $order->customer_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-[#78927A]">Jenis Pesanan</p>

                @if ($order->order_type === 'take_away')
                    <span class="mt-1 inline-flex rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-bold text-[#285333]">
                        TAKE AWAY
                    </span>
                @else
                    <span class="mt-1 inline-flex rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-bold text-[#568B5A]">
                        DINE IN
                    </span>
                @endif
            </div>

            <div>
                <p class="text-sm text-[#78927A]">
                    {{ $order->order_type === 'take_away' ? 'Keterangan' : 'Nomor Meja' }}
                </p>

                <p class="font-semibold text-gray-700">
                    {{ $order->order_type === 'take_away' ? 'Dibawa Pulang' : ($order->table_number ?? '-') }}
                </p>
            </div>

        </div>

    </div>

    {{-- RINCIAN MENU --}}
    <div class="overflow-hidden rounded-2xl border border-[#DCE9D9] bg-white shadow-sm">

        <div class="border-b border-[#DCE9D9] p-5">
            <h2 class="font-bold text-[#285333]">
                Rincian Pesanan
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-xs uppercase text-[#66816A]">
                    <tr>
                        <th class="px-5 py-4">Menu</th>
                        <th class="px-5 py-4 text-center">Jumlah</th>
                        <th class="px-5 py-4 text-right">Harga</th>
                        <th class="px-5 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-gray-700">
                                {{ $item->menu_name }}
                            </td>

                            <td class="px-5 py-4 text-center text-gray-700">
                                {{ $item->quantity }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap text-gray-700">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap font-semibold text-[#285333]">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="border-t border-[#DCE9D9] bg-[#F7FBF6] p-5">
            <div class="flex items-center justify-between">
                <span class="font-bold text-[#285333]">
                    Total Tagihan
                </span>

                <span class="text-xl font-bold text-[#285333]">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

    {{-- FORM PEMBAYARAN --}}
    <form
        action="{{ route('kasir.payments.store', $order->id) }}"
        method="POST"
        class="space-y-6"
    >
        @csrf

        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm">

            <h2 class="mb-5 text-lg font-bold text-[#285333]">
                Metode Pembayaran
            </h2>

            {{-- PILIHAN METODE --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                <button
                    type="button"
                    @click="paymentMethod = 'cash'"
                    :class="paymentMethod === 'cash'
                        ? 'border-[#78AD78] bg-[#EAF4E8] text-[#285333]'
                        : 'border-[#DCE9D9] bg-white text-gray-600'"
                    class="rounded-xl border-2 p-4 text-center font-bold transition"
                >
                    <span class="block text-2xl">💵</span>
                    Cash
                </button>

                <button
                    type="button"
                    @click="paymentMethod = 'transfer'"
                    :class="paymentMethod === 'transfer'
                        ? 'border-[#78AD78] bg-[#EAF4E8] text-[#285333]'
                        : 'border-[#DCE9D9] bg-white text-gray-600'"
                    class="rounded-xl border-2 p-4 text-center font-bold transition"
                >
                    <span class="block text-2xl">🏦</span>
                    Transfer
                </button>

                <button
                    type="button"
                    @click="paymentMethod = 'qris'"
                    :class="paymentMethod === 'qris'
                        ? 'border-[#78AD78] bg-[#EAF4E8] text-[#285333]'
                        : 'border-[#DCE9D9] bg-white text-gray-600'"
                    class="rounded-xl border-2 p-4 text-center font-bold transition"
                >
                    <span class="block text-2xl">📱</span>
                    QRIS
                </button>

            </div>

            <input
                type="hidden"
                name="payment_method"
                :value="paymentMethod"
            >

            {{-- INPUT UANG CASH --}}
            <div
                x-show="paymentMethod === 'cash'"
                x-cloak
                class="mt-6 space-y-4"
            >

                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#285333]">
                        Uang Diterima
                    </label>

                    <input
                        type="number"
                        name="cash_received"
                        x-model="cashReceived"
                        min="0"
                        step="1"
                        placeholder="Masukkan nominal uang pelanggan"
                        :required="paymentMethod === 'cash'"
                        class="w-full rounded-xl border border-[#DCE9D9] px-4 py-3 outline-none focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]"
                    >
                </div>

                <div class="rounded-xl bg-[#F7FBF6] p-4">
                    <p class="text-sm text-[#66816A]">
                        Kembalian
                    </p>

                    <p class="mt-1 text-2xl font-bold text-[#285333]">
                        Rp <span x-text="formatNumber(change)"></span>
                    </p>

                    <p
                        x-show="cashReceived !== '' && Number(cashReceived) < total"
                        class="mt-2 text-sm font-semibold text-red-600"
                    >
                        Uang pelanggan masih kurang.
                    </p>
                </div>

            </div>

            {{-- INFORMASI TRANSFER --}}
            <div
                x-show="paymentMethod === 'transfer'"
                x-cloak
                class="mt-6 rounded-xl bg-[#F7FBF6] p-4 text-sm text-[#285333]"
            >
                Pastikan pelanggan telah menyelesaikan transfer dan pembayaran sudah diverifikasi sebelum menekan tombol proses pembayaran.
            </div>

            {{-- INFORMASI QRIS --}}
            <div
                x-show="paymentMethod === 'qris'"
                x-cloak
                class="mt-6 rounded-xl bg-[#F7FBF6] p-4 text-sm text-[#285333]"
            >
                Pastikan pembayaran melalui QRIS telah diterima dan diverifikasi sebelum menekan tombol proses pembayaran.
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">

            <a
                href="{{ route('kasir.payments.index') }}"
                class="rounded-xl border border-[#DCE9D9] bg-white px-6 py-3 text-center font-bold text-[#66816A] transition hover:bg-[#F7FBF6]"
            >
                Kembali
            </a>

            <button
                type="submit"
                :disabled="paymentMethod === 'cash' && (cashReceived === '' || Number(cashReceived) < total)"
                class="rounded-xl bg-[#78AD78] px-6 py-3 font-bold text-white transition hover:bg-[#568B5A] disabled:cursor-not-allowed disabled:opacity-50"
            >
                Proses Pembayaran
            </button>

        </div>

    </form>

</div>

@endsection

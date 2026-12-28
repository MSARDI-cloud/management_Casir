
@extends('layouts.kasir')

@section('title', 'Buat Pesanan')
@section('page-heading', 'Buat Pesanan')

@section('content')

<div x-data="orderForm()" class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-[#285333]">
                Buat Pesanan
            </h1>
            <p class="text-sm text-[#66816A] mt-1">
                Pilih menu dan masukkan pesanan pelanggan.
            </p>
        </div>

        <a href="{{ route('kasir.dashboard') }}"
           class="text-sm font-semibold text-[#568B5A] hover:text-[#285333] transition">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-[#C5E3C3] text-[#285333] border border-[#78AD78]">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 text-red-700 border border-red-200">
            <p class="font-semibold mb-2">
                Terdapat kesalahan:
            </p>

            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kasir.orders.store') }}" method="POST">
        @csrf

        {{-- JENIS PESANAN --}}
        <input type="hidden" name="order_type" :value="orderType">

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- KOLOM DAFTAR MENU --}}
            <div class="xl:col-span-2 space-y-4">

                <div class="bg-white rounded-2xl shadow-sm border border-[#DCE9D9] p-5">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-lg font-bold text-[#285333]">
                            Daftar Menu
                        </h2>

                        <span class="text-sm text-[#66816A]"
                              x-text="menus.length + ' Menu tersedia'">
                        </span>
                    </div>

                    @if($menus->isEmpty())

                        <div class="text-center py-12 text-[#66816A]">
                            Belum ada menu yang tersedia.
                        </div>

                    @else

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                            <template x-for="menu in menus" :key="menu.id">

                                <div class="border border-[#DCE9D9] rounded-xl p-4 hover:border-[#78AD78] hover:shadow-md transition">

                                    <div class="mb-3">
                                        <div class="w-full h-28 bg-[#F7FBF6] rounded-lg flex items-center justify-center overflow-hidden">

                                            <template x-if="menu.image">
                                                <img
                                                    :src="'/storage/' + menu.image"
                                                    :alt="menu.name"
                                                    class="w-full h-full object-cover"
                                                >
                                            </template>

                                            <template x-if="!menu.image">
                                                <span class="text-4xl">🍜</span>
                                            </template>

                                        </div>
                                    </div>

                                    <h3 class="font-semibold text-[#285333]"
                                        x-text="menu.name">
                                    </h3>

                                    <p class="text-[#568B5A] font-bold text-sm mt-1"
                                       x-text="formatRupiah(menu.price)">
                                    </p>

                                    <button
                                        type="button"
                                        @click="addMenu(menu)"
                                        class="w-full mt-4 bg-[#78AD78] hover:bg-[#568B5A] text-white py-2 rounded-lg text-sm font-semibold transition">

                                        + Tambahkan

                                    </button>

                                </div>

                            </template>

                        </div>

                    @endif

                </div>

            </div>

            {{-- KOLOM KERANJANG --}}
            <div class="space-y-4">

                {{-- INFORMASI PELANGGAN --}}
                <div class="bg-white rounded-2xl shadow-sm border border-[#DCE9D9] p-5">

                    <h2 class="text-lg font-bold text-[#285333] mb-5">
                        Informasi Pelanggan
                    </h2>

                    <div class="space-y-4">

                        {{-- JENIS PESANAN --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#285333] mb-2">
                                Jenis Pesanan
                            </label>

                            <div class="grid grid-cols-2 gap-3">

                                <button
                                    type="button"
                                    @click="orderType = 'dine_in'"
                                    :class="orderType === 'dine_in'
                                        ? 'border-[#568B5A] bg-[#EAF4E8] text-[#285333] ring-2 ring-[#78AD78]'
                                        : 'border-[#DCE9D9] bg-white text-[#66816A]'"
                                    class="border rounded-xl p-3 flex flex-col items-center gap-2 transition">

                                    <span class="text-2xl">🍽️</span>

                                    <span class="font-bold text-sm">
                                        Dine In
                                    </span>

                                    <span class="text-xs">
                                        Makan di tempat
                                    </span>

                                </button>

                                <button
                                    type="button"
                                    @click="orderType = 'take_away'"
                                    :class="orderType === 'take_away'
                                        ? 'border-[#568B5A] bg-[#EAF4E8] text-[#285333] ring-2 ring-[#78AD78]'
                                        : 'border-[#DCE9D9] bg-white text-[#66816A]'"
                                    class="border rounded-xl p-3 flex flex-col items-center gap-2 transition">

                                    <span class="text-2xl">🥡</span>

                                    <span class="font-bold text-sm">
                                        Take Away
                                    </span>

                                    <span class="text-xs">
                                        Dibawa pulang
                                    </span>

                                </button>

                            </div>
                        </div>

                        {{-- NAMA PELANGGAN --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#285333] mb-1">
                                Nama Pelanggan
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                required
                                placeholder="Masukkan nama pelanggan"
                                class="w-full border border-[#DCE9D9] rounded-lg px-3 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition"
                            >
                        </div>

                        {{-- NOMOR MEJA --}}
                        <div x-show="orderType === 'dine_in'" x-cloak>

                            <label class="block text-sm font-semibold text-[#285333] mb-1">
                                Nomor Meja
                            </label>

                            <input
                                type="text"
                                name="table_number"
                                x-model="tableNumber"
                                :required="orderType === 'dine_in'"
                                placeholder="Contoh: 05"
                                class="w-full border border-[#DCE9D9] rounded-lg px-3 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition"
                            >

                            <p class="text-xs text-[#78927A] mt-1">
                                Masukkan nomor meja pelanggan.
                            </p>

                        </div>

                        {{-- INFORMASI TAKE AWAY --}}
                        <div
                            x-show="orderType === 'take_away'"
                            x-cloak
                            class="p-3 rounded-lg bg-[#EAF4E8] border border-[#C5E3C3]">

                            <div class="flex items-center gap-2 text-[#285333]">
                                <span class="text-xl">🥡</span>

                                <span class="text-sm font-semibold">
                                    Pesanan dibawa pulang
                                </span>
                            </div>

                            <p class="text-xs text-[#66816A] mt-1">
                                Nomor meja tidak diperlukan untuk pesanan Take Away.
                            </p>

                        </div>

                        {{-- CATATAN PESANAN --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#285333] mb-1">
                                Catatan Pesanan
                            </label>

                            <textarea
                                name="notes"
                                rows="2"
                                placeholder="Contoh: Jangan terlalu pedas"
                                class="w-full border border-[#DCE9D9] rounded-lg px-3 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition"
                            >{{ old('notes') }}</textarea>
                        </div>

                    </div>

                </div>

                {{-- KERANJANG --}}
                <div class="bg-white rounded-2xl shadow-sm border border-[#DCE9D9] p-5">

                    <div class="flex justify-between items-center mb-5">
                        <h2 class="text-lg font-bold text-[#285333]">
                            Keranjang Pesanan
                        </h2>

                        <span
                            class="bg-[#C5E3C3] text-[#285333] text-xs font-semibold px-3 py-1 rounded-full"
                            x-text="cart.reduce((sum, item) => sum + item.quantity, 0) + ' Item'">
                        </span>
                    </div>

                    <div x-show="cart.length === 0"
                         class="text-center py-8 text-[#78927A]">

                        <div class="text-4xl mb-2">🛒</div>

                        <p class="text-sm">
                            Belum ada menu dipilih.
                        </p>

                    </div>

                    <div class="space-y-4">

                        <template x-for="(item, index) in cart" :key="item.id">

                            <div class="border-b border-[#DCE9D9] pb-4">

                                <div class="flex justify-between gap-2">

                                    <div>
                                        <p class="font-semibold text-[#285333]"
                                           x-text="item.name">
                                        </p>

                                        <p class="text-xs text-[#66816A]"
                                           x-text="formatRupiah(item.price)">
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        @click="removeMenu(index)"
                                        class="text-red-500 hover:text-red-700 text-sm font-medium transition">
                                        Hapus
                                    </button>

                                </div>

                                <div class="flex justify-between items-center mt-3">

                                    <div class="flex items-center gap-3">

                                        <button
                                            type="button"
                                            @click="decreaseQuantity(index)"
                                            class="w-8 h-8 rounded-lg bg-[#F7FBF6] border border-[#DCE9D9] text-[#285333] hover:bg-[#C5E3C3] transition">
                                            -
                                        </button>

                                        <span class="font-semibold text-[#285333]"
                                              x-text="item.quantity">
                                        </span>

                                        <button
                                            type="button"
                                            @click="increaseQuantity(index)"
                                            class="w-8 h-8 rounded-lg bg-[#C5E3C3] text-[#285333] hover:bg-[#78AD78] hover:text-white transition">
                                            +
                                        </button>

                                    </div>

                                    <p class="font-bold text-[#285333]"
                                       x-text="formatRupiah(item.price * item.quantity)">
                                    </p>

                                </div>

                                <input
                                    type="text"
                                    x-model="item.notes"
                                    placeholder="Catatan menu (opsional)"
                                    class="w-full mt-3 text-xs border border-[#DCE9D9] rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#78AD78] focus:outline-none"
                                >

                            </div>

                        </template>

                    </div>

                    {{-- INPUT TERSEMBUNYI UNTUK CONTROLLER --}}
                    <template x-for="(item, index) in cart"
                              :key="'hidden-' + item.id">

                        <div>
                            <input
                                type="hidden"
                                :name="`items[${index}][menu_id]`"
                                :value="item.id"
                            >

                            <input
                                type="hidden"
                                :name="`items[${index}][quantity]`"
                                :value="item.quantity"
                            >

                            <input
                                type="hidden"
                                :name="`items[${index}][notes]`"
                                :value="item.notes"
                            >
                        </div>

                    </template>

                    {{-- TOTAL --}}
                    <div class="border-t border-[#DCE9D9] mt-5 pt-4">

                        <div class="flex justify-between items-center mb-4">

                            <span class="font-semibold text-[#285333]">
                                Total Pesanan
                            </span>

                            <span class="text-xl font-bold text-[#568B5A]"
                                  x-text="formatRupiah(total)">
                            </span>

                        </div>

                        <button
                            type="submit"
                            :disabled="cart.length === 0"
                            class="w-full bg-[#78AD78] hover:bg-[#568B5A] disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold py-3 rounded-xl transition">

                            Simpan Pesanan

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

{{-- ALPINE JS --}}
<script>
    function orderForm() {
        return {
            menus: @js($menus->map(fn($menu) => [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => (float) $menu->price,
                'image' => $menu->image,
            ])->values()),

            cart: [],

            orderType: @js(old('order_type', 'dine_in')),
            tableNumber: @js(old('table_number', '')),

            get total() {
                return this.cart.reduce((sum, item) => {
                    return sum + (item.price * item.quantity);
                }, 0);
            },

            formatRupiah(value) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(value);
            },

            addMenu(menu) {
                const existing = this.cart.find(item => item.id === menu.id);

                if (existing) {
                    existing.quantity++;
                } else {
                    this.cart.push({
                        id: menu.id,
                        name: menu.name,
                        price: menu.price,
                        quantity: 1,
                        notes: ''
                    });
                }
            },

            increaseQuantity(index) {
                this.cart[index].quantity++;
            },

            decreaseQuantity(index) {
                if (this.cart[index].quantity > 1) {
                    this.cart[index].quantity--;
                } else {
                    this.removeMenu(index);
                }
            },

            removeMenu(index) {
                this.cart.splice(index, 1);
            }
        }
    }
</script>

@endsection


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Bakso Kisaran</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#EAF4E8] text-[#285333]">

<div
    x-data="{
        sidebarOpen: false,
        notificationOpen: false,
        readyOrders: [],
        readyCount: 0,

        async loadReadyOrders() {
            try {
                const response = await fetch('{{ route('kasir.notifications.ready') }}', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data notifikasi');
                }

                const data = await response.json();

                this.readyOrders = Array.isArray(data.orders)
                    ? data.orders
                    : [];

                this.readyCount = Number(data.count ?? this.readyOrders.length);

            } catch (error) {
                console.error('Gagal mengambil notifikasi:', error);
            }
        },

        init() {
            this.loadReadyOrders();

            setInterval(() => {
                this.loadReadyOrders();
            }, 10000);
        }
    }"
    class="min-h-screen">

    {{-- Overlay Sidebar Mobile --}}
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/40 lg:hidden"
        x-cloak>
    </div>

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col
               border-r border-[#DCE9D9] bg-white text-[#285333]
               shadow-sm transition-transform duration-300
               lg:translate-x-0">

        {{-- Logo --}}
        <div class="border-b border-[#DCE9D9] p-6">
            <h1 class="text-xl font-bold tracking-wide text-[#285333]">
                BAKSO KISARAN
            </h1>

            <p class="mt-1 text-xs font-medium text-[#78927A]">
                Cashier Panel
            </p>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-2 overflow-y-auto p-4">

            {{-- Dashboard --}}
            <a href="{{ route('kasir.dashboard') }}"
               @click="sidebarOpen = false"
               class="block rounded-xl px-4 py-3 text-sm font-semibold transition
               {{ request()->routeIs('kasir.dashboard')
                    ? 'bg-[#78AD78] text-white shadow-sm'
                    : 'text-[#66816A] hover:bg-[#EAF4E8] hover:text-[#285333]' }}">
                Dashboard
            </a>

            {{-- Transaksi --}}
            <div class="border-t border-[#DCE9D9] pt-4">

                <p class="mb-2 px-4 text-xs font-bold uppercase
                          tracking-wider text-[#78927A]">
                    Transaksi
                </p>

                <a href="{{ route('kasir.orders.create') }}"
                   @click="sidebarOpen = false"
                   class="mb-1 block rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('kasir.orders.create')
                        ? 'bg-[#78AD78] text-white shadow-sm'
                        : 'text-[#66816A] hover:bg-[#EAF4E8] hover:text-[#285333]' }}">
                    Buat Pesanan
                </a>

                <a href="{{ route('kasir.orders.index') }}"
                   @click="sidebarOpen = false"
                   class="mb-1 block rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('kasir.orders.index')
                        ? 'bg-[#78AD78] text-white shadow-sm'
                        : 'text-[#66816A] hover:bg-[#EAF4E8] hover:text-[#285333]' }}">
                    Daftar Pesanan
                </a>

                <a href="{{ route('kasir.payments.index') }}"
                   @click="sidebarOpen = false"
                   class="mb-1 block rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('kasir.payments.index')
                        ? 'bg-[#78AD78] text-white shadow-sm'
                        : 'text-[#66816A] hover:bg-[#EAF4E8] hover:text-[#285333]' }}">
                    Pembayaran
                </a>

                <a href="{{ route('kasir.payments.history') }}"
                   @click="sidebarOpen = false"
                   class="mb-1 block rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('kasir.payments.history')
                        ? 'bg-[#78AD78] text-white shadow-sm'
                        : 'text-[#66816A] hover:bg-[#EAF4E8] hover:text-[#285333]' }}">
                    Riwayat Pembayaran
                </a>

                <a href="{{ route('kasir.reports.index') }}"
                   @click="sidebarOpen = false"
                   class="block rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs('kasir.reports.*')
                        ? 'bg-[#78AD78] text-white shadow-sm'
                        : 'text-[#66816A] hover:bg-[#EAF4E8] hover:text-[#285333]' }}">
                    Laporan
                </a>

            </div>
        </nav>

        {{-- Profile and Logout --}}
        <div class="border-t border-[#DCE9D9] p-4">

            <p class="text-sm font-bold text-[#285333]">
                {{ auth()->user()->name }}
            </p>

            <p class="mb-3 text-xs text-[#78927A]">
                Kasir
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-500 px-4 py-2.5
                           text-sm font-semibold text-white
                           transition hover:bg-red-600">
                    Logout
                </button>
            </form>

        </div>
    </aside>

    {{-- Main Content --}}
    <div class="min-h-screen lg:ml-64">

        {{-- Header --}}
        <header class="sticky top-0 z-30 flex items-center justify-between
                       border-b border-[#DCE9D9] bg-white p-4 shadow-sm sm:p-5">

            <div class="flex items-center gap-3">

                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="rounded-xl border border-[#DCE9D9]
                           px-3 py-2 text-[#568B5A] transition
                           hover:bg-[#EAF4E8] lg:hidden">
                    ☰
                </button>

                <h2 class="font-bold text-[#285333]">
                    @yield('page-heading')
                </h2>

            </div>

            {{-- Notifikasi --}}
            <div class="relative flex items-center gap-4">

                <div class="relative">

                    <button
                        type="button"
                        @click="notificationOpen = !notificationOpen; loadReadyOrders()"
                        class="relative rounded-xl border border-[#DCE9D9]
                               px-3 py-2 text-[#568B5A] transition
                               hover:bg-[#F7FBF6] sm:px-4">

                        <span class="text-lg">🔔</span>

                        <span class="ml-1 text-sm font-semibold">
                            Notifikasi
                        </span>

                        {{-- Badge hanya muncul jika ada pesanan siap disajikan --}}
                        <span
                            x-show="readyCount > 0"
                            x-cloak
                            x-text="readyCount"
                            class="absolute -right-2 -top-2 flex h-5 min-w-5
                                   items-center justify-center rounded-full
                                   bg-red-500 px-1 text-xs font-bold text-white">
                        </span>

                    </button>

                    {{-- Dropdown Notifikasi --}}
                    <div
                        x-show="notificationOpen"
                        x-cloak
                        @click.outside="notificationOpen = false"
                        class="absolute right-0 z-50 mt-3 w-80 max-w-[90vw]
                               overflow-hidden rounded-2xl border border-[#DCE9D9]
                               bg-white shadow-xl">

                        <div class="border-b border-[#DCE9D9] p-4">
                            <h3 class="font-bold text-[#285333]">
                                Pesanan Siap Disajikan
                            </h3>

                            <p class="mt-1 text-xs text-[#78927A]">
                                Daftar pesanan yang perlu diambil.
                            </p>
                        </div>

                        <div class="max-h-80 overflow-y-auto">

                            <template x-if="readyOrders.length === 0">
                                <div class="p-5 text-center text-sm text-[#78927A]">
                                    Belum ada pesanan siap disajikan.
                                </div>
                            </template>

                            <template x-for="order in readyOrders" :key="order.id">
                                <a
                                    :href="'{{ url('/kasir/orders') }}/' + order.id"
                                    class="block border-b border-[#DCE9D9]
                                           p-4 transition hover:bg-[#F7FBF6]">

                                    <p class="font-bold text-[#285333]"
                                       x-text="order.order_number">
                                    </p>

                                    <p class="mt-1 text-sm text-[#66816A]"
                                       x-text="order.customer_name">
                                    </p>

                                    <p class="mt-1 text-xs text-[#78927A]">
                                        Meja:
                                        <span x-text="order.table_number ?? '-'"></span>
                                    </p>

                                </a>
                            </template>

                        </div>
                    </div>
                </div>

                <span class="hidden text-sm font-medium text-[#78927A] sm:inline">
                    Kasir
                </span>

            </div>
        </header>

        {{-- Page Content --}}
        <main class="p-4 sm:p-6">

            @if(session('success'))
                <div class="mb-5 rounded-xl border border-[#C5E3C3]
                            bg-[#F7FBF6] p-4 text-sm font-medium text-[#285333]">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl border border-red-200
                            bg-red-50 p-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200
                            bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

    </div>
</div>

</body>
</html>

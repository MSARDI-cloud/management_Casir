@extends('layouts.kitchen')

@section('title', 'Dashboard Dapur')

@section('content')

    {{-- HEADER DASHBOARD --}}
    <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#285333]">
                Dashboard Dapur
            </h1>
            <p class="mt-1 text-sm text-[#66816A]">
                Pantau dan kelola pesanan pelanggan.
            </p>
        </div>

        <div class="inline-flex items-center rounded-xl border border-[#DCE9D9] bg-white px-4 py-2 text-sm font-medium text-[#66816A] shadow-sm">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- RINGKASAN PESANAN --}}
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-3">

        {{-- PESANAN BARU --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[#66816A]">
                    Pesanan Baru
                </p>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF4E8] text-[#568B5A]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <h2 class="mt-3 text-3xl font-bold text-[#285333]">
                {{ $newOrders->count() }}
            </h2>
            <p class="mt-1 text-xs text-[#78927A]">
                Menunggu diproses
            </p>
        </div>

        {{-- SEDANG DIPROSES --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[#66816A]">
                    Sedang Diproses
                </p>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C5E3C3] text-[#285333]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <h2 class="mt-3 text-3xl font-bold text-[#285333]">
                {{ $processingOrders->count() }}
            </h2>
            <p class="mt-1 text-xs text-[#78927A]">
                Pesanan sedang dibuat
            </p>
        </div>

        {{-- SIAP DISAJIKAN --}}
        <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-[#66816A]">
                    Siap Disajikan
                </p>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#78AD78] text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <h2 class="mt-3 text-3xl font-bold text-[#285333]">
                {{ $readyOrders->count() }}
            </h2>
            <p class="mt-1 text-xs text-[#78927A]">
                Menunggu diambil
            </p>
        </div>

    </div>

    {{-- PESANAN BARU --}}
    <section class="mb-8">

        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#285333]">
                Pesanan Baru
            </h2>

            <span class="rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-bold text-[#568B5A]">
                {{ $newOrders->count() }} Pesanan
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

            @forelse ($newOrders as $order)

                <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-[#285333]">
                                {{ $order->order_number }}
                            </h3>
                            <p class="mt-1 text-sm text-[#66816A]">
                                {{ $order->customer_name }}
                            </p>
                        </div>

                        <span class="rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-bold text-[#568B5A]">
                            BARU
                        </span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3 text-sm text-[#66816A]">

    {{-- JENIS PESANAN --}}
    @if ($order->order_type === 'take_away')
        <span class="rounded-lg bg-[#C5E3C3] px-3 py-2 font-bold text-[#285333]">
            Take Away
        </span>
    @else
        <span class="rounded-lg bg-[#EAF4E8] px-3 py-2 font-bold text-[#568B5A]">
            Dine In
        </span>
    @endif

    {{-- NOMOR MEJA --}}
    @if ($order->order_type === 'take_away')
        <span class="rounded-lg bg-[#F7FBF6] px-3 py-2">
            Dibawa Pulang
        </span>
    @else
        <span class="rounded-lg bg-[#F7FBF6] px-3 py-2">
            Meja: {{ $order->table_number ?? '-' }}
        </span>
    @endif

    {{-- WAKTU PESANAN --}}
    <span class="rounded-lg bg-[#F7FBF6] px-3 py-2">
        {{ $order->created_at->format('H:i') }}
    </span>

</div>

                    <div class="my-4 border-t border-[#DCE9D9]"></div>

                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-[#78927A]">
                        Daftar Menu
                    </p>

                    <div class="space-y-3">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between gap-3 text-sm">
                                <span class="font-medium text-[#285333]">
                                    {{ $item->menu_name }}
                                </span>
                                <span class="font-bold text-[#568B5A]">
                                    × {{ $item->quantity }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- TOMBOL MULAI PROSES --}}
                    <div class="mt-5 border-t border-[#DCE9D9] pt-4">
                        <form action="{{ route('kitchen.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="diproses">

                            <button type="submit"
                                class="w-full rounded-xl bg-[#78AD78] px-4 py-3 text-sm font-bold text-white shadow-sm transition duration-200 hover:bg-[#568B5A] focus:outline-none focus:ring-2 focus:ring-[#78AD78] focus:ring-offset-2">
                                Mulai Proses Pesanan
                            </button>
                        </form>
                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-[#C5E3C3] bg-white p-8 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#EAF4E8] text-[#568B5A]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>

                    <p class="font-semibold text-[#285333]">
                        Belum ada pesanan baru.
                    </p>
                    <p class="mt-1 text-sm text-[#78927A]">
                        Pesanan dari Kasir akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

    {{-- PESANAN DIPROSES --}}
    <section class="mb-8">

        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#285333]">
                Sedang Diproses
            </h2>

            <span class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-bold text-[#285333]">
                {{ $processingOrders->count() }} Pesanan
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

            @forelse ($processingOrders as $order)

                <div class="rounded-2xl border border-[#C5E3C3] bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-[#285333]">
                                {{ $order->order_number }}
                            </h3>
                            <p class="mt-1 text-sm text-[#66816A]">
                                {{ $order->customer_name }}
                            </p>
                        </div>

                        <span class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-bold text-[#285333]">
                            DIPROSES
                        </span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3 text-sm text-[#66816A]">
                        <span class="rounded-lg bg-[#F7FBF6] px-3 py-2">
                            Meja: {{ $order->table_number ?? '-' }}
                        </span>
                        <span class="rounded-lg bg-[#F7FBF6] px-3 py-2">
                            {{ $order->created_at->format('H:i') }}
                        </span>
                    </div>

                    <div class="my-4 border-t border-[#DCE9D9]"></div>

                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-[#78927A]">
                        Daftar Menu
                    </p>

                    <div class="space-y-3">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between gap-3 text-sm">
                                <span class="font-medium text-[#285333]">
                                    {{ $item->menu_name }}
                                </span>
                                <span class="font-bold text-[#568B5A]">
                                    × {{ $item->quantity }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- TOMBOL SIAP DISAJIKAN --}}
                    <div class="mt-5 border-t border-[#DCE9D9] pt-4">
                        <form action="{{ route('kitchen.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="status" value="siap_disajikan">

                            <button type="submit"
                                class="w-full rounded-xl bg-[#568B5A] px-4 py-3 text-sm font-bold text-white shadow-sm transition duration-200 hover:bg-[#285333] focus:outline-none focus:ring-2 focus:ring-[#78AD78] focus:ring-offset-2">
                                Tandai Siap Disajikan
                            </button>
                        </form>
                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-[#C5E3C3] bg-white p-8 text-center">
                    <p class="font-semibold text-[#285333]">
                        Belum ada pesanan yang diproses.
                    </p>
                    <p class="mt-1 text-sm text-[#78927A]">
                        Pesanan yang mulai dikerjakan akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

    {{-- PESANAN SIAP DISAJIKAN --}}
    <section>

        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#285333]">
                Siap Disajikan
            </h2>

            <span class="rounded-full bg-[#78AD78] px-3 py-1 text-xs font-bold text-white">
                {{ $readyOrders->count() }} Pesanan
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

            @forelse ($readyOrders as $order)

                <div class="rounded-2xl border border-[#78AD78] bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold text-[#285333]">
                                {{ $order->order_number }}
                            </h3>
                            <p class="mt-1 text-sm text-[#66816A]">
                                {{ $order->customer_name }}
                            </p>
                        </div>

                        <span class="rounded-full bg-[#78AD78] px-3 py-1 text-xs font-bold text-white">
                            SIAP DISAJIKAN
                        </span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3 text-sm text-[#66816A]">
                        <span class="rounded-lg bg-[#F7FBF6] px-3 py-2">
                            Meja: {{ $order->table_number ?? '-' }}
                        </span>
                        <span class="rounded-lg bg-[#F7FBF6] px-3 py-2">
                            {{ $order->created_at->format('H:i') }}
                        </span>
                    </div>

                    <div class="my-4 border-t border-[#DCE9D9]"></div>

                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-[#78927A]">
                        Daftar Menu
                    </p>

                    <div class="space-y-3">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between gap-3 text-sm">
                                <span class="font-medium text-[#285333]">
                                    {{ $item->menu_name }}
                                </span>
                                <span class="font-bold text-[#568B5A]">
                                    × {{ $item->quantity }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                </div>

            @empty

                <div class="col-span-full rounded-2xl border border-dashed border-[#C5E3C3] bg-white p-8 text-center">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#EAF4E8] text-[#568B5A]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <p class="font-semibold text-[#285333]">
                        Belum ada pesanan yang siap disajikan.
                    </p>
                    <p class="mt-1 text-sm text-[#78927A]">
                        Pesanan yang sudah selesai dibuat akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

@endsection

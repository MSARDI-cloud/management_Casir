
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Administrator')

@section('content')

{{-- Sambutan Administrator --}}
<div class="mb-8">
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm">
        <p class="text-sm font-semibold text-[#568B5A]">
            ADMINISTRATOR PANEL
        </p>

        <h1 class="mt-2 text-2xl font-bold text-[#285333]">
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>

        <p class="mt-2 text-sm text-[#66816A]">
            Berikut ringkasan sistem Warung Bakso Kisaran.
        </p>

        <div class="mt-4 inline-flex rounded-full bg-[#EAF4E8] px-4 py-2">
            <span class="text-xs font-semibold text-[#568B5A]">
                Login sebagai: {{ auth()->user()->role }}
            </span>
        </div>
    </div>
</div>

{{-- Statistik Sistem --}}
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

    {{-- Total Menu --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#66816A]">
                Total Menu
            </p>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF4E8] text-xl">
                🍜
            </div>
        </div>

        <h2 class="mt-4 text-3xl font-bold text-[#285333]">
            {{ $totalMenus }}
        </h2>

        <p class="mt-2 text-xs text-[#78927A]">
            Seluruh menu terdaftar
        </p>
    </div>

    {{-- Total Kategori --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#66816A]">
                Total Kategori
            </p>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF4E8] text-xl">
                📂
            </div>
        </div>

        <h2 class="mt-4 text-3xl font-bold text-[#285333]">
            {{ $totalCategories }}
        </h2>

        <p class="mt-2 text-xs text-[#78927A]">
            Kategori menu terdaftar
        </p>
    </div>

    {{-- Menu Tersedia --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#66816A]">
                Menu Tersedia
            </p>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#C5E3C3] text-xl">
                ✓
            </div>
        </div>

        <h2 class="mt-4 text-3xl font-bold text-[#568B5A]">
            {{ $availableMenus }}
        </h2>

        <p class="mt-2 text-xs text-[#78927A]">
            Siap dipesan pelanggan
        </p>
    </div>

    {{-- Menu Tidak Tersedia --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#66816A]">
                Menu Tidak Tersedia
            </p>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-xl">
                !
            </div>
        </div>

        <h2 class="mt-4 text-3xl font-bold text-red-500">
            {{ $unavailableMenus }}
        </h2>

        <p class="mt-2 text-xs text-[#78927A]">
            Sedang tidak dapat dipesan
        </p>
    </div>

    {{-- Total Pengguna --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#66816A]">
                Total Pengguna
            </p>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF4E8] text-xl">
                👥
            </div>
        </div>

        <h2 class="mt-4 text-3xl font-bold text-[#285333]">
            {{ $totalUsers }}
        </h2>

        <p class="mt-2 text-xs text-[#78927A]">
            Seluruh akun sistem
        </p>
    </div>

    {{-- Total Admin --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#66816A]">
                Total Administrator
            </p>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF4E8] text-xl">
                🛡️
            </div>
        </div>

        <h2 class="mt-4 text-3xl font-bold text-[#285333]">
            {{ $totalAdmins }}
        </h2>

        <p class="mt-2 text-xs text-[#78927A]">
            Akun pengelola sistem
        </p>
    </div>

    {{-- Total Kasir --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-[#66816A]">
                Total Kasir
            </p>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF4E8] text-xl">
                💳
            </div>
        </div>

        <h2 class="mt-4 text-3xl font-bold text-[#285333]">
            {{ $totalCashiers }}
        </h2>

        <p class="mt-2 text-xs text-[#78927A]">
            Akun petugas kasir
        </p>
    </div>

</div>

{{-- Informasi Sistem --}}
<div class="mt-8 rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm">

    <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF4E8] text-xl">
            ℹ️
        </div>

        <div>
            <h2 class="text-lg font-bold text-[#285333]">
                Informasi Sistem
            </h2>

            <p class="text-xs text-[#78927A]">
                Tentang pengelolaan sistem
            </p>
        </div>
    </div>

    <p class="mt-4 leading-relaxed text-[#66816A]">
        Sistem kasir dan pemesanan Warung Bakso Kisaran
        digunakan untuk mengelola menu, kategori, serta
        pengguna sistem secara terstruktur dan efisien.
    </p>

    <div class="mt-6 flex flex-wrap gap-3">

        <a href="{{ route('admin.menus.index') }}"
           class="inline-flex items-center rounded-xl bg-[#78AD78] px-5 py-3
                  text-sm font-semibold text-white transition
                  hover:bg-[#568B5A]">
            Kelola Menu
            <span class="ml-2">→</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center rounded-xl border border-[#DCE9D9]
                  bg-white px-5 py-3 text-sm font-semibold text-[#285333]
                  transition hover:bg-[#EAF4E8]">
            Kelola Pengguna
            <span class="ml-2">→</span>
        </a>

    </div>

</div>

@endsection


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Bakso Kisaran</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#EAF4E8] text-[#285333]">

<div x-data="{ sidebarOpen: false }" class="min-h-screen">

    {{-- Mobile Overlay --}}
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-[#285333]/30 backdrop-blur-sm lg:hidden"
        x-cloak>
    </div>

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col
               border-r border-[#DCE9D9] bg-white
               transition-transform duration-300
               lg:translate-x-0">

        {{-- Logo --}}
        <div class="border-b border-[#DCE9D9] px-6 py-6">
            <h1 class="text-xl font-bold tracking-wide text-[#568B5A]">
                BAKSO KISARAN
            </h1>

            <p class="mt-1 text-xs text-[#66816A]">
                Administrator Panel
            </p>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-2 overflow-y-auto p-4">

            <p class="mb-3 px-4 text-xs font-semibold uppercase
                      tracking-wider text-[#78927A]">
                Menu Utama
            </p>

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               @click="sidebarOpen = false"
               class="block rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.dashboard')
                    ? 'bg-[#C5E3C3] text-[#285333]'
                    : 'text-[#285333] hover:bg-[#EAF4E8] hover:text-[#568B5A]' }}">
                Dashboard
            </a>

            {{-- Manajemen Menu --}}
            <a href="{{ route('admin.menus.index') }}"
               @click="sidebarOpen = false"
               class="block rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.menus.*')
                    ? 'bg-[#C5E3C3] text-[#285333]'
                    : 'text-[#285333] hover:bg-[#EAF4E8] hover:text-[#568B5A]' }}">
                Manajemen Menu
            </a>

            {{-- Kategori --}}
            <a href="{{ route('admin.categories.index') }}"
               @click="sidebarOpen = false"
               class="block rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.categories.*')
                    ? 'bg-[#C5E3C3] text-[#285333]'
                    : 'text-[#285333] hover:bg-[#EAF4E8] hover:text-[#568B5A]' }}">
                Kategori
            </a>

            {{-- Manajemen Pengguna --}}
            <a href="{{ route('admin.users.index') }}"
               @click="sidebarOpen = false"
               class="block rounded-xl px-4 py-3 text-sm font-medium transition
               {{ request()->routeIs('admin.users.*')
                    ? 'bg-[#C5E3C3] text-[#285333]'
                    : 'text-[#285333] hover:bg-[#EAF4E8] hover:text-[#568B5A]' }}">
                Manajemen Pengguna
            </a>

            {{-- Modul Lainnya --}}
            <div class="mt-5 border-t border-[#DCE9D9] pt-5">

                <p class="mb-3 px-4 text-xs font-semibold uppercase
                          tracking-wider text-[#78927A]">
                    Modul Lainnya
                </p>

                {{-- Pesanan --}}
                <a href="{{ route('admin.orders.index') }}"
                   @click="sidebarOpen = false"
                   class="mb-2 block rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.orders.*')
                        ? 'bg-[#C5E3C3] text-[#285333]'
                        : 'text-[#285333] hover:bg-[#EAF4E8] hover:text-[#568B5A]' }}">
                    Pesanan
                </a>

                {{-- Laporan Keuangan --}}
                <a href="{{ route('admin.reports.index') }}"
                   @click="sidebarOpen = false"
                   class="block rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.reports.*')
                        ? 'bg-[#C5E3C3] text-[#285333]'
                        : 'text-[#285333] hover:bg-[#EAF4E8] hover:text-[#568B5A]' }}">
                    Laporan Keuangan
                </a>

            </div>

        </nav>

        {{-- Admin Profile and Logout --}}
        <div class="border-t border-[#DCE9D9] p-4">

            <div class="mb-4 rounded-xl bg-[#EAF4E8] p-3">
                <p class="text-sm font-semibold text-[#285333]">
                    {{ auth()->user()->name }}
                </p>

                <p class="mt-1 text-xs text-[#66816A]">
                    Administrator
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#78AD78] px-4 py-2.5
                           text-sm font-semibold text-white
                           transition hover:bg-[#568B5A]">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    {{-- Main Content --}}
    <div class="min-h-screen lg:ml-64">

        {{-- Header --}}
        <header class="sticky top-0 z-30 flex items-center justify-between
                       border-b border-[#DCE9D9] bg-white/95 p-5
                       backdrop-blur-sm">

            <div class="flex items-center gap-3">

                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="rounded-xl border border-[#DCE9D9]
                           px-3 py-2 text-[#568B5A] transition
                           hover:bg-[#EAF4E8] lg:hidden">
                    ☰
                </button>

                <div>
                    <h2 class="font-semibold text-[#285333]">
                        @yield('page-heading')
                    </h2>

                    <p class="mt-0.5 text-xs text-[#66816A]">
                        Sistem Manajemen Bakso Kisaran
                    </p>
                </div>

            </div>

            <span class="rounded-full bg-[#C5E3C3] px-3 py-1.5
                         text-xs font-semibold text-[#285333]">
                Administrator
            </span>

        </header>

        {{-- Page Content --}}
        <main class="p-5 md:p-6">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-[#C5E3C3]
                            bg-[#EAF4E8] p-4 text-sm text-[#285333]">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="mb-5 rounded-xl border border-red-200
                            bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>

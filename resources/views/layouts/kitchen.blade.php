<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Bakso Kisaran</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#EAF4E8]">

    <!-- TOP BAR -->
    <header class="sticky top-0 z-50 border-b border-[#DCE9D9] bg-white shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

            <!-- LOGO / NAMA -->
            <div>
                <h1 class="text-xl font-bold tracking-tight text-[#285333]">
                    Bakso Kisaran
                </h1>
                <p class="text-xs font-medium text-[#66816A]">
                    Sistem Manajemen Dapur
                </p>
            </div>

            <!-- INFORMASI PENGGUNA -->
            <div class="flex items-center gap-3">

                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-[#285333]">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-[#78927A]">
                        Petugas Dapur
                    </p>
                </div>

                <!-- TOMBOL LOGOUT -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="rounded-xl bg-[#78AD78] px-4 py-2 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-[#568B5A] focus:outline-none focus:ring-2 focus:ring-[#78AD78] focus:ring-offset-2">
                        Keluar
                    </button>
                </form>

            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        <!-- NOTIFIKASI BERHASIL -->
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-[#C5E3C3] bg-[#F7FBF6] px-4 py-3 text-sm font-medium text-[#285333]">
                {{ session('success') }}
            </div>
        @endif

        <!-- NOTIFIKASI ERROR -->
        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
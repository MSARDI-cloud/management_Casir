
@extends('layouts.admin')

@section('title', 'Manajemen Menu')
@section('page-heading', 'Manajemen Menu')

@section('content')

{{-- Header Halaman --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">

    <div>
        <p class="text-sm font-semibold text-[#568B5A]">
            PENGELOLAAN PRODUK
        </p>

        <h1 class="mt-1 text-2xl font-bold text-[#285333]">
            Daftar Menu
        </h1>

        <p class="mt-1 text-sm text-[#66816A]">
            Kelola seluruh menu Warung Bakso Kisaran.
        </p>
    </div>

    <a href="{{ route('admin.menus.create') }}"
       class="inline-flex items-center rounded-xl bg-[#78AD78] px-5 py-3
              text-sm font-semibold text-white shadow-sm transition
              hover:bg-[#568B5A]">
        <span class="mr-2 text-lg">+</span>
        Tambah Menu
    </a>

</div>

{{-- Tabel Daftar Menu --}}
<div class="overflow-hidden rounded-2xl border border-[#DCE9D9] bg-white shadow-sm">

    {{-- Header Tabel --}}
    <div class="border-b border-[#DCE9D9] px-6 py-5">
        <h2 class="font-bold text-[#285333]">
            Data Menu
        </h2>

        <p class="mt-1 text-xs text-[#78927A]">
            Daftar seluruh menu yang terdaftar dalam sistem.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-[#EAF4E8] text-[#285333]">
                <tr>
                    <th class="whitespace-nowrap px-5 py-4 font-semibold">
                        No
                    </th>

                    <th class="whitespace-nowrap px-5 py-4 font-semibold">
                        Foto
                    </th>

                    <th class="whitespace-nowrap px-5 py-4 font-semibold">
                        Nama Menu
                    </th>

                    <th class="whitespace-nowrap px-5 py-4 font-semibold">
                        Kategori
                    </th>

                    <th class="whitespace-nowrap px-5 py-4 font-semibold">
                        Harga
                    </th>

                    <th class="whitespace-nowrap px-5 py-4 font-semibold">
                        Status
                    </th>

                    <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#DCE9D9]">

                @forelse($menus as $menu)

                <tr class="transition hover:bg-[#F7FBF6]">

                    {{-- Nomor --}}
                    <td class="whitespace-nowrap px-5 py-4 text-[#66816A]">
                        {{ $menus->firstItem() + $loop->index }}
                    </td>

                    {{-- Foto Menu --}}
                    <td class="px-5 py-4">

                        @if($menu->image)

                            <img
                                src="{{ asset('storage/'.$menu->image) }}"
                                class="h-14 w-14 rounded-xl border border-[#DCE9D9] object-cover"
                                alt="{{ $menu->name }}">

                        @else

                            <div class="flex h-14 w-14 items-center
                                        justify-center rounded-xl
                                        bg-[#EAF4E8] text-2xl">
                                🍜
                            </div>

                        @endif

                    </td>

                    {{-- Nama Menu --}}
                    <td class="whitespace-nowrap px-5 py-4">
                        <span class="font-semibold text-[#285333]">
                            {{ $menu->name }}
                        </span>
                    </td>

                    {{-- Kategori --}}
                    <td class="whitespace-nowrap px-5 py-4 text-[#66816A]">
                        {{ $menu->category->name }}
                    </td>

                    {{-- Harga --}}
                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#285333]">
                        Rp{{ number_format($menu->price, 0, ',', '.') }}
                    </td>

                    {{-- Status --}}
                    <td class="whitespace-nowrap px-5 py-4">

                        @if($menu->is_available)

                            <span class="inline-flex items-center rounded-full
                                         bg-[#C5E3C3] px-3 py-1.5
                                         text-xs font-semibold text-[#285333]">
                                <span class="mr-2 h-2 w-2 rounded-full bg-[#568B5A]"></span>
                                Tersedia
                            </span>

                        @else

                            <span class="inline-flex items-center rounded-full
                                         bg-red-50 px-3 py-1.5
                                         text-xs font-semibold text-red-600">
                                <span class="mr-2 h-2 w-2 rounded-full bg-red-500"></span>
                                Tidak tersedia
                            </span>

                        @endif

                    </td>

                    {{-- Aksi --}}
                    <td class="px-5 py-4">

                        <div class="flex items-center justify-center gap-2">

                            <a href="{{ route('admin.menus.edit', $menu) }}"
                               class="rounded-lg border border-[#C5E3C3]
                                      bg-[#EAF4E8] px-3 py-2
                                      text-xs font-semibold text-[#285333]
                                      transition hover:bg-[#C5E3C3]">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.menus.destroy', $menu) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-red-50 px-3 py-2
                                           text-xs font-semibold text-red-600
                                           transition hover:bg-red-100">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="px-5 py-12 text-center">

                        <div class="text-4xl">
                            🍜
                        </div>

                        <p class="mt-3 font-semibold text-[#285333]">
                            Belum Ada Menu
                        </p>

                        <p class="mt-1 text-sm text-[#78927A]">
                            Silakan tambahkan menu untuk mulai mengelola produk.
                        </p>

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="border-t border-[#DCE9D9] bg-white p-4">
        {{ $menus->links() }}
    </div>

</div>

@endsection

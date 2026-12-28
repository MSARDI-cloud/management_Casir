
@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('page-heading', 'Manajemen Kategori')

@section('content')

<div class="space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="text-sm font-semibold text-[#568B5A]">
                PENGELOLAAN KATEGORI
            </p>

            <h1 class="mt-1 text-2xl font-bold text-[#285333]">
                Manajemen Kategori
            </h1>

            <p class="mt-1 text-sm text-[#66816A]">
                Kelola kategori menu Warung Bakso Kisaran.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center justify-center rounded-xl
                  bg-[#78AD78] px-5 py-3 text-sm font-semibold
                  text-white transition hover:bg-[#568B5A]">
            <span class="mr-2 text-lg">+</span>
            Tambah Kategori
        </a>

    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="rounded-xl border border-[#C5E3C3] bg-[#EAF4E8] p-4 text-sm text-[#285333]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Kategori --}}
    <div class="overflow-hidden rounded-2xl border border-[#DCE9D9] bg-white shadow-sm">

        {{-- Judul Tabel --}}
        <div class="border-b border-[#DCE9D9] px-6 py-5">
            <h2 class="font-bold text-[#285333]">
                Data Kategori
            </h2>

            <p class="mt-1 text-xs text-[#78927A]">
                Daftar kategori yang terdaftar dalam sistem.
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
                            Nama Kategori
                        </th>

                        <th class="whitespace-nowrap px-5 py-4 font-semibold">
                            Deskripsi
                        </th>

                        <th class="whitespace-nowrap px-5 py-4 font-semibold">
                            Jumlah Menu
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

                    @forelse($categories as $category)

                        <tr class="transition hover:bg-[#F7FBF6]">

                            {{-- Nomor --}}
                            <td class="whitespace-nowrap px-5 py-4 text-[#66816A]">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            {{-- Nama --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-semibold text-[#285333]">
                                    {{ $category->name }}
                                </span>
                            </td>

                            {{-- Deskripsi --}}
                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $category->description ?? '-' }}
                            </td>

                            {{-- Jumlah Menu --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full bg-[#EAF4E8]
                                             px-3 py-1.5 text-xs font-semibold
                                             text-[#285333]">
                                    {{ $category->menus_count }} Menu
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                @if($category->is_active)

                                    <span class="inline-flex items-center rounded-full
                                                 bg-[#C5E3C3] px-3 py-1.5
                                                 text-xs font-semibold text-[#285333]">
                                        <span class="mr-2 h-2 w-2 rounded-full bg-[#568B5A]"></span>
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex items-center rounded-full
                                                 bg-red-50 px-3 py-1.5
                                                 text-xs font-semibold text-red-600">
                                        <span class="mr-2 h-2 w-2 rounded-full bg-red-500"></span>
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                            {{-- Aksi --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="rounded-lg border border-[#C5E3C3]
                                              bg-[#EAF4E8] px-3 py-2
                                              text-xs font-semibold text-[#285333]
                                              transition hover:bg-[#C5E3C3]">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
                            <td colspan="6" class="px-5 py-12 text-center">

                                <div class="text-4xl">
                                    📂
                                </div>

                                <p class="mt-3 font-semibold text-[#285333]">
                                    Belum Ada Kategori
                                </p>

                                <p class="mt-1 text-sm text-[#78927A]">
                                    Silakan tambahkan kategori untuk mengelompokkan menu.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="border-t border-[#DCE9D9] bg-white p-5">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection

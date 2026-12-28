
@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page-heading', 'Tambah Menu')

@section('content')

<div class="mx-auto max-w-3xl">

    {{-- Header --}}
    <div class="mb-6">
        <p class="text-sm font-semibold text-[#568B5A]">
            PENGELOLAAN PRODUK
        </p>

        <h1 class="mt-1 text-2xl font-bold text-[#285333]">
            Tambah Menu Baru
        </h1>

        <p class="mt-1 text-sm text-[#66816A]">
            Masukkan informasi menu yang ingin ditambahkan.
        </p>
    </div>

    {{-- Form Tambah Menu --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-[#DCE9D9] pb-4">
            <h2 class="font-bold text-[#285333]">
                Informasi Menu
            </h2>

            <p class="mt-1 text-xs text-[#78927A]">
                Lengkapi seluruh informasi menu di bawah ini.
            </p>
        </div>

        {{-- Pesan Validasi --}}
        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">
                    Terdapat kesalahan pada formulir:
                </p>

                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.menus.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- Nama Menu --}}
            <div class="mb-5">
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Nama Menu
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Bakso Urat"
                    class="w-full rounded-xl border border-[#DCE9D9] bg-white
                           p-3 text-sm text-[#285333] outline-none transition
                           placeholder:text-[#A0B5A0]
                           focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]"
                    required>
            </div>

            {{-- Kategori --}}
            <div class="mb-5">
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Kategori
                </label>

                <select
                    name="category_id"
                    class="w-full rounded-xl border border-[#DCE9D9] bg-white
                           p-3 text-sm text-[#285333] outline-none transition
                           focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]"
                    required>

                    <option value="">Pilih kategori</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Harga --}}
            <div class="mb-5">
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Harga
                </label>

                <div class="flex overflow-hidden rounded-xl border border-[#DCE9D9] focus-within:border-[#78AD78] focus-within:ring-2 focus-within:ring-[#C5E3C3]">
                    <span class="flex items-center border-r border-[#DCE9D9] bg-[#EAF4E8] px-4 text-sm font-semibold text-[#568B5A]">
                        Rp
                    </span>

                    <input
                        type="number"
                        name="price"
                        value="{{ old('price') }}"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 15000"
                        class="w-full border-0 p-3 text-sm text-[#285333] outline-none focus:ring-0"
                        required>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-5">
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Deskripsi
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Masukkan deskripsi menu..."
                    class="w-full rounded-xl border border-[#DCE9D9] bg-white
                           p-3 text-sm text-[#285333] outline-none transition
                           placeholder:text-[#A0B5A0]
                           focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]">{{ old('description') }}</textarea>
            </div>

            {{-- Foto Menu --}}
            <div class="mb-5">
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Foto Menu
                </label>

                <div class="rounded-xl border border-dashed border-[#78AD78] bg-[#F7FBF6] p-5">
                    <input
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="w-full text-sm text-[#66816A]
                               file:mr-4 file:rounded-lg file:border-0
                               file:bg-[#C5E3C3] file:px-4 file:py-2
                               file:text-sm file:font-semibold
                               file:text-[#285333]
                               hover:file:bg-[#78AD78] hover:file:text-white">

                    <p class="mt-3 text-xs text-[#78927A]">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>
                </div>
            </div>

            {{-- Status Menu --}}
            <div class="mb-7">
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Status Menu
                </label>

                <select
                    name="is_available"
                    class="w-full rounded-xl border border-[#DCE9D9] bg-white
                           p-3 text-sm text-[#285333] outline-none transition
                           focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]"
                    required>

                    <option value="1"
                        @selected(old('is_available', '1') == '1')>
                        Tersedia
                    </option>

                    <option value="0"
                        @selected(old('is_available') === '0')>
                        Tidak tersedia
                    </option>

                </select>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-wrap gap-3 border-t border-[#DCE9D9] pt-5">

                <button
                    type="submit"
                    class="rounded-xl bg-[#78AD78] px-6 py-3
                           text-sm font-semibold text-white
                           transition hover:bg-[#568B5A]">
                    Simpan Menu
                </button>

                <a href="{{ route('admin.menus.index') }}"
                   class="rounded-xl border border-[#DCE9D9] bg-white
                          px-6 py-3 text-sm font-semibold text-[#285333]
                          transition hover:bg-[#EAF4E8]">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

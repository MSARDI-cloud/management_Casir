
@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-heading', 'Edit Kategori')

@section('content')

<div class="mx-auto max-w-3xl">

    {{-- Header --}}
    <div class="mb-6">
        <p class="text-sm font-semibold text-[#568B5A]">
            PENGELOLAAN KATEGORI
        </p>

        <h1 class="mt-1 text-2xl font-bold text-[#285333]">
            Edit Kategori
        </h1>

        <p class="mt-1 text-sm text-[#66816A]">
            Perbarui informasi kategori menu yang sudah terdaftar.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-[#DCE9D9] pb-4">
            <h2 class="font-bold text-[#285333]">
                Informasi Kategori
            </h2>

            <p class="mt-1 text-xs text-[#78927A]">
                Ubah informasi kategori sesuai kebutuhan.
            </p>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Nama Kategori --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    placeholder="Masukkan nama kategori"
                    class="w-full rounded-xl border border-[#DCE9D9] bg-white
                           px-4 py-3 text-sm text-[#285333] outline-none transition
                           placeholder:text-[#A0B5A0]
                           focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]">

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Deskripsi Kategori
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Masukkan deskripsi kategori..."
                    class="w-full rounded-xl border border-[#DCE9D9] bg-white
                           px-4 py-3 text-sm text-[#285333] outline-none transition
                           placeholder:text-[#A0B5A0]
                           focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]">{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-3 block text-sm font-semibold text-[#285333]">
                    Status Kategori
                </label>

                <div class="rounded-xl border border-[#DCE9D9] bg-[#F7FBF6] p-4">

                    <input type="hidden" name="is_active" value="0">

                    <label class="flex cursor-pointer items-center gap-3">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $category->is_active) == '1')
                            class="h-5 w-5 rounded border-[#DCE9D9]
                                   text-[#568B5A] focus:ring-[#78AD78]">

                        <span class="text-sm font-medium text-[#285333]">
                            Aktif
                        </span>

                    </label>

                    <p class="ml-8 mt-1 text-xs text-[#78927A]">
                        Aktifkan kategori agar dapat digunakan dalam pengelolaan menu.
                    </p>

                </div>

                @error('is_active')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#DCE9D9] pt-5">

                <a href="{{ route('admin.categories.index') }}"
                   class="rounded-xl border border-[#DCE9D9] bg-white
                          px-5 py-3 text-sm font-semibold text-[#285333]
                          transition hover:bg-[#EAF4E8]">
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-[#78AD78] px-6 py-3
                           text-sm font-semibold text-white
                           transition hover:bg-[#568B5A]">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

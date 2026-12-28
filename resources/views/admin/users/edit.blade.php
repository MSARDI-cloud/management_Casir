
@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-[#285333]">
            Edit Pengguna
        </h1>
        <p class="text-sm text-[#78927A] mt-1">
            Perbarui informasi akun pengguna.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-[#DCE9D9] p-6">

        <div class="mb-6 pb-4 border-b border-[#DCE9D9]">
            <h2 class="font-semibold text-[#285333]">
                Informasi Akun Pengguna
            </h2>
            <p class="text-sm text-[#78927A] mt-1">
                Perubahan informasi akan diterapkan setelah disimpan.
            </p>
        </div>

        <form action="{{ route('admin.users.update', $user) }}"
              method="POST" class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-semibold text-[#285333] mb-2">
                    Nama Lengkap
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       class="w-full border border-[#DCE9D9] rounded-xl px-4 py-3 text-gray-700 focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition">

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-semibold text-[#285333] mb-2">
                    Email
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full border border-[#DCE9D9] rounded-xl px-4 py-3 text-gray-700 focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition">

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-sm font-semibold text-[#285333] mb-2">
                    Hak Akses Pengguna
                </label>

                <select name="role"
                        class="w-full border border-[#DCE9D9] rounded-xl px-4 py-3 text-gray-700 bg-white focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition">

                    <option value="admin"
                        {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="kasir"
                        {{ old('role', $user->role) == 'kasir' ? 'selected' : '' }}>
                        Kasir
                    </option>

                    <option value="dapur"
                        {{ old('role', $user->role) == 'dapur' ? 'selected' : '' }}>
                        Petugas Dapur
                    </option>

                </select>

                @error('role')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-semibold text-[#285333] mb-2">
                    Password Baru (Opsional)
                </label>

                <input type="password"
                       name="password"
                       placeholder="Kosongkan jika tidak ingin mengubah password"
                       class="w-full border border-[#DCE9D9] rounded-xl px-4 py-3 text-gray-700 focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition">

                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-semibold text-[#285333] mb-2">
                    Konfirmasi Password Baru
                </label>

                <input type="password"
                       name="password_confirmation"
                       placeholder="Ulangi password baru"
                       class="w-full border border-[#DCE9D9] rounded-xl px-4 py-3 text-gray-700 focus:ring-2 focus:ring-[#78AD78] focus:border-[#78AD78] focus:outline-none transition">
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-5 border-t border-[#DCE9D9]">

                <a href="{{ route('admin.users.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-[#DCE9D9] text-[#66816A] hover:bg-[#F7FBF6] font-medium transition">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#78AD78] text-white hover:bg-[#568B5A] font-semibold shadow-sm transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>
</div>
@endsection

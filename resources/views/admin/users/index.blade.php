
@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">

    {{-- Header halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#285333]">
                Manajemen Pengguna
            </h1>
            <p class="text-sm text-[#78927A] mt-1">
                Kelola akun Admin, Kasir, dan Petugas Dapur Bakso Kisaran.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center justify-center bg-[#78AD78] hover:bg-[#568B5A] text-white px-5 py-2.5 rounded-xl font-semibold shadow-sm transition">
            + Tambah Pengguna
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-[#EAF4E8] border border-[#C5E3C3] text-[#285333] p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel pengguna --}}
    <div class="bg-white rounded-2xl shadow-sm border border-[#DCE9D9] overflow-hidden">

        <div class="p-5 border-b border-[#DCE9D9]">
            <h2 class="font-semibold text-[#285333]">Daftar Pengguna</h2>
            <p class="text-sm text-[#78927A] mt-1">
                Informasi akun dan hak akses pengguna sistem.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-[#F7FBF6] text-[#66816A]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">Nama Pengguna</th>
                        <th class="px-5 py-4 font-semibold">Email</th>
                        <th class="px-5 py-4 font-semibold">Role</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Dibuat</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse($users as $user)

                        <tr class="hover:bg-[#F7FBF6] transition">

                            <td class="px-5 py-4 text-[#78927A]">
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                {{ $user->name }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $user->email }}
                            </td>

                            <td class="px-5 py-4">
                                @if($user->role === 'admin')
                                    <span class="inline-flex px-3 py-1 rounded-full bg-[#C5E3C3] text-[#285333] text-xs font-semibold">
                                        Admin
                                    </span>
                                @elseif($user->role === 'kasir')
                                    <span class="inline-flex px-3 py-1 rounded-full bg-[#EAF4E8] text-[#568B5A] text-xs font-semibold">
                                        Kasir
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-full bg-[#F7FBF6] text-[#66816A] text-xs font-semibold">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $user->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="bg-[#EAF4E8] text-[#285333] px-3 py-2 rounded-lg hover:bg-[#C5E3C3] font-medium transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-50 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100 font-medium transition">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-12 text-[#78927A]">
                                <div class="space-y-2">
                                    <p class="font-semibold">Belum ada pengguna terdaftar.</p>
                                    <p class="text-xs">Silakan tambahkan pengguna baru.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5 border-t border-[#DCE9D9]">
            {{ $users->links() }}
        </div>

    </div>

</div>
@endsection

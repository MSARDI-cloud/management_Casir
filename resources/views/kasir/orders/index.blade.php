```blade
@extends('layouts.kasir')

@section('title', 'Daftar Pesanan')
@section('page-heading', 'Daftar Pesanan')

@section('content')

<div class="space-y-6">

    {{-- Judul --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#285333]">
                Daftar Pesanan
            </h1>
            <p class="mt-1 text-sm text-[#66816A]">
                Kelola dan pantau seluruh pesanan pelanggan.
            </p>
        </div>

        <a href="{{ route('kasir.orders.create') }}"
           class="rounded-xl bg-[#78AD78] px-5 py-3 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-[#568B5A]">
            + Buat Pesanan
        </a>
    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-2xl border border-[#DCE9D9] bg-white p-5 shadow-sm">

        <form action="{{ route('kasir.orders.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Cari Pesanan
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Nomor pesanan atau nama pelanggan..."
                    class="w-full rounded-xl border border-[#DCE9D9] px-4 py-2.5 text-sm text-[#285333] outline-none transition placeholder:text-[#9AAF9B] focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Filter Status
                </label>

                <select
                    name="status"
                    class="w-full rounded-xl border border-[#DCE9D9] bg-white px-4 py-2.5 text-sm text-[#285333] outline-none transition focus:border-[#78AD78] focus:ring-2 focus:ring-[#C5E3C3]">

                    <option value="">Semua Status</option>
                    <option value="dipesan" @selected($status === 'dipesan')>Dipesan</option>
                    <option value="diproses" @selected($status === 'diproses')>Diproses</option>
                    <option value="siap_disajikan" @selected($status === 'siap_disajikan')>Siap Disajikan</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>

                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-3">

                <button type="submit"
                    class="rounded-xl bg-[#78AD78] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#568B5A]">
                    Cari
                </button>

                <a href="{{ route('kasir.orders.index') }}"
                   class="rounded-xl border border-[#DCE9D9] px-5 py-2.5 text-sm font-semibold text-[#66816A] transition hover:bg-[#F7FBF6]">
                    Reset
                </a>

            </div>

        </form>

    </div>

    {{-- Tabel Pesanan --}}
    <div class="overflow-hidden rounded-2xl border border-[#DCE9D9] bg-white shadow-sm">

        <div class="border-b border-[#DCE9D9] p-5">
            <h2 class="font-bold text-[#285333]">
                Data Pesanan
            </h2>
            <p class="mt-1 text-sm text-[#78927A]">
                Menampilkan {{ $orders->count() }} dari
                {{ $orders->total() }} pesanan.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F7FBF6] text-xs uppercase text-[#66816A]">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Pesanan</th>
                        <th class="px-5 py-4">Pelanggan</th>
                        <th class="px-5 py-4">Jenis Pesanan</th>
                        <th class="px-5 py-4">Meja</th>
                        <th class="px-5 py-4">Kasir</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#DCE9D9]">

                    @forelse ($orders as $index => $order)

                        <tr class="transition hover:bg-[#F7FBF6]">

                            <td class="px-5 py-4 text-[#78927A]">
                                {{ $orders->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#285333]">
                                {{ $order->order_number }}
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $order->customer_name }}
                            </td>

                            {{-- Jenis Pesanan --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($order->order_type === 'take_away')
                                    <span class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-semibold text-[#285333]">
                                        Take Away
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-semibold text-[#568B5A]">
                                        Dine In
                                    </span>
                                @endif
                            </td>

                            {{-- Nomor Meja --}}
                            <td class="px-5 py-4 text-[#66816A]">
                                @if ($order->order_type === 'take_away')
                                    <span class="text-[#9AAF9B]">-</span>
                                @else
                                    {{ $order->table_number ?? '-' }}
                                @endif
                            </td>

                            <td class="px-5 py-4 text-[#66816A]">
                                {{ $order->user->name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-[#66816A]">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#285333]">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            {{-- Status Pesanan --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                @if ($order->status === 'dipesan')
                                    <span class="rounded-full bg-[#EAF4E8] px-3 py-1 text-xs font-semibold text-[#568B5A]">
                                        Dipesan
                                    </span>

                                @elseif ($order->status === 'diproses')
                                    <span class="rounded-full bg-[#C5E3C3] px-3 py-1 text-xs font-semibold text-[#285333]">
                                        Diproses
                                    </span>

                                @elseif ($order->status === 'siap_disajikan')
                                    <span class="rounded-full bg-[#78AD78] px-3 py-1 text-xs font-semibold text-white">
                                        Siap Disajikan
                                    </span>

                                @elseif ($order->status === 'selesai')
                                    <span class="rounded-full bg-[#285333] px-3 py-1 text-xs font-semibold text-white">
                                        Selesai
                                    </span>

                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        {{ $order->status }}
                                    </span>
                                @endif

                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('kasir.orders.show', $order->id) }}"
                                   class="inline-block rounded-lg bg-[#78AD78] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#568B5A]">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="px-5 py-12 text-center">
                                <p class="font-semibold text-[#285333]">
                                    Belum ada pesanan ditemukan.
                                </p>
                                <p class="mt-1 text-sm text-[#78927A]">
                                    Coba ubah kata pencarian atau filter status.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="border-t border-[#DCE9D9] p-5">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection
```
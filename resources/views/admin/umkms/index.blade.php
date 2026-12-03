@extends('layouts.admin')

@section('title', 'Kelola UMKM - daBorneo')
@section('page-heading', 'Kelola UMKM')

@section('content')

    <!-- Header -->
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Daftar UMKM
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola seluruh usaha yang terdaftar di daBorneo.
            </p>
        </div>

        <!-- Tombol Tambah UMKM & Navigasi -->
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.umkms.create') }}"
                class="bg-[#244B36] text-white px-5 py-3 rounded-lg text-sm font-semibold hover:bg-green-900 transition flex items-center gap-2">
                <span>+ Tambah UMKM</span>
            </a>

            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-2 px-4 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-medium">
                <span>⌂</span>
                <span>Dashboard</span>
            </a>
        </div>

    </div>

    <!-- Notifications -->
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-5 py-4 mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-5 py-4 mb-6 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">

        <form action="{{ route('admin.umkms.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama UMKM..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]">

            <button type="submit" class="bg-[#244B36] text-white px-6 py-3 rounded-lg text-sm font-semibold">
                Cari UMKM
            </button>

            @if (request('search'))
                <a href="{{ route('admin.umkms.index') }}"
                    class="border border-gray-300 text-gray-600 px-5 py-3 rounded-lg text-sm text-center">
                    Reset
                </a>
            @endif

        </form>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">
                Semua UMKM
            </h3>

            <span class="text-sm text-gray-500">
                {{ $umkms->total() }} usaha
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Nama Usaha</th>
                        <th class="px-6 py-4">Kontak</th>
                        <th class="px-6 py-4">Jumlah Produk</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($umkms as $umkm)
                        <tr class="hover:bg-gray-50">

                            <!-- Nama usaha -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    @if ($umkm->logo_path)
                                        <img src="{{ asset($umkm->logo_path) }}" alt="{{ $umkm->name }}"
                                            class="w-12 h-12 rounded-lg object-contain bg-gray-50 border border-gray-100">
                                    @else
                                        <div
                                            class="w-12 h-12 rounded-lg bg-[#244B36]/10 text-[#244B36] flex items-center justify-center font-bold text-lg">
                                            {{ strtoupper(substr($umkm->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $umkm->name }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $umkm->slug }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <!-- Kontak -->
                            <td class="px-6 py-4 text-gray-600">
                                <p>{{ $umkm->phone ?: '-' }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    WA: {{ $umkm->whatsapp ?: '-' }}
                                </p>
                            </td>

                            <!-- Produk -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $umkm->products_count }} produk
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if ($umkm->is_active)
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('admin.umkms.edit', $umkm->id) }}"
                                    class="text-blue-600 hover:text-blue-800 font-medium">
                                    Edit
                                </a>

                                <span class="text-gray-300 mx-2">|</span>

                                <form action="{{ route('admin.umkms.destroy', $umkm->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus UMKM ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                        Hapus
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="text-gray-500 font-medium">
                                    Belum ada UMKM terdaftar.
                                </p>

                                <p class="text-gray-400 text-xs mt-1">
                                    Silakan tambahkan UMKM terlebih dahulu.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($umkms->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $umkms->links() }}
            </div>
        @endif

    </div>

@endsection

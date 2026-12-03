@extends('layouts.admin')

@section('title', 'Kelola Produk - daBorneo')
@section('page-heading', 'Kelola Produk')

@section('content')

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Daftar Produk
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola seluruh produk UMKM yang terdaftar di daBorneo.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-[#244B36] text-white px-5 py-3 rounded-lg text-sm font-semibold hover:bg-[#193927] transition">
            <span class="text-lg">+</span>
            Tambah Produk
        </a>

    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-5 py-4 mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">

        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]">

            <button type="submit"
                class="bg-[#244B36] text-white px-6 py-3 rounded-lg text-sm font-semibold hover:bg-[#193927]">
                Cari Produk
            </button>

            @if (request('search'))
                <a href="{{ route('admin.products.index') }}"
                    class="border border-gray-300 text-gray-600 px-5 py-3 rounded-lg text-sm text-center hover:bg-gray-50">
                    Reset
                </a>
            @endif

        </form>

    </div>


    <!-- Product Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">
                Semua Produk
            </h3>

            <span class="text-sm text-gray-500">
                {{ $products->total() }} produk
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">UMKM</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50 transition">

                            <!-- Product -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/80x80?text=No+Image' }}"
                                        alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover bg-gray-100">

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $product->name }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $product->slug }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <!-- UMKM -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $product->umkm->name ?? '-' }}
                            </td>

                            <!-- Category -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $product->category->name ?? '-' }}
                            </td>

                            <!-- Price -->
                            <td class="px-6 py-4 font-medium text-gray-800">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <!-- Stock -->
                            <td class="px-6 py-4 text-gray-600">
                                {{ $product->stock }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if ($product->status === 'published')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Published
                                    </span>
                                @elseif($product->status === 'draft')
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                        Draft
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                        Archived
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                    class="text-blue-600 hover:text-blue-800 font-medium">
                                    Edit
                                </a>

                                <span class="text-gray-300 mx-2">|</span>

                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                    class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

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
                            <td colspan="7" class="px-6 py-12 text-center">

                                <p class="text-gray-500 font-medium">
                                    Belum ada produk.
                                </p>

                                <p class="text-gray-400 text-xs mt-1">
                                    Produk yang ditambahkan akan muncul di sini.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        @if ($products->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $products->links() }}
            </div>
        @endif

    </div>

@endsection

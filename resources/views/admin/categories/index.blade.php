
@extends('layouts.admin')

@section('title', 'Kelola Kategori - daBorneo')
@section('page-heading', 'Kelola Kategori')

@section('content')

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Daftar Kategori
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola kategori produk yang tersedia di daBorneo.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#244B36] text-white px-5 py-3 rounded-lg text-sm font-semibold hover:bg-[#193927]">

            <span class="text-lg">+</span>
            Tambah Kategori

        </a>

    </div>

    <!-- Notification -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-5 py-4 mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">

        <form action="{{ route('admin.categories.index') }}"
              method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kategori..."
                class="flex-1 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
            >

            <button type="submit"
                class="bg-[#244B36] text-white px-6 py-3 rounded-lg text-sm font-semibold">
                Cari Kategori
            </button>

            @if(request('search'))
                <a href="{{ route('admin.categories.index') }}"
                   class="border border-gray-300 text-gray-600 px-5 py-3 rounded-lg text-sm text-center">
                    Reset
                </a>
            @endif

        </form>

    </div>

    <!-- Category Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">
                Semua Kategori
            </h3>

            <span class="text-sm text-gray-500">
                {{ $categories->total() }} kategori
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Nama Kategori</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">Jumlah Produk</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($categories as $category)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $category->name }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $category->slug }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-gray-600 max-w-xs">
                                {{ $category->description ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $category->products_count }} produk
                            </td>

                            <td class="px-6 py-4">
                                @if($category->is_active)
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Edit
                                </a>

                                <span class="text-gray-300 mx-2">|</span>

                                <form
                                    action="{{ route('admin.categories.destroy', $category->id) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini? Produk terkait akan menjadi tanpa kategori.')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-medium">
                                        Hapus
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="text-gray-500 font-medium">
                                    Belum ada kategori.
                                </p>

                                <p class="text-gray-400 text-xs mt-1">
                                    Silakan tambahkan kategori terlebih dahulu.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($categories->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $categories->links() }}
            </div>
        @endif

    </div>

@endsection

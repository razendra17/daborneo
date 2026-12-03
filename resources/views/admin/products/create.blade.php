
@extends('layouts.admin')

@section('title', 'Tambah Produk - daBorneo')
@section('page-heading', 'Tambah Produk')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-7">
        <a href="{{ route('admin.products.index') }}"
           class="text-sm text-gray-500 hover:text-[#244B36]">
            ← Kembali ke daftar produk
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-4">
            Tambah Produk Baru
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Masukkan informasi produk UMKM yang ingin ditampilkan.
        </p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.products.store') }}"
          method="POST"
          class="bg-white rounded-xl border border-gray-200 p-6 md:p-8">

        @csrf

        <!-- Error Validation -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
                <p class="font-semibold mb-2">
                    Ada data yang perlu diperbaiki:
                </p>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-6">

            <!-- Nama Produk -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Produk <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Amplang Ikan"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                >
            </div>

            <!-- UMKM dan Kategori -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Pemilik UMKM <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="umkm_id"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                    >
                        <option value="">Pilih UMKM</option>

                        @foreach($umkms as $umkm)
                            <option value="{{ $umkm->id }}"
                                {{ old('umkm_id') == $umkm->id ? 'selected' : '' }}>
                                {{ $umkm->name }}
                            </option>
                        @endforeach
                    </select>

                    @if($umkms->isEmpty())
                        <p class="text-xs text-red-500 mt-2">
                            Belum ada UMKM. Tambahkan UMKM terlebih dahulu.
                        </p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Kategori
                    </label>

                    <select
                        name="category_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                    >
                        <option value="">Tanpa Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi Produk
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Jelaskan detail produk..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                >{{ old('description') }}</textarea>
            </div>

            <!-- Harga dan Stok -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Harga (Rp) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="price"
                        value="{{ old('price', 0) }}"
                        min="0"
                        step="1"
                        required
                        placeholder="25000"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Stok <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="stock"
                        value="{{ old('stock', 0) }}"
                        min="0"
                        required
                        placeholder="100"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                    >
                </div>

            </div>

            <!-- Gambar -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Path Gambar Produk
                </label>

                <input
                    type="text"
                    name="image"
                    value="{{ old('image') }}"
                    placeholder="images/products/amplang.jpg"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                >

                <p class="text-xs text-gray-400 mt-2">
                    Simpan gambar secara manual di public/images/products/.
                    Masukkan path relatif dari folder public.
                </p>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Status Publikasi <span class="text-red-500">*</span>
                </label>

                <select
                    name="status"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#244B36]"
                >
                    <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                        Published
                    </option>

                    <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>
                        Archived
                    </option>
                </select>

                <p class="text-xs text-gray-400 mt-2">
                    Hanya produk dengan status Published yang ditampilkan di halaman utama.
                </p>
            </div>

        </div>

        <!-- Buttons -->
        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-9 pt-6 border-t border-gray-100">

            <a href="{{ route('admin.products.index') }}"
               class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 text-sm font-semibold text-center hover:bg-gray-50">
                Batal
            </a>

            <button
                type="submit"
                class="px-6 py-3 rounded-lg bg-[#244B36] text-white text-sm font-semibold hover:bg-[#193927]">
                Simpan Produk
            </button>

        </div>

    </form>

</div>

@endsection

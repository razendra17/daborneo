
@extends('layouts.admin')

@section('title', 'Edit Produk - daBorneo')
@section('page-heading', 'Edit Produk')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-7">
        <a href="{{ route('admin.products.index') }}"
           class="text-sm text-gray-500 hover:text-[#244B36]">
            ← Kembali ke daftar produk
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-4">
            Edit Produk
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi produk {{ $product->name }}.
        </p>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          class="bg-white rounded-xl border border-gray-200 p-6 md:p-8">

        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
                <p class="font-semibold mb-2">Periksa kembali data berikut:</p>

                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-6">

            <!-- Nama -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Produk *
                </label>

                <input type="text" name="name"
                    value="{{ old('name', $product->name) }}"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-[#244B36] focus:outline-none">
            </div>

            <!-- UMKM dan kategori -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Pemilik UMKM *
                    </label>

                    <select name="umkm_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white">

                        @foreach($umkms as $umkm)
                            <option value="{{ $umkm->id }}"
                                {{ old('umkm_id', $product->umkm_id) == $umkm->id ? 'selected' : '' }}>
                                {{ $umkm->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Kategori
                    </label>

                    <select name="category_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white">

                        <option value="">Tanpa Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Deskripsi
                </label>

                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-[#244B36] focus:outline-none">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Harga dan stok -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Harga (Rp) *
                    </label>

                    <input type="number" name="price"
                        value="{{ old('price', $product->price) }}"
                        min="0" step="1" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Stok *
                    </label>

                    <input type="number" name="stock"
                        value="{{ old('stock', $product->stock) }}"
                        min="0" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">
                </div>

            </div>

            <!-- Gambar -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Path Gambar
                </label>

                @if($product->image)
                    <img src="{{ asset($product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-32 h-32 object-cover rounded-lg mb-3">
                @endif

                <input type="text" name="image"
                    value="{{ old('image', $product->image) }}"
                    placeholder="images/products/amplang.jpg"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">

                <p class="text-xs text-gray-400 mt-2">
                    Masukkan path relatif dari folder public.
                </p>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Status *
                </label>

                <select name="status" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white">

                    <option value="draft"
                        {{ old('status', $product->status) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="published"
                        {{ old('status', $product->status) == 'published' ? 'selected' : '' }}>
                        Published
                    </option>

                    <option value="archived"
                        {{ old('status', $product->status) == 'archived' ? 'selected' : '' }}>
                        Archived
                    </option>

                </select>
            </div>

        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-9 pt-6 border-t border-gray-100">

            <a href="{{ route('admin.products.index') }}"
               class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 text-sm font-semibold text-center">
                Batal
            </a>

            <button type="submit"
                class="px-6 py-3 rounded-lg bg-[#244B36] text-white text-sm font-semibold hover:bg-[#193927]">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection

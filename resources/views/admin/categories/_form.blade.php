
@php
    $editing = isset($category);
@endphp

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
        <p class="font-semibold mb-2">Periksa kembali data berikut:</p>

        <ul class="list-disc pl-5 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-6">

    <!-- Nama kategori -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Nama Kategori *
        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $category->name ?? '') }}"
            placeholder="Contoh: Kuliner"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
        >
    </div>

    <!-- Deskripsi -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Deskripsi Kategori
        </label>

        <textarea
            name="description"
            rows="4"
            placeholder="Jelaskan kategori ini..."
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
        >{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <!-- Status -->
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Status Kategori *
        </label>

        <select
            name="is_active"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white"
        >
            <option value="1"
                {{ (string) old('is_active', $category->is_active ?? '1') === '1' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="0"
                {{ (string) old('is_active', $category->is_active ?? '1') === '0' ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>

        <p class="text-xs text-gray-400 mt-2">
            Kategori nonaktif tidak akan ditampilkan sebagai pilihan kategori di halaman utama.
        </p>
    </div>

</div>

<!-- Buttons -->
<div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-9 pt-6 border-t border-gray-100">

    <a href="{{ route('admin.categories.index') }}"
       class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 text-sm font-semibold text-center">
        Batal
    </a>

    <button
        type="submit"
        class="px-6 py-3 rounded-lg bg-[#244B36] text-white text-sm font-semibold hover:bg-[#193927]"
    >
        {{ $editing ? 'Simpan Perubahan' : 'Simpan Kategori' }}
    </button>

</div>

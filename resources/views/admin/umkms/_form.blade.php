
@php
    $editing = isset($umkm);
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

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Nama Usaha *
        </label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $umkm->name ?? '') }}"
            placeholder="Contoh: Amplang Borneo"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
        >
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Deskripsi Usaha
        </label>
        <textarea
            name="description"
            rows="4"
            placeholder="Ceritakan tentang usaha ini..."
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
        >{{ old('description', $umkm->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Alamat Usaha
        </label>
        <textarea
            name="address"
            rows="3"
            placeholder="Alamat lengkap usaha..."
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#244B36]"
        >{{ old('address', $umkm->address ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Nomor Telepon
            </label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone', $umkm->phone ?? '') }}"
                placeholder="081234567890"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm"
            >
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Nomor WhatsApp
            </label>
            <input
                type="text"
                name="whatsapp"
                value="{{ old('whatsapp', $umkm->whatsapp ?? '') }}"
                placeholder="6281234567890"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm"
            >
            <p class="text-xs text-gray-400 mt-2">
                Gunakan format internasional tanpa tanda +, misalnya 6281234567890.
            </p>
        </div>

    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Path Logo Usaha
        </label>

        @if($editing && $umkm->logo_path)
            <img
                src="{{ asset($umkm->logo_path) }}"
                alt="Logo {{ $umkm->name }}"
                class="w-20 h-20 object-contain rounded-lg border border-gray-200 p-2 mb-3"
            >
        @endif

        <input
            type="text"
            name="logo_path"
            value="{{ old('logo_path', $umkm->logo_path ?? '') }}"
            placeholder="images/umkms/logo-amplang.jpg"
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm"
        >

        <p class="text-xs text-gray-400 mt-2">
            Simpan logo secara manual di folder public, lalu masukkan path relatifnya.
        </p>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Status Usaha *
        </label>

        <select
            name="is_active"
            required
            class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white"
        >
            <option value="1"
                {{ (string) old('is_active', $umkm->is_active ?? '1') === '1' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="0"
                {{ (string) old('is_active', $umkm->is_active ?? '1') === '0' ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>
    </div>

</div>

<div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-9 pt-6 border-t border-gray-100">

    <a href="{{ route('admin.umkms.index') }}"
       class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 text-sm font-semibold text-center">
        Batal
    </a>

    <button
        type="submit"
        class="px-6 py-3 rounded-lg bg-[#244B36] text-white text-sm font-semibold hover:bg-[#193927]"
    >
        {{ $editing ? 'Simpan Perubahan' : 'Simpan UMKM' }}
    </button>

</div>

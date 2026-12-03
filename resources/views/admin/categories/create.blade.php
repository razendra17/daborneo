
@extends('layouts.admin')

@section('title', 'Tambah Kategori - daBorneo')
@section('page-heading', 'Tambah Kategori')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-7">
        <a href="{{ route('admin.categories.index') }}"
           class="text-sm text-gray-500 hover:text-[#244B36]">
            ← Kembali ke daftar kategori
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-4">
            Tambah Kategori Baru
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Buat kategori untuk mengelompokkan produk UMKM.
        </p>
    </div>

    <form action="{{ route('admin.categories.store') }}"
          method="POST"
          class="bg-white rounded-xl border border-gray-200 p-6 md:p-8">

        @csrf

        @include('admin.categories._form')

    </form>

</div>

@endsection

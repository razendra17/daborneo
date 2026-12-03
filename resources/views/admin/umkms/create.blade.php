
@extends('layouts.admin')

@section('title', 'Tambah UMKM - daBorneo')
@section('page-heading', 'Tambah UMKM')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-7">
        <a href="{{ route('admin.umkms.index') }}"
           class="text-sm text-gray-500 hover:text-[#244B36]">
            ← Kembali ke daftar UMKM
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-4">
            Tambah UMKM Baru
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Masukkan informasi usaha yang akan bergabung di daBorneo.
        </p>
    </div>

    <form action="{{ route('admin.umkms.store') }}"
          method="POST"
          class="bg-white rounded-xl border border-gray-200 p-6 md:p-8">

        @csrf

        @include('admin.umkms._form')

    </form>

</div>

@endsection


@extends('layouts.admin')

@section('title', 'Edit Kategori - daBorneo')
@section('page-heading', 'Edit Kategori')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-7">
        <a href="{{ route('admin.categories.index') }}"
           class="text-sm text-gray-500 hover:text-[#244B36]">
            ← Kembali ke daftar kategori
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-4">
            Edit Kategori
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi kategori {{ $category->name }}.
        </p>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}"
          method="POST"
          class="bg-white rounded-xl border border-gray-200 p-6 md:p-8">

        @csrf
        @method('PUT')

        @include('admin.categories._form')

    </form>

</div>

@endsection

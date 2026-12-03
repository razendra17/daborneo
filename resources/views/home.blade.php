
@extends('layouts.app')

@section('title', 'daBorneo - Jelajahi Produk Lokal Balikpapan')

@section('content')

<!-- NAVBAR -->
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <a href="/" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}"
                 alt="daBorneo"
                 class="w-12 h-12 object-contain">

            <div>
                <h1 class="font-display text-2xl font-bold text-forest">
                    daBorneo
                </h1>
                <p class="text-[10px] tracking-[3px] text-gold font-semibold">
                    LOCAL MARKETPLACE
                </p>
            </div>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="/" class="text-forest">Beranda</a>
            <a href="#produk" class="hover:text-forest">Produk</a>
            <a href="#kategori" class="hover:text-forest">Kategori</a>
            <a href="#tentang" class="hover:text-forest">Tentang Kami</a>
        </div>

        <a href="#produk"
           class="bg-forest text-white px-5 py-3 rounded-full text-sm hover:bg-green-900 transition">
            Jelajahi Produk
        </a>

    </div>
</nav>


<!-- HERO -->
<section class="max-w-7xl mx-auto px-6 py-20 md:py-28">

    <div class="grid md:grid-cols-2 gap-12 items-center">

        <div>
            <span class="text-gold uppercase tracking-[3px] text-xs font-bold">
                Discover Local Treasures
            </span>

            <h2 class="font-display text-5xl md:text-6xl text-forest leading-tight mt-5">
                Karya Lokal,<br>
                <span class="text-gold italic">Kebanggaan</span><br>
                Balikpapan.
            </h2>

            <p class="text-gray-600 leading-relaxed mt-6 max-w-lg">
                Temukan berbagai produk unggulan UMKM Balikpapan.
                Dari cita rasa khas Nusantara hingga karya kreatif
                masyarakat lokal.
            </p>

            <div class="flex flex-wrap gap-4 mt-8">

                <a href="#produk"
                   class="bg-forest text-white px-7 py-4 rounded-full hover:bg-green-900 transition">
                    Temukan Produk
                </a>

                <a href="#tentang"
                   class="border border-forest text-forest px-7 py-4 rounded-full hover:bg-white transition">
                    Tentang daBorneo
                </a>

            </div>
        </div>

        <div class="relative">
            <div class="bg-[#E9E3D2] rounded-[40px] h-[420px] flex items-center justify-center overflow-hidden">

                <img
                    src="https://www.tripsavvy.com/thmb/xYb7A-pc9RPbWj1LxFfmmCOC8eY=/750x0/filters:no_upscale():max_bytes(150000):strip_icc():focal(959x0:961x2):format(webp)/traditional_sabah_food-1a5a4a79858449fc99b941f96489b4f1.jpg"
                    alt="Produk kuliner lokal"
                    class="w-full h-full object-cover">

            </div>

            <div class="absolute -bottom-6 -left-5 bg-white p-5 rounded-2xl shadow-lg">
                <p class="text-xs text-gray-500">Proudly Supporting</p>
                <p class="font-display text-xl text-forest font-bold">
                    Local UMKM
                </p>
            </div>
        </div>

    </div>
</section>


<!-- KATEGORI -->

<!-- KATEGORI -->
<section id="kategori" class="bg-white py-20">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-12">
            <span class="text-gold uppercase tracking-[3px] text-xs font-bold">
                Explore More
            </span>

            <h2 class="font-display text-4xl text-forest mt-3">
                Jelajahi Kategori
            </h2>

            <p class="text-gray-500 mt-3">
                Temukan berbagai produk unggulan UMKM lokal.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

            @forelse ($categories as $category)

                <div class="bg-cream p-8 rounded-2xl text-center
                            hover:-translate-y-2 transition duration-300">

                    <div class="text-3xl mb-4">🌿</div>

                    <h3 class="font-semibold text-forest">
                        {{ $category->name }}
                    </h3>

                </div>

            @empty

                <div class="col-span-full text-center text-gray-500 py-10">
                    Belum ada kategori tersedia.
                </div>

            @endforelse

        </div>

    </div>

</section>




<!-- PRODUK -->
<section id="produk" class="py-20">

    <div class="max-w-7xl mx-auto px-6">

        <div class="mb-10">
            <span class="text-gold uppercase tracking-[3px] text-xs font-bold">
                Local Favorites
            </span>

            <h2 class="font-display text-4xl text-forest mt-3">
                Produk Pilihan
            </h2>

            <p class="text-gray-500 mt-3">
                Produk unggulan pilihan dari UMKM Balikpapan.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">

            @forelse ($products as $product)

                <div class="bg-white rounded-2xl overflow-hidden
                            shadow-sm hover:shadow-lg transition">

                    <!-- FOTO PRODUK -->
                    <div class="h-56 bg-gray-100 overflow-hidden">

                        @if ($product->image)
                            <img
                                src="{{ asset($product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-5xl">
                                🛍️
                            </div>
                        @endif

                    </div>

                    <!-- INFORMASI PRODUK -->
                    <div class="p-5">

                        <p class="text-xs text-gold font-semibold uppercase">
                            {{ $product->category?->name ?? 'Produk Lokal' }}
                        </p>

                        <h3 class="font-semibold text-lg text-forest mt-2">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $product->umkm?->name ?? 'UMKM Balikpapan' }}
                        </p>

                        <p class="text-forest font-bold text-xl mt-4">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <!-- WHATSAPP -->
                        @if ($product->umkm?->whatsapp)

                            @php
                                $waNumber = preg_replace(
                                    '/\D/',
                                    '',
                                    $product->umkm->whatsapp
                                );

                                if (str_starts_with($waNumber, '0')) {
                                    $waNumber = '62' . substr($waNumber, 1);
                                }
                            @endphp

                            <a
                                href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo, saya tertarik dengan produk ' . $product->name . ' dari daBorneo.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="block text-center bg-forest text-white
                                       py-3 rounded-full mt-5 text-sm
                                       hover:bg-green-900 transition">

                                Pesan via WhatsApp

                            </a>

                        @else

                            <button
                                disabled
                                class="w-full bg-gray-200 text-gray-500
                                       py-3 rounded-full mt-5 text-sm">
                                WhatsApp belum tersedia
                            </button>

                        @endif

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center py-20 bg-white rounded-3xl">

                    <div class="text-5xl mb-5">🛍️</div>

                    <h3 class="font-display text-2xl text-forest">
                        Produk Lokal Segera Hadir
                    </h3>

                    <p class="text-gray-500 mt-3">
                        Kami sedang menyiapkan etalase UMKM terbaik Balikpapan.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>


<!-- TENTANG -->
<section id="tentang" class="bg-forest text-white py-20">

    <div class="max-w-5xl mx-auto px-6 text-center">

        <span class="text-gold uppercase tracking-[3px] text-xs font-bold">
            About daBorneo
        </span>

        <h2 class="font-display text-4xl md:text-5xl mt-5">
            Mendukung Produk Lokal,<br>
            Menggerakkan Ekonomi Daerah.
        </h2>

        <p class="text-gray-300 leading-relaxed max-w-2xl mx-auto mt-6">
            daBorneo hadir sebagai wadah digital untuk memperkenalkan
            produk-produk UMKM Balikpapan kepada masyarakat luas.
            Mari bersama mendukung kreativitas dan pertumbuhan
            usaha lokal.
        </p>

    </div>

</section>


<!-- FOOTER -->
<footer class="bg-[#193526] text-white py-8">

    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between gap-4">

        <p class="font-display text-xl">daBorneo</p>

        <p class="text-gray-400 text-sm">
            © {{ date('Y') }} daBorneo. Supporting Local Business.
        </p>

    </div>

</footer>

@endsection

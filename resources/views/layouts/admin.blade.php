<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin daBorneo')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #FAF8F1;
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-[#244B36] text-white flex flex-col">

            <div class="px-6 py-7 border-b border-white/10">
                <h1 class="text-2xl font-bold brand-font">
                    daBorneo
                </h1>
                <p class="text-xs text-white/60 mt-1">
                    Administrator Panel
                </p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="text-xs uppercase tracking-wider text-white/40 px-3 mb-3">
                    Menu Utama
                </p>

                <!-- Menu Produk -->
                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <span>▦</span>
                    <span class="font-medium">Produk</span>
                </a>

                <!-- Menu UMKM -->
                <a href="{{ route('admin.umkms.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.umkms.*') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <span>⌂</span>
                    <span>UMKM</span>
                </a>

                <!-- Menu Kategori -->
                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <span>▤</span>
                    <span>Kategori</span>
                </a>

            </nav>

            <div class="p-4 border-t border-white/10">
                <p class="text-sm text-white/70 mb-3">
                    {{ auth()->user()->name }}
                </p>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 rounded-lg text-sm text-red-200 hover:bg-white/10">
                        Keluar
                    </button>
                </form>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0">

            <header class="bg-white border-b border-gray-200 px-8 py-5">
                <h2 class="text-lg font-semibold text-gray-800">
                    @yield('page-heading', 'Admin Panel')
                </h2>
            </header>

            <div class="p-8">
                @yield('content')
            </div>

        </main>

    </div>

</body>

</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - daBorneo</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .display-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-[#FAF8F1] min-h-screen flex items-center justify-center p-5">

    <div class="w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-xl p-8 md:p-10">

            <div class="text-center mb-8">

                <img
                    src="{{ asset('images/logo.webp') }}"
                    alt="daBorneo"
                    class="w-20 h-20 mx-auto object-contain">

                <h1 class="display-font text-3xl text-[#244B36] mt-4">
                    daBorneo
                </h1>

                <p class="text-xs tracking-[3px] text-[#C99B43] mt-1 font-bold">
                    ADMINISTRATION
                </p>

                <p class="text-gray-500 text-sm mt-5">
                    Silakan login untuk mengelola etalase UMKM.
                </p>

            </div>

            @if ($errors->any())
                <div class="bg-red-50 text-red-600 text-sm p-4 rounded-xl mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">

                @csrf

                <div class="mb-5">

                    <label class="block text-sm font-semibold mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#244B36]"
                        placeholder="admin@example.com">

                </div>

                <div class="mb-7">

                    <label class="block text-sm font-semibold mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-[#244B36]"
                        placeholder="Masukkan password">

                </div>

                <button
                    type="submit"
                    class="w-full bg-[#244B36] hover:bg-[#193526] text-white font-semibold py-4 rounded-xl transition">

                    Login sebagai Admin

                </button>

            </form>

            <div class="text-center mt-7">
                <a href="{{ route('home') }}"
                   class="text-sm text-gray-500 hover:text-[#244B36]">
                    ← Kembali ke halaman utama
                </a>
            </div>

        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            © {{ date('Y') }} daBorneo
        </p>

    </div>

</body>
</html>

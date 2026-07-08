<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Nyam Nyum Cafe')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-[#050816] overflow-hidden">

    <!-- Background -->
    <div class="fixed inset-0 -z-10">

        <img
            src="{{ asset('images/galaxy.png') }}"
            class="w-full h-full object-cover opacity-30">

        <div class="absolute inset-0 bg-[#050816]/90"></div>

    </div>

    <div class="relative z-10 flex h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900/70 backdrop-blur-xl border-r border-cyan-500/20 flex flex-col">

            <div class="py-6 text-center">

                <img
                    src="{{ asset('images/logo.png') }}"
                    class="w-20 mx-auto">

                <h1 class="text-2xl font-bold text-white mt-3">

                    Nyam Nyum Cafe

                </h1>

            </div>

            <nav class="flex-1 px-4 space-y-2">

                <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-slate-300 hover:bg-cyan-500/20">

                    🏠 Dashboard

                </a>

                <a href="{{ route('products.index') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-slate-300 hover:bg-cyan-500/20">

                    🍔 Produk

                </a>

                <a href="{{ route('categories.index') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-slate-300 hover:bg-cyan-500/20">

                    📂 Kategori

                </a>

                <a href="{{ route('pos.index') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-slate-300 hover:bg-cyan-500/20">

                    🛒 Kasir

                </a>

                <a href="{{ route('history.index') }}"
                class="flex items-center gap-3 rounded-xl px-4 py-3 text-slate-300 hover:bg-cyan-500/20">

                    📜 Riwayat

                </a>

            </nav>

            <div class="p-4">

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        class="w-full rounded-xl bg-red-600 py-3 font-semibold text-white hover:bg-red-500">

                        Logout

                    </button>

                </form>

            </div>

        </aside>

        <!-- Content -->
        <main class="flex-1 overflow-y-auto p-8">

            @yield('content')

        </main>

    </div>

</body>

</html>
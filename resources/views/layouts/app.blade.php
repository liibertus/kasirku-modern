<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS System') - Titik Temu Kopi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @stack('styles')
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-slate-50">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 lg:fixed lg:inset-y-0 lg:left-0 z-30 bg-white border-b lg:border-b-0 lg:border-r border-slate-200 flex flex-col">
            <div class="px-6 py-5 flex items-center justify-between border-b border-slate-200">
                <a href="{{ route('dashboard') }}" class="block">
                    <span class="block text-lg font-bold text-slate-900 leading-tight">Titik Temu Kopi</span>
                    <span class="block text-xs font-medium text-slate-500 mt-0.5">POS System</span>
                </a>
                <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
            <div id="mobileMenu" class="hidden lg:flex flex-col flex-1 justify-between overflow-y-auto px-4 py-5 space-y-6">
                <nav class="space-y-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Menu Utama</p>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-amber-700 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('pos.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('pos.*') ? 'bg-amber-700 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <span>Kasir POS</span>
                    </a>

                    <a href="{{ route('orders.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('orders.*') ? 'bg-amber-700 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span>Data Pesanan</span>
                    </a>

                    @if(auth()->user()->isAdmin())
                        <div class="pt-5">
                            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kelola Data & Laporan</p>

                            <a href="{{ route('products.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-amber-700 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <span>Data Produk</span>
                            </a>

                            <a href="{{ route('categories.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('categories.*') ? 'bg-amber-700 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                <span>Kategori Menu</span>
                            </a>

                            <a href="{{ route('users.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('users.*') ? 'bg-amber-700 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Data Pengguna</span>
                            </a>

                            <a href="{{ route('reports.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('reports.*') ? 'bg-amber-700 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Laporan Penjualan</span>
                            </a>
                        </div>
                    @endif
                </nav>
                <div class="pt-4 border-t border-slate-200">
                    <div class="px-2 py-2">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->nama_lengkap }}</p>
                        <p class="text-xs text-slate-500 capitalize mt-0.5">{{ auth()->user()->role }} &bull; {{ auth()->user()->username }}</p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 sticky top-0 z-20 px-4 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-lg sm:text-xl font-bold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">@yield('page_subtitle')</p>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-block text-xs font-medium text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>

                    @if(!request()->routeIs('pos.*'))
                        <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs sm:text-sm font-semibold transition">
                            <span>+ Transaksi Baru</span>
                        </a>
                    @endif
                </div>
            </header>
            <div class="px-4 sm:px-8 pt-5">
                @if(session('success'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-between text-emerald-800 text-sm">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold ml-4">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 flex items-center justify-between text-red-800 text-sm">
                        <span>{{ session('error') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 font-bold ml-4">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                        <p class="font-semibold mb-1">Periksa kembali isian berikut:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <main class="flex-1 px-4 sm:px-8 pb-10">
                @yield('content')
            </main>
            <footer class="px-4 sm:px-8 py-4 border-t border-slate-200 bg-white text-xs text-slate-500 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} Titik Temu Kopi</span>
                <span>POS System</span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

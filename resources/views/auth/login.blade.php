<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Titik Temu Kopi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-slate-100 text-slate-800 antialiased">

    <div class="w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-sm p-8">
        <div class="text-center mb-7">
            <h1 class="text-2xl font-bold text-slate-900">Titik Temu Kopi</h1>
            <p class="text-sm text-slate-500 mt-1">Silakan masuk untuk melanjutkan ke POS System</p>
        </div>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                       placeholder="Masukkan username"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-700 focus:ring-2 focus:ring-amber-700/15 outline-none text-sm text-slate-900 transition">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="Masukkan password"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-700 focus:ring-2 focus:ring-amber-700/15 outline-none text-sm text-slate-900 transition">
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-amber-700 focus:ring-amber-700">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-amber-700 hover:bg-amber-800 text-white font-semibold text-sm transition">
                Masuk
            </button>
        </form>
    </div>

</body>
</html>

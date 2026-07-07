<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Hospital Inventory</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">
    <div class="w-full max-w-sm rounded-3xl bg-white p-8 shadow-xl">
        <h1 class="text-2xl font-semibold text-slate-900">Inventory Management</h1>
        <p class="mt-2 text-sm text-slate-500">Enter your credentials to continue.</p>

        @if ($errors->any())
            <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form class="mt-8 space-y-6" method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="you@example.com" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" class="mt-1 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200" placeholder="********" required>
            </div>
            <button type="submit" class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-white hover:bg-slate-800">Log in</button>
        </form>
    </div>
</body>
</html>

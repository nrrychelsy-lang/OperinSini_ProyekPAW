<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>@yield('title') - OperinSini</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10 font-sans text-slate-800 antialiased">
<div class="w-full max-w-md">
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-extrabold tracking-tight text-brand-900">OperinSini</h1>
        <p class="text-sm text-slate-500">Sistem donasi barang antar-mahasiswa</p>
    </div>
    <div class="card p-6">
        <div class="mb-5 grid grid-cols-2 rounded-lg bg-slate-100 p-1 text-center text-sm font-semibold">
            <a href="{{ route('login') }}" class="rounded-md py-2 {{ request()->routeIs('login') ? 'bg-white text-brand-700 shadow-sm' : 'text-slate-500' }}">Masuk</a>
            <a href="{{ route('register') }}" class="rounded-md py-2 {{ request()->routeIs('register') ? 'bg-white text-brand-700 shadow-sm' : 'text-slate-500' }}">Daftar Akun</a>
        </div>
        @include('partials.alert')
        @yield('content')
    </div>
</div>
</body>
</html>
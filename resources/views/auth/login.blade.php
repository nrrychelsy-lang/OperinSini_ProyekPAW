@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
<form method="POST" action="{{ route('login.store') }}" class="space-y-4" novalidate>
    @csrf
    <div>
        <h2 class="text-xl font-extrabold text-slate-900">Masuk Akun</h2>
        <p class="text-sm text-slate-500">Gunakan email kampus (.ac.id atau .edu).</p>
    </div>
    <div>
        <label for="email" class="lbl">Email Mahasiswa</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@student.kampus.ac.id" class="input" required autofocus>
        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="password" class="lbl">Password</label>
        <input id="password" name="password" type="password" class="input" required>
        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" class="rounded"> Ingat sesi di perangkat ini</label>
    <button class="btn-primary w-full">Masuk Sekarang</button>
</form>
@endsection
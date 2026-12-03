@extends('layouts.guest')
@section('title', 'Daftar Akun')
@section('content')
<form method="POST" action="{{ route('register.store') }}" class="space-y-4" novalidate>
    @csrf
    <div>
        <h2 class="text-xl font-extrabold text-slate-900">Daftar Akun</h2>
        <p class="text-sm text-slate-500">Hanya untuk mahasiswa dengan email kampus (.ac.id atau .edu).</p>
    </div>
    <div>
        <label for="name" class="lbl">Nama</label>
        <input id="name" name="name" value="{{ old('name') }}" class="input" required>
        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="email" class="lbl">Email Mahasiswa</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@student.kampus.ac.id" class="input" required>
        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="phone" class="lbl">Nomor WhatsApp</label>
        <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="081234567890" class="input" required>
        <p class="mt-1 text-xs text-slate-500">Dipakai untuk komunikasi serah terima barang.</p>
        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="password" class="lbl">Password</label>
        <input id="password" name="password" type="password" class="input" required>
        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <button class="btn-primary w-full">Daftar Sekarang</button>
</form>
@endsection

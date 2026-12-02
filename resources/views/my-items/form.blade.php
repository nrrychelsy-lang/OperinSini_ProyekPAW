@extends('layouts.app')
@php $editing = $item->exists; @endphp
@section('title', $editing ? 'Edit Barang' : 'Tambah Barang')
@section('content')
<div class="mx-auto max-w-2xl">
    <h1 class="mb-4 text-2xl font-extrabold text-slate-900">{{ $editing ? 'Edit Barang Donasi' : 'Tambah Barang Donasi' }}</h1>

    <form method="POST" enctype="multipart/form-data" class="card space-y-4 p-5"
          action="{{ $editing ? route('my-items.update', $item) : route('my-items.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif

        <div>
            <label for="name" class="lbl">Nama barang</label>
            <input id="name" name="name" value="{{ old('name', $item->name) }}" class="input" maxlength="120" required>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="category_id" class="lbl">Kategori</label>
                <select id="category_id" name="category_id" class="input" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="condition" class="lbl">Kondisi barang</label>
                <select id="condition" name="condition" class="input" required>
                    @foreach(\App\Models\Item::CONDITIONS as $cond)
                        <option value="{{ $cond }}" @selected(old('condition', $item->condition ?: 'Baik') === $cond)>{{ $cond }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="description" class="lbl">Deskripsi</label>
            <textarea id="description" name="description" rows="5" class="input" maxlength="2000" required
                placeholder="Jelaskan kelengkapan, kekurangan, dan alasan mendonasikan.">{{ old('description', $item->description) }}</textarea>
        </div>

        @if($editing && $item->images->isNotEmpty())
        <fieldset>
            <legend class="lbl">Foto saat ini <span class="font-normal text-slate-500">(centang untuk menghapus)</span></legend>
            <div class="grid grid-cols-3 gap-3 sm:grid-cols-5">
                @foreach($item->images as $img)
                    <label class="block text-center text-xs">
                        <img src="{{ $img->url }}" alt="Foto {{ $loop->iteration }}" class="h-20 w-full rounded-lg object-cover">
                        <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="mt-1"> Hapus
                    </label>
                @endforeach
            </div>
        </fieldset>
        @endif

        <div>
            <label for="images" class="lbl">{{ $editing ? 'Tambah foto baru' : 'Foto barang' }} <span class="font-normal text-slate-500">(JPG/PNG/WebP, maks. 2 MB per foto, total 1-5 foto)</span></label>
            <input id="images" type="file" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple class="input" {{ $editing ? '' : 'required' }}>
            @error('images')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-2">
            <button class="btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Simpan Barang' }}</button>
            <a href="{{ route('my-items.index') }}" class="btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
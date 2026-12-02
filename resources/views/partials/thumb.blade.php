@if($item->cover_url)
    <img src="{{ $item->cover_url }}" alt="{{ $item->name }}" class="{{ $class ?? 'h-12 w-12' }} rounded-lg object-cover">
@else
    <div class="{{ $class ?? 'h-12 w-12' }} flex items-center justify-center rounded-lg bg-slate-100 text-[10px] text-slate-400">Tanpa foto</div>
@endif

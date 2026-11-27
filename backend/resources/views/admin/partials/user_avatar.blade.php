@php
    $sizeClass = $size ?? 'w-9 h-9 text-xs';
    $initial = $user?->initial ?? 'U';
    $colors = ['bg-blue-100 text-blue-700', 'bg-emerald-100 text-emerald-700', 'bg-amber-100 text-amber-800', 'bg-rose-100 text-rose-700', 'bg-indigo-100 text-indigo-700'];
    $colorClass = $colors[($user?->id ?? 0) % count($colors)];
@endphp

@if(!empty($user?->avatar))
    <img src="{{ $user->avatar }}"
         alt="{{ $user->full_name }}"
         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
         class="{{ $sizeClass }} rounded-full object-cover border border-slate-200 shrink-0">
    <span style="display:none" class="{{ $sizeClass }} rounded-full {{ $colorClass }} font-bold items-center justify-center border border-slate-200 shrink-0">{{ $initial }}</span>
@else
    <span class="{{ $sizeClass }} rounded-full {{ $colorClass }} font-bold flex items-center justify-center border border-slate-200 shrink-0">{{ $initial }}</span>
@endif

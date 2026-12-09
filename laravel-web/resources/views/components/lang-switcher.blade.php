@props(['align' => 'right', 'compact' => false])
@php
    $current = app()->getLocale();
    $langs = \App\Http\Middleware\SetLocale::SUPPORTED;
    $active = $langs[$current] ?? $langs['en'];
@endphp

<div class="relative inline-block" x-data="{ langOpen: false }">
    <button type="button" @click="langOpen = !langOpen"
            class="inline-flex items-center gap-2 {{ $compact ? 'h-8 px-2.5 text-xs' : 'h-9 px-3 text-xs' }} rounded-[4px] bg-[#111923] hover:bg-[#1c293a] border border-[#2c3d52] hover:border-cyan-400/60 font-medium text-slate-100 transition">
        @switch($current)
            @case('tet')
                <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="36" height="24" fill="#DC241F"/><polygon points="0,0 18,12 0,24" fill="#FFC726"/><polygon points="0,0 12,12 0,24" fill="#000000"/><polygon points="4.6,9.2 5.4,11.4 7.7,11.4 5.9,12.8 6.5,15 4.6,13.6 2.7,15 3.3,12.8 1.5,11.4 3.8,11.4" fill="#FFFFFF"/></svg>
                @break
            @case('pt')
                <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="14.4" height="24" fill="#006600"/><rect x="14.4" width="21.6" height="24" fill="#FF0000"/><circle cx="14.4" cy="12" r="4.8" fill="#FFCC00"/><rect x="12.2" y="9.4" width="4.4" height="5.2" rx="1.2" fill="#FFFFFF" stroke="#D80027" stroke-width="1"/></svg>
                @break
            @case('id')
                <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="36" height="12" fill="#CE1126"/><rect y="12" width="36" height="12" fill="#FFFFFF"/></svg>
                @break
            @default
                <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="36" height="24" fill="#012169"/><path d="M0,0 L36,24 M36,0 L0,24" stroke="#FFFFFF" stroke-width="4.5"/><path d="M0,0 L36,24 M36,0 L0,24" stroke="#C8102E" stroke-width="2.2"/><path d="M18,0 V24 M0,12 H36" stroke="#FFFFFF" stroke-width="6.5"/><path d="M18,0 V24 M0,12 H36" stroke="#C8102E" stroke-width="3.8"/></svg>
        @endswitch
        <span>{{ $compact ? $active['short'] : $active['name'] }}</span>
        <svg class="w-3 h-3 opacity-70 transition-transform" :class="langOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6l6 -6"/></svg>
    </button>

    <div x-show="langOpen" x-cloak @click.away="langOpen = false"
         class="absolute {{ $align === 'center' ? 'left-1/2 -translate-x-1/2' : 'right-0' }} mt-2 w-44 rounded-md bg-[#131d2b] border border-[#2a3b52] shadow-2xl py-1 text-xs z-50">
        @foreach($langs as $code => $lang)
            <a href="{{ route('lang.switch', $code) }}"
               class="flex items-center justify-between px-3 py-2 hover:bg-[#1e2d42] transition {{ $current === $code ? 'bg-[#1a293d] text-cyan-400 font-semibold' : 'text-slate-200' }}">
                <span class="flex items-center gap-2.5">
                    @switch($code)
                        @case('tet')
                            <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="36" height="24" fill="#DC241F"/><polygon points="0,0 18,12 0,24" fill="#FFC726"/><polygon points="0,0 12,12 0,24" fill="#000000"/><polygon points="4.6,9.2 5.4,11.4 7.7,11.4 5.9,12.8 6.5,15 4.6,13.6 2.7,15 3.3,12.8 1.5,11.4 3.8,11.4" fill="#FFFFFF"/></svg>
                            @break
                        @case('pt')
                            <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="14.4" height="24" fill="#006600"/><rect x="14.4" width="21.6" height="24" fill="#FF0000"/><circle cx="14.4" cy="12" r="4.8" fill="#FFCC00"/><rect x="12.2" y="9.4" width="4.4" height="5.2" rx="1.2" fill="#FFFFFF" stroke="#D80027" stroke-width="1"/></svg>
                            @break
                        @case('id')
                            <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="36" height="12" fill="#CE1126"/><rect y="12" width="36" height="12" fill="#FFFFFF"/></svg>
                            @break
                        @default
                            <svg class="w-5 h-3.5 rounded-[2px] shrink-0" viewBox="0 0 36 24"><rect width="36" height="24" fill="#012169"/><path d="M0,0 L36,24 M36,0 L0,24" stroke="#FFFFFF" stroke-width="4.5"/><path d="M0,0 L36,24 M36,0 L0,24" stroke="#C8102E" stroke-width="2.2"/><path d="M18,0 V24 M0,12 H36" stroke="#FFFFFF" stroke-width="6.5"/><path d="M18,0 V24 M0,12 H36" stroke="#C8102E" stroke-width="3.8"/></svg>
                    @endswitch
                    <span>{{ $lang['name'] }}</span>
                </span>
                @if($current === $code)
                    <span class="text-cyan-400 text-[11px]">✓</span>
                @endif
            </a>
        @endforeach
    </div>
</div>

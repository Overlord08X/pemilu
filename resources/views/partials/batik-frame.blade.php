@php
    $frameTl = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-tl.webp');
    $frameTr = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-tr.webp');
    $frameBl = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-bl.webp');
    $frameBr = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-br.webp');
    $logoKpu = \Illuminate\Support\Facades\Vite::asset('resources/assets/logo-kpu.png');
    $uid = $uid ?? 'main';
@endphp

{{-- Bingkai Atas Penuh Layar --}}
<div aria-hidden="true"
     class="batik-espresso-top pointer-events-none absolute inset-x-0 top-0 z-10 flex select-none items-center justify-center"
     style="height: var(--frame-top);">
    <div class="batik-gold-hairline-h absolute inset-x-0" style="top: 72%; height: 2px;"></div>
    <div class="batik-bevel-top absolute inset-x-0 bottom-0"></div>

    <div class="relative z-30 flex items-center justify-center gap-2 px-3 sm:gap-3 sm:px-[calc(var(--u)*2.55)] lg:gap-4" style="margin-top: -1px;">
        <span class="batik-tagline whitespace-nowrap text-[9px] font-medium uppercase tracking-[0.11em] sm:text-[9.5px] sm:tracking-[0.1em] md:text-[10.5px] md:tracking-[0.13em] lg:text-sm lg:tracking-[0.2em] xl:text-base">
            Integritas Suara Penentu
        </span>
        <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white p-1 shadow-[0_2px_10px_rgba(0,0,0,0.45)] ring-1 ring-[#d7a764]/80 sm:h-10 sm:w-10 lg:h-12 lg:w-12 xl:h-14 xl:w-14">
            <img src="{{ $logoKpu }}" alt="Logo KPU" class="h-full w-full object-contain">
        </span>
        <span class="batik-tagline whitespace-nowrap text-[9px] font-medium uppercase tracking-[0.11em] sm:text-[9.5px] sm:tracking-[0.1em] md:text-[10.5px] md:tracking-[0.13em] lg:text-sm lg:tracking-[0.2em] xl:text-base">
            Masa Depan Bersama
        </span>
    </div>
</div>

{{-- Rel Bingkai Kiri Penuh Tinggi --}}
<div aria-hidden="true"
     class="batik-espresso-left pointer-events-none absolute bottom-0 left-0 top-0 z-10 select-none"
     style="width: var(--frame-side);">
    <div class="batik-bevel-left absolute bottom-0 right-0 top-0"></div>
    <div class="hidden sm:block">
        <div class="batik-gold-hairline-v absolute" style="left: 66.8%; top: calc(var(--u) * 2.9); bottom: calc(var(--u) * 3.4); width: 2px; transform: translateX(-50%);"></div>
        <svg viewBox="0 0 36 140" class="absolute top-1/2 hidden -translate-x-1/2 -translate-y-1/2 sm:block"
             style="left: 66.8%; width: calc(var(--u) * 0.24);" fill="none">
            <path d="M18 0 L20 26 L30 42 L20 55 L35 70 L20 85 L30 98 L20 114 L18 140 L16 114 L6 98 L16 85 L1 70 L16 55 L6 42 L16 26 Z"
                  fill="url(#spearGoldL-{{ $uid }})"/>
            <defs>
                <linearGradient id="spearGoldL-{{ $uid }}" x1="0" y1="0" x2="36" y2="140" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#f6cf86"/>
                    <stop offset="50%" stop-color="#d7a764"/>
                    <stop offset="100%" stop-color="#a86e28"/>
                </linearGradient>
            </defs>
        </svg>
    </div>
</div>

{{-- Rel Bingkai Kanan Penuh Tinggi --}}
<div aria-hidden="true"
     class="batik-espresso-right pointer-events-none absolute bottom-0 right-0 top-0 z-10 select-none"
     style="width: var(--frame-side);">
    <div class="batik-bevel-right absolute bottom-0 left-0 top-0"></div>
    <div class="hidden sm:block">
        <div class="batik-gold-hairline-v absolute" style="right: 66.8%; top: calc(var(--u) * 2.4); bottom: calc(var(--u) * 3.4); width: 2px; transform: translateX(50%);"></div>
        <svg viewBox="0 0 36 140" class="absolute top-1/2 hidden -translate-y-1/2 translate-x-1/2 sm:block"
             style="right: 66.8%; width: calc(var(--u) * 0.24);" fill="none">
            <path d="M18 0 L20 26 L30 42 L20 55 L35 70 L20 85 L30 98 L20 114 L18 140 L16 114 L6 98 L16 85 L1 70 L16 55 L6 42 L16 26 Z"
                  fill="url(#spearGoldR-{{ $uid }})"/>
            <defs>
                <linearGradient id="spearGoldR-{{ $uid }}" x1="0" y1="0" x2="36" y2="140" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#f6cf86"/>
                    <stop offset="50%" stop-color="#d7a764"/>
                    <stop offset="100%" stop-color="#a86e28"/>
                </linearGradient>
            </defs>
        </svg>
    </div>
</div>

{{-- Bingkai Bawah Penuh Layar --}}
<div aria-hidden="true"
     class="batik-espresso-bottom pointer-events-none absolute inset-x-0 bottom-0 z-10 flex select-none items-center justify-center"
     style="height: var(--frame-bot);">
    <div class="batik-bevel-bottom absolute inset-x-0 top-0"></div>
    <div class="batik-gold-hairline-h absolute inset-x-0" style="top: 34%; height: 2px;"></div>
    <svg viewBox="0 0 48 48" class="relative z-20" style="width: clamp(22px, calc(var(--frame-bot) * 0.56), 44px); height: auto; margin-top: -4px;" fill="none">
        <path d="M24 2 L28.5 19.5 L46 24 L28.5 28.5 L24 46 L19.5 28.5 L2 24 L19.5 19.5 Z" fill="#2f1808"/>
        <path d="M24 6 L27.8 20.2 L42 24 L27.8 27.8 L24 42 L20.2 27.8 L6 24 L20.2 20.2 Z" fill="url(#bottomFlower-{{ $uid }})"/>
        <circle cx="24" cy="24" r="3" fill="#2f1808" stroke="#fae2a8" stroke-width="1.2"/>
        <defs>
            <linearGradient id="bottomFlower-{{ $uid }}" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#fae2a8"/>
                <stop offset="55%" stop-color="#dfad61"/>
                <stop offset="100%" stop-color="#9e6320"/>
            </linearGradient>
        </defs>
    </svg>
</div>

{{-- Empat Sudut Ornamen Batik Resolusi Tinggi 2x --}}
<img src="{{ $frameTl }}" alt="" aria-hidden="true"
     class="pointer-events-none absolute left-0 top-0 z-20 hidden h-auto select-none sm:block"
     style="width: calc(var(--u) * 3.4066);">
<img src="{{ $frameTr }}" alt="" aria-hidden="true"
     class="pointer-events-none absolute right-0 top-0 z-20 hidden h-auto select-none sm:block"
     style="width: calc(var(--u) * 3.4066);">
<img src="{{ $frameBl }}" alt="" aria-hidden="true"
     class="pointer-events-none absolute bottom-0 left-0 z-20 hidden h-auto select-none sm:block"
     style="width: calc(var(--u) * 4.2857);">
<img src="{{ $frameBr }}" alt="" aria-hidden="true"
     class="pointer-events-none absolute bottom-0 right-0 z-20 hidden h-auto select-none sm:block"
     style="width: calc(var(--u) * 4.2198);">

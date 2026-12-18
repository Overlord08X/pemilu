@php($class = $class ?? 'border-[#c8964e]/60 bg-[#faf1e1] text-[#5c3614] hover:bg-[#f2e2c4] dark:border-[#d7a764]/35 dark:bg-[#2a1508] dark:text-[#eed09d] dark:hover:bg-[#381c0a]')

<button type="button" data-theme-toggle aria-pressed="false" title="Ganti tema terang/gelap"
        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border shadow-sm transition {{ $class }}">
    <svg class="h-4 w-4 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
    </svg>
    <svg class="hidden h-4 w-4 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>
    </svg>
    <span class="sr-only">Ganti tema terang atau gelap</span>
</button>

{{-- Jalankan sebelum paint; default mengikuti tema Batik terang agar konsisten dengan /dashboard. --}}
<script>
    (() => {
        const saved = localStorage.getItem('theme');
        const dark = saved === 'dark';
        document.documentElement.classList.toggle('dark', dark);
        document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
    })();
</script>

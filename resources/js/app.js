// Daftarkan aset statis agar dibundle dan di-fingerprint oleh Vite.
import.meta.glob(['../assets/**']);

// Konfirmasi bawaan untuk aksi destruktif yang memakai atribut data-confirm.
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Tema terang/gelap: pilihan disimpan di localStorage, default mengikuti sistem.
const themeToggles = document.querySelectorAll('[data-theme-toggle]');

const syncThemeState = () => {
    const isDark = document.documentElement.classList.contains('dark');
    document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
    themeToggles.forEach((toggle) => toggle.setAttribute('aria-pressed', String(isDark)));
};

themeToggles.forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const isDark = !document.documentElement.classList.contains('dark');
        document.documentElement.classList.toggle('dark', isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        syncThemeState();
    });
});

syncThemeState();

// Auto-hide flash message setelah 7 detik.
window.setTimeout(() => {
    document.querySelectorAll('[data-auto-hide]').forEach((el) => {
        el.classList.add('opacity-0');
        window.setTimeout(() => el.remove(), 300);
    });
}, 7000);

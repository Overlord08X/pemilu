#!/usr/bin/env python3
"""Generate self-contained HTML error pages shared by Nginx and Caddy."""

from pathlib import Path
import html

OUT_DIR = Path(__file__).resolve().parent

ICONS = {
    "shield": '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>',
    "compass": '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
    "upload": '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>',
    "gauge": '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 14l4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>',
    "server": '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/></svg>',
}

TONES = {
    "rose": {
        "grad": "linear-gradient(90deg, #f43f5e, #ec4899, #6366f1)",
        "badge_bg": "#ffe4e6",
        "badge_fg": "#be123c",
        "badge_bd": "#fecdd3",
        "dark_badge_bg": "rgba(244,63,94,.16)",
        "dark_badge_fg": "#fda4af",
        "dark_badge_bd": "rgba(244,63,94,.3)",
        "icon_bg": "#fff1f2",
        "icon_fg": "#e11d48",
        "icon_ring": "rgba(255,228,230,.85)",
        "dark_icon_bg": "rgba(244,63,94,.16)",
        "dark_icon_fg": "#fb7185",
        "dark_icon_ring": "rgba(244,63,94,.1)",
        "bar": "#f43f5e",
    },
    "amber": {
        "grad": "linear-gradient(90deg, #fbbf24, #f97316, #6366f1)",
        "badge_bg": "#fef3c7",
        "badge_fg": "#92400e",
        "badge_bd": "#fde68a",
        "dark_badge_bg": "rgba(245,158,11,.16)",
        "dark_badge_fg": "#fcd34d",
        "dark_badge_bd": "rgba(245,158,11,.3)",
        "icon_bg": "#fffbeb",
        "icon_fg": "#d97706",
        "icon_ring": "rgba(254,243,199,.85)",
        "dark_icon_bg": "rgba(245,158,11,.16)",
        "dark_icon_fg": "#fbbf24",
        "dark_icon_ring": "rgba(245,158,11,.1)",
        "bar": "#f59e0b",
    },
    "indigo": {
        "grad": "linear-gradient(90deg, #6366f1, #8b5cf6, #10b981)",
        "badge_bg": "#e0e7ff",
        "badge_fg": "#4338ca",
        "badge_bd": "#c7d2fe",
        "dark_badge_bg": "rgba(99,102,241,.16)",
        "dark_badge_fg": "#a5b4fc",
        "dark_badge_bd": "rgba(99,102,241,.3)",
        "icon_bg": "#eef2ff",
        "icon_fg": "#4f46e5",
        "icon_ring": "rgba(224,231,255,.85)",
        "dark_icon_bg": "rgba(99,102,241,.16)",
        "dark_icon_fg": "#818cf8",
        "dark_icon_ring": "rgba(99,102,241,.1)",
        "bar": "#4f46e5",
    },
}

PAGES = [
    {
        "file": "403.html",
        "code": "403",
        "tone": "rose",
        "icon": "shield",
        "badge": "Akses Diblokir",
        "subtitle": "Demi keamanan pemilihan, jalur ini dilindungi.",
        "title": "Akses Ditolak",
        "message": "Permintaan ke berkas atau jalur sistem ini diblokir oleh kebijakan keamanan server.",
        "hint": "Gunakan halaman utama untuk masuk sebagai pemilih atau melihat dashboard resmi.",
        "seconds": 8,
        "show_dashboard": True,
        "show_reload": False,
    },
    {
        "file": "404.html",
        "code": "404",
        "tone": "indigo",
        "icon": "compass",
        "badge": "Tidak Ditemukan",
        "subtitle": "Berkas atau halaman yang diminta tidak tersedia.",
        "title": "Halaman Tidak Ditemukan",
        "message": "Alamat yang Anda tuju tidak ditemukan atau sudah tidak tersedia di server.",
        "hint": "Anda akan diarahkan kembali ke halaman utama untuk melanjutkan.",
        "seconds": 8,
        "show_dashboard": True,
        "show_reload": False,
    },
    {
        "file": "413.html",
        "code": "413",
        "tone": "amber",
        "icon": "upload",
        "badge": "Berkas Terlalu Besar",
        "subtitle": "Ukuran unggahan melebihi batas maksimal 6 MB.",
        "title": "Ukuran Berkas Melebihi Batas",
        "message": "Server menolak permintaan karena ukuran berkas yang dikirim melebihi batas 6 MB.",
        "hint": "Perkecil ukuran foto atau berkas terlebih dahulu sebelum mengunggah ulang.",
        "seconds": 10,
        "show_dashboard": False,
        "show_reload": False,
    },
    {
        "file": "429.html",
        "code": "429",
        "tone": "amber",
        "icon": "gauge",
        "badge": "Dibatasi Sementara",
        "subtitle": "Perlindungan lalu lintas menjaga sistem tetap lancar.",
        "title": "Terlalu Banyak Permintaan",
        "message": "Terlalu banyak permintaan dikirim dalam waktu singkat dari koneksi Anda.",
        "hint": "Tunggu beberapa detik hingga antrean longgar; Anda akan diarahkan otomatis ke halaman utama.",
        "seconds": 10,
        "show_dashboard": True,
        "show_reload": True,
    },
    {
        "file": "50x.html",
        "code": "503",
        "tone": "rose",
        "icon": "server",
        "badge": "Pemulihan Layanan",
        "subtitle": "Layanan aplikasi sedang memuat ulang atau padat sementara.",
        "title": "Layanan Sedang Sibuk Sementara",
        "message": "Server aplikasi belum merespons tepat waktu atau sedang menjalani pemulihan singkat.",
        "hint": "Suara yang sudah masuk tetap aman. Halaman akan mencoba kembali secara otomatis.",
        "seconds": 10,
        "show_dashboard": False,
        "show_reload": True,
    },
]

TEMPLATE = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#4338ca">
<link rel="icon" type="image/png" href="/favicon.png">
<title>{title} &middot; E-Voting PPI Sakarya</title>
<script>
(() => {{
  const s = localStorage.getItem('theme');
  const d = s ? s === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
  document.documentElement.classList.toggle('dark', d);
  document.documentElement.style.colorScheme = d ? 'dark' : 'light';
}})();
</script>
<style>
:root {{
  --bg: #f1f5f9;
  --fg: #0f172a;
  --muted: #475569;
  --soft: #64748b;
  --card: #ffffff;
  --card-ring: rgba(15, 23, 42, .06);
  --box: #f8fafc;
  --box-bd: #e2e8f0;
  --track: #e2e8f0;
  --btn2-bg: #ffffff;
  --btn2-fg: #334155;
  --btn2-bd: #cbd5e1;
  --btn2-hover: #f8fafc;
  --badge-bg: {badge_bg};
  --badge-fg: {badge_fg};
  --badge-bd: {badge_bd};
  --icon-bg: {icon_bg};
  --icon-fg: {icon_fg};
  --icon-ring: {icon_ring};
  --bar: {bar};
}}
html.dark {{
  --bg: #020617;
  --fg: #f8fafc;
  --muted: #cbd5e1;
  --soft: #94a3b8;
  --card: #0f172a;
  --card-ring: rgba(255, 255, 255, .1);
  --box: rgba(30, 41, 59, .65);
  --box-bd: #1e293b;
  --track: #334155;
  --btn2-bg: #0f172a;
  --btn2-fg: #e2e8f0;
  --btn2-bd: #334155;
  --btn2-hover: #1e293b;
  --badge-bg: {dark_badge_bg};
  --badge-fg: {dark_badge_fg};
  --badge-bd: {dark_badge_bd};
  --icon-bg: {dark_icon_bg};
  --icon-fg: {dark_icon_fg};
  --icon-ring: {dark_icon_ring};
}}
* {{ box-sizing: border-box; }}
html, body {{ height: 100%; margin: 0; font-family: Inter, ui-sans-serif, system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--fg); -webkit-font-smoothing: antialiased; }}
.wrap {{ position: relative; min-height: 100dvh; display: flex; align-items: center; justify-content: center; padding: 40px 16px; overflow: hidden; }}
.glow-a, .glow-b {{ position: fixed; border-radius: 9999px; filter: blur(64px); pointer-events: none; z-index: 0; }}
.glow-a {{ width: 288px; height: 288px; left: -96px; top: -96px; background: rgba(129, 140, 248, .28); }}
.glow-b {{ width: 320px; height: 320px; right: -64px; bottom: -112px; background: rgba(110, 231, 183, .22); }}
.theme-btn {{ position: fixed; top: 16px; right: 16px; z-index: 10; width: 40px; height: 40px; border-radius: 12px; border: 1px solid var(--btn2-bd); background: var(--btn2-bg); color: var(--btn2-fg); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,.05); }}
.theme-btn:hover {{ background: var(--btn2-hover); }}
.theme-btn svg {{ width: 16px; height: 16px; }}
html.dark .sun {{ display: none; }}
html:not(.dark) .moon {{ display: none; }}
.container {{ position: relative; z-index: 1; width: 100%; max-width: 448px; }}
.brand {{ text-align: center; margin-bottom: 24px; }}
.brand a {{ display: inline-block; border-radius: 9999px; }}
.brand img {{ width: 64px; height: 64px; border-radius: 9999px; background: #fff; object-fit: contain; box-shadow: 0 10px 25px rgba(79,70,229,.15); border: 1px solid rgba(15,23,42,.08); display: block; margin: 0 auto 12px; }}
.brand-name {{ font-size: 15px; font-weight: 700; margin: 0; letter-spacing: -.01em; }}
.brand-sub {{ font-size: 12px; color: var(--soft); margin: 4px 0 0; }}
.card {{ background: var(--card); border-radius: 24px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, .16); border: 1px solid var(--card-ring); }}
.top-bar {{ height: 6px; width: 100%; background: {grad}; }}
.body {{ padding: 28px 24px; text-align: center; }}
@media (min-width: 640px) {{ .body {{ padding: 32px; }} }}
.icon-wrap {{ width: 64px; height: 64px; margin: 0 auto; border-radius: 16px; background: var(--icon-bg); color: var(--icon-fg); box-shadow: 0 0 0 8px var(--icon-ring); display: flex; align-items: center; justify-content: center; }}
.icon-wrap svg {{ width: 32px; height: 32px; }}
.badge {{ display: inline-flex; align-items: center; margin-top: 18px; padding: 4px 12px; border-radius: 9999px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; background: var(--badge-bg); color: var(--badge-fg); border: 1px solid var(--badge-bd); }}
h1 {{ margin: 14px 0 0; font-size: 22px; line-height: 1.25; font-weight: 700; letter-spacing: -.02em; }}
.msg {{ margin: 10px 0 0; font-size: 14px; line-height: 1.6; color: var(--muted); }}
.hint {{ margin: 8px 0 0; font-size: 12px; line-height: 1.5; color: var(--soft); }}
.timer-box {{ margin-top: 20px; padding: 14px; border-radius: 16px; background: var(--box); border: 1px solid var(--box-bd); text-align: left; }}
.timer-row {{ display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 12px; color: var(--muted); }}
.toggle-btn {{ background: none; border: none; padding: 0; font: inherit; font-weight: 600; color: #4f46e5; cursor: pointer; flex-shrink: 0; }}
html.dark .toggle-btn {{ color: #818cf8; }}
.track {{ margin-top: 10px; height: 6px; width: 100%; border-radius: 9999px; background: var(--track); overflow: hidden; }}
.fill {{ height: 100%; width: 100%; border-radius: 9999px; background: var(--bar); transition: width 1s linear; }}
.actions {{ margin-top: 24px; display: flex; flex-direction: column; gap: 10px; }}
.sub-actions {{ display: grid; gap: 10px; grid-template-columns: 1fr; }}
.sub-actions.two {{ grid-template-columns: 1fr 1fr; }}
.btn-primary, .btn-secondary {{ display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px; padding: 10px 16px; border-radius: 12px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; transition: background .15s, border-color .15s, transform .1s; }}
.btn-primary {{ background: #4f46e5; color: #fff; border: none; box-shadow: 0 2px 6px rgba(79,70,229,.25); }}
.btn-primary:hover {{ background: #4338ca; }}
.btn-primary svg {{ width: 16px; height: 16px; }}
.btn-secondary {{ background: var(--btn2-bg); color: var(--btn2-fg); border: 1px solid var(--btn2-bd); }}
.btn-secondary:hover {{ background: var(--btn2-hover); }}
.foot {{ margin-top: 24px; text-align: center; font-size: 12px; color: var(--soft); }}
.hidden {{ display: none; }}
</style>
</head>
<body>
<div class="wrap">
  <div class="glow-a" aria-hidden="true"></div>
  <div class="glow-b" aria-hidden="true"></div>
  <button type="button" class="theme-btn" data-theme-toggle title="Ganti tema terang/gelap" aria-label="Ganti tema terang atau gelap">
    <svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
    <svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
  </button>

  <main class="container">
    <div class="brand">
      <a href="/"><img src="/favicon.png" alt="Logo E-Voting PPI Sakarya" onerror="this.style.display='none'"></a>
      <p class="brand-name">E-Voting PPI Sakarya</p>
      <p class="brand-sub">{subtitle}</p>
    </div>

    <section class="card">
      <div class="top-bar"></div>
      <div class="body">
        <div class="icon-wrap">{icon_svg}</div>
        <div class="badge">HTTP {code} &middot; {badge}</div>
        <h1>{title}</h1>
        <p class="msg">{message}</p>
        <p class="hint">{hint}</p>

        <div class="timer-box">
          <div class="timer-row">
            <span data-active>Mengalihkan ke halaman utama dalam <strong data-count>{seconds}</strong> detik&hellip;</span>
            <span data-paused class="hidden">Pengalihan otomatis dijeda.</span>
            <button type="button" class="toggle-btn" data-toggle>Batalkan</button>
          </div>
          <div class="track"><div class="fill" data-bar></div></div>
        </div>

        <div class="actions">
          <a href="/" class="btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Kembali ke Halaman Utama</span>
          </a>
          {secondary_actions}
        </div>
      </div>
    </section>

    <p class="foot">&copy; E-Voting PPI Sakarya</p>
  </main>
</div>

<script>
(() => {{
  const tb = document.querySelector('[data-theme-toggle]');
  if (tb) tb.addEventListener('click', () => {{
    const d = !document.documentElement.classList.contains('dark');
    document.documentElement.classList.toggle('dark', d);
    document.documentElement.style.colorScheme = d ? 'dark' : 'light';
    localStorage.setItem('theme', d ? 'dark' : 'light');
  }});

  const total = {seconds};
  let rem = total, paused = false;
  const c = document.querySelector('[data-count]');
  const a = document.querySelector('[data-active]');
  const p = document.querySelector('[data-paused]');
  const b = document.querySelector('[data-bar]');
  const t = document.querySelector('[data-toggle]');
  if (!c || !a || !p || !b || !t) return;

  const tmr = window.setInterval(() => {{
    if (paused) return;
    rem -= 1;
    if (rem <= 0) {{
      c.textContent = '0';
      b.style.width = '0%';
      window.location.replace('/');
      return;
    }}
    c.textContent = String(rem);
    b.style.width = Math.max(0, (rem / total) * 100) + '%';
  }}, 1000);

  t.addEventListener('click', () => {{
    paused = !paused;
    a.classList.toggle('hidden', paused);
    p.classList.toggle('hidden', !paused);
    t.textContent = paused ? 'Lanjutkan' : 'Batalkan';
  }});
  window.addEventListener('beforeunload', () => window.clearInterval(tmr));
}})();
</script>
</body>
</html>
"""

for page in PAGES:
    tone = TONES[page["tone"]]
    btns = []
    if page["show_dashboard"]:
        btns.append('<a href="/dashboard" class="btn-secondary">Lihat Dashboard</a>')
    if page["show_reload"]:
        btns.append('<button type="button" onclick="window.location.reload()" class="btn-secondary">Muat Ulang</button>')
    sec_html = ""
    if btns:
        cls = "sub-actions two" if len(btns) == 2 else "sub-actions"
        sec_html = f'<div class="{cls}">' + "".join(btns) + "</div>"

    rendered = TEMPLATE.format(
        code=html.escape(page["code"]),
        title=html.escape(page["title"]),
        subtitle=html.escape(page["subtitle"]),
        badge=html.escape(page["badge"]),
        message=html.escape(page["message"]),
        hint=html.escape(page["hint"]),
        seconds=page["seconds"],
        icon_svg=ICONS[page["icon"]],
        secondary_actions=sec_html,
        **tone,
    )
    (OUT_DIR / page["file"]).write_text(rendered, encoding="utf-8")
    print(f"Generated {page['file']} ({len(rendered)} bytes)")

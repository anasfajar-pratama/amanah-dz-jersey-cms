<style>
#navbar {
    position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
    background: var(--bg); border-bottom: 1px solid var(--border);
}
.navbar-inner {
    display: flex; align-items: center;
    padding: 0 24px; height: 64px; max-width: 100%;
}
.navbar-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; margin-right: auto; }
.logo-box {
    width: 36px; height: 36px; background: var(--orange);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Barlow Condensed', sans-serif; font-size: 14px; font-weight: 900; color: #fff;
}
.logo-text .name { font-family: 'Barlow Condensed', sans-serif; font-size: 15px; font-weight: 800; color: #fff; line-height: 1.1; }
.logo-text .sub { font-size: 10px; font-weight: 500; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; }
.navbar-nav { display: flex; align-items: center; gap: 32px; margin-right: 32px; }
.navbar-nav a {
    font-family: 'Barlow Condensed', sans-serif; font-size: 14px; font-weight: 600;
    letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted);
    text-decoration: none; transition: color 0.2s;
}
.navbar-nav a:hover { color: #fff; }
.navbar-cta {
    display: flex; align-items: center; gap: 8px; padding: 10px 18px;
    background: var(--orange); font-family: 'Barlow Condensed', sans-serif;
    font-size: 13px; font-weight: 700; letter-spacing: 0.05em;
    text-transform: uppercase; color: #fff; text-decoration: none; transition: background 0.2s;
}
.navbar-cta:hover { background: var(--orange-dark); }
.hamburger { display: none; flex-direction: column; gap: 5px; background: none; border: none; cursor: pointer; padding: 4px; }
.hamburger span { display: block; width: 22px; height: 2px; background: #fff; }
.mobile-menu { display: none; flex-direction: column; background: var(--bg2); padding: 16px 24px; border-top: 1px solid var(--border); }
.mobile-menu a {
    font-family: 'Barlow Condensed', sans-serif; font-size: 16px; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted);
    text-decoration: none; padding: 12px 0; border-bottom: 1px solid var(--border);
}
.mobile-menu a:hover { color: #fff; }
.mobile-menu .btn-orange { margin-top: 16px; justify-content: center; }
.mobile-menu.open { display: flex; }
@media (max-width: 768px) {
    .navbar-nav, .navbar-cta { display: none; }
    .hamburger { display: flex; }
}
</style>

<nav id="navbar">
    <div class="navbar-inner">
        <a href="{{ url('/') }}" class="navbar-logo">
            @if($settings->logo)
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="{{ $settings->site_name }}" style="height:36px;">
            @else
                <div class="logo-box">DZ</div>
            @endif
            <div class="logo-text">
                <div class="name">{{ $settings->site_name }}</div>
                @if($settings->tagline)
                <div class="sub">{{ Str::limit($settings->tagline, 30) }}</div>
                @endif
            </div>
        </a>

        <nav class="navbar-nav">
            <a href="#tentang">Tentang</a>
            <a href="#layanan">Layanan</a>
            <a href="#kalkulator">Kalkulator</a>
            <a href="#portofolio">Portofolio</a>
            <a href="#testimoni">Testimoni</a>
        </nav>

        @if($settings->whatsapp_primary)
        <a href="https://wa.me/{{ $settings->whatsapp_primary }}" target="_blank" class="navbar-cta">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.556 4.116 1.524 5.845L0 24l6.29-1.498A11.95 11.95 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.846 0-3.587-.492-5.088-1.352l-.365-.218-3.735.889.934-3.627-.238-.374A9.952 9.952 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
            Order Sekarang
        </a>
        @endif

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>

    <div class="mobile-menu" id="mobile-menu">
        <a href="#tentang">Tentang</a>
        <a href="#layanan">Layanan</a>
        <a href="#kalkulator">Kalkulator</a>
        <a href="#portofolio">Portofolio</a>
        <a href="#testimoni">Testimoni</a>
        <a href="#kontak">Kontak</a>
        @if($settings->whatsapp_primary)
        <a href="https://wa.me/{{ $settings->whatsapp_primary }}" class="btn btn-orange" target="_blank">Order Sekarang</a>
        @endif
    </div>
</nav>

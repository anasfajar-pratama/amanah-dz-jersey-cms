<style>
#footer {
    background: var(--bg2); border-top: 1px solid var(--border);
    padding: 60px 0 24px;
}
.footer-grid {
    display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; margin-bottom: 48px;
}
.footer-brand .logo-box { margin-bottom: 16px; }
.footer-brand p { font-size: 14px; line-height: 1.7; color: var(--text-muted); margin-bottom: 20px; max-width: 280px; }
.footer-social { display: flex; gap: 12px; }
.footer-social a {
    width: 36px; height: 36px; border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-muted); text-decoration: none; transition: all 0.2s;
}
.footer-social a:hover { border-color: var(--orange); color: var(--orange); }
.footer-social svg { width: 16px; height: 16px; fill: currentColor; }
.footer-col h4 { font-family: 'Barlow Condensed', sans-serif; font-size: 14px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #fff; margin-bottom: 20px; }
.footer-col ul { list-style: none; }
.footer-col ul li { margin-bottom: 12px; }
.footer-col ul li a { font-size: 13px; color: var(--text-muted); text-decoration: none; transition: color 0.2s; }
.footer-col ul li a:hover { color: var(--orange); }
.footer-col address { font-style: normal; font-size: 13px; color: var(--text-muted); line-height: 1.8; }
.footer-bottom {
    border-top: 1px solid var(--border); padding-top: 24px;
    display: flex; justify-content: space-between; align-items: center;
    font-size: 12px; color: var(--text-muted);
}
@media (max-width: 768px) {
    .footer-grid { grid-template-columns: 1fr 1fr; }
    .footer-bottom { flex-direction: column; gap: 8px; text-align: center; }
}
@media (max-width: 480px) {
    .footer-grid { grid-template-columns: 1fr; }
}
</style>

<footer id="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="navbar-logo" style="margin-bottom:16px;display:inline-flex;align-items:center;gap:10px;">
                    <div class="logo-box">DZ</div>
                    <div class="logo-text">
                        <div class="name">{{ $settings->site_name }}</div>
                        @if($settings->tagline)
                        <div class="sub">{{ Str::limit($settings->tagline, 30) }}</div>
                        @endif
                    </div>
                </div>
                <p>{{ $settings->tagline ?? 'Produsen jersey custom, textile printing, dan hijab printing berkualitas.' }}</p>
                <div class="footer-social">
                    @if($settings->instagram_url)
                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    @endif
                    @if($settings->facebook_url)
                    <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    @if($settings->tiktok_url)
                    <a href="{{ $settings->tiktok_url }}" target="_blank" rel="noopener" aria-label="TikTok">
                        <svg viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <div class="footer-col">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="#layanan">Jersey Custom</a></li>
                    <li><a href="#layanan">Textile Printing</a></li>
                    <li><a href="#layanan">Hijab Printing</a></li>
                    <li><a href="#kalkulator">Kalkulator Harga</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Perusahaan</h4>
                <ul>
                    <li><a href="#tentang">Tentang Kami</a></li>
                    <li><a href="#portofolio">Portofolio</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                    <li><a href="#area">Area Layanan</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <address>
                    @if($settings->address){{ $settings->address }}<br>@endif
                    @if($settings->email)<a href="mailto:{{ $settings->email }}" style="color:var(--text-muted);text-decoration:none;">{{ $settings->email }}</a><br>@endif
                    @if($settings->whatsapp_primary)<a href="https://wa.me/{{ $settings->whatsapp_primary }}" style="color:var(--orange);text-decoration:none;">+{{ $settings->whatsapp_primary }}</a>@endif
                </address>
            </div>
        </div>

        <div class="footer-bottom">
            <span>{{ $settings->copyright_text ?? '© ' . date('Y') . ' ' . $settings->site_name }}</span>
            <span>Made with <span style="color:var(--orange)">♥</span> in Indonesia</span>
        </div>
    </div>
</footer>

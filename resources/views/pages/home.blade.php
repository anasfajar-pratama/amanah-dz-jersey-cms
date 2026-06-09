@extends('layouts.app')

@section('content')

{{-- ══════════════════════════ HERO ══════════════════════════ --}}
<section id="hero" style="padding-top:64px;min-height:100vh;display:flex;flex-direction:column;background:var(--bg);">
    @if($hero->background_image)
    <div style="position:absolute;inset:0;background:url('{{ asset('storage/'.$hero->background_image) }}') center/cover no-repeat;opacity:0.08;pointer-events:none;"></div>
    @endif
    <div class="hero-content" style="flex:1;display:flex;flex-direction:column;justify-content:center;padding:80px 24px 0;max-width:800px;">
        @if($hero->eyebrow_text)
        <div style="display:flex;align-items:center;gap:10px;font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--orange);margin-bottom:28px;">
            <span style="display:block;width:28px;height:2px;background:var(--orange);"></span>
            {{ $hero->eyebrow_text }}
        </div>
        @endif
        <h1 style="font-size:clamp(56px,10vw,100px);font-weight:900;line-height:0.95;color:#fff;margin-bottom:28px;">
            {!! nl2br(e($hero->title)) !!}
        </h1>
        @if($hero->description)
        <p style="font-size:16px;line-height:1.6;color:var(--text-muted);max-width:500px;margin-bottom:40px;">{{ $hero->description }}</p>
        @endif
        <div style="display:flex;flex-wrap:wrap;gap:12px;">
            @if($hero->primary_button_text)
            <a href="{{ $hero->primary_button_link ?? '#kontak' }}" class="btn btn-orange">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                {{ $hero->primary_button_text }}
            </a>
            @endif
            @if($hero->secondary_button_text)
            <a href="{{ $hero->secondary_button_link ?? '#layanan' }}" class="btn btn-outline">{{ $hero->secondary_button_text }}</a>
            @endif
        </div>
    </div>

    {{-- Certifications bar --}}
    @if($certifications->isNotEmpty())
    <div style="border-top:1px solid var(--border);padding:20px 24px;margin-top:auto;">
        <div style="max-width:1140px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">
            @foreach($certifications as $cert)
            <div style="display:flex;align-items:center;gap:14px;">
                <div style="width:44px;height:44px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <strong style="display:block;font-family:'Barlow Condensed',sans-serif;font-size:13px;font-weight:700;color:#fff;">{{ $cert->title }}</strong>
                    @if($cert->subtitle)
                    <span style="font-size:11px;color:var(--text-muted);letter-spacing:0.08em;text-transform:uppercase;">{{ $cert->subtitle }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</section>

{{-- ══════════════════════════ ABOUT ══════════════════════════ --}}
<section class="section" id="tentang">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;">
            <div>
                <div class="section-label">Tentang Kami</div>
                <h2 style="font-size:clamp(36px,5vw,56px);font-weight:900;margin-bottom:24px;">{!! $about->title !!}</h2>
                <div style="font-size:15px;line-height:1.7;color:var(--text-muted);margin-bottom:28px;">{!! $about->description !!}</div>
                @if($about->legal_description)
                <div style="border:1px solid var(--border);padding:20px;font-size:14px;line-height:1.6;color:var(--text-muted);display:flex;gap:16px;align-items:flex-start;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="1.5" style="flex-shrink:0;margin-top:2px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    <span>{{ $about->legal_description }}</span>
                </div>
                @endif

                {{-- Statistics --}}
                @if($statistics->isNotEmpty())
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid var(--border);margin-top:32px;">
                    @foreach($statistics as $i => $stat)
                    <div style="padding:20px;{{ $loop->index % 2 === 0 ? 'border-right:1px solid var(--border);' : '' }}{{ !$loop->last && !$loop->index === count($statistics)-2 ? 'border-bottom:1px solid var(--border);' : '' }}{{ $i < count($statistics)-2 ? 'border-bottom:1px solid var(--border);' : '' }}">
                        <div style="font-family:'Barlow Condensed',sans-serif;font-size:36px;font-weight:900;color:#fff;line-height:1;">{{ $stat->value }}</div>
                        <div style="font-size:11px;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-top:4px;">{{ $stat->label }}</div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div style="position:relative;">
                <div style="width:100%;aspect-ratio:4/5;background:var(--bg3);display:flex;align-items:center;justify-content:center;overflow:hidden;">
                    @if($about->workshop_image)
                    <img src="{{ asset('storage/'.$about->workshop_image) }}" alt="Workshop" style="width:100%;height:100%;object-fit:cover;">
                    @else
                    <div style="font-size:14px;color:var(--text-muted);">Workshop Image</div>
                    @endif
                </div>
                @if($about->badge_text)
                <div style="position:absolute;top:0;right:-20px;background:var(--orange);padding:10px 14px;">
                    <div style="font-size:9px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:rgba(255,255,255,0.7);">Pengalaman</div>
                    <div style="font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:900;color:#fff;">{{ $about->badge_text }}</div>
                </div>
                @endif
                @if($about->production_text)
                <div style="position:absolute;bottom:0;right:0;left:30%;background:rgba(0,0,0,0.92);border:1px solid var(--border);padding:16px 18px;">
                    <div style="font-size:10px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:var(--orange);margin-bottom:6px;">Workshop</div>
                    <div style="font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:800;color:#fff;line-height:1.2;">{{ $about->production_text }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════ SERVICES ══════════════════════════ --}}
@if($services->isNotEmpty())
<section class="section" id="layanan" style="background:var(--bg3);">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:end;margin-bottom:48px;">
            <div>
                <div class="section-label">Layanan Kami</div>
                <h2 style="font-size:clamp(36px,5vw,58px);font-weight:900;line-height:1.0;">Apa yang Kami Produksi</h2>
            </div>
            @if($settings->whatsapp_primary)
            <div style="text-align:right;">
                <a href="https://wa.me/{{ $settings->whatsapp_primary }}" class="btn btn-orange" target="_blank">Konsultasi Gratis</a>
            </div>
            @endif
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1px;background:var(--border);">
            @foreach($services as $service)
            <div style="background:var(--bg3);padding:40px 32px;position:relative;">
                @if($service->tag)
                <span style="position:absolute;top:24px;right:24px;background:var(--orange);font-family:'Barlow Condensed',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.1em;padding:4px 10px;color:#fff;">{{ $service->tag }}</span>
                @endif
                @if($service->image)
                <div style="width:60px;height:60px;margin-bottom:24px;overflow:hidden;">
                    <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->name }}" style="width:100%;height:100%;object-fit:cover;">
                </div>
                @else
                <div style="width:60px;height:60px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z"/></svg>
                </div>
                @endif
                <h3 style="font-size:28px;font-weight:900;margin-bottom:12px;">{{ $service->name }}</h3>
                @if($service->short_description)
                <p style="font-size:14px;line-height:1.6;color:var(--text-muted);margin-bottom:24px;">{{ $service->short_description }}</p>
                @endif
                @if($service->features->isNotEmpty())
                <ul style="list-style:none;margin-bottom:32px;">
                    @foreach($service->features as $feature)
                    <li style="display:flex;align-items:center;gap:10px;font-size:13px;color:var(--text-muted);margin-bottom:8px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        {{ $feature->feature_text }}
                    </li>
                    @endforeach
                </ul>
                @endif
                @if($settings->whatsapp_primary)
                <a href="https://wa.me/{{ $settings->whatsapp_primary }}?text=Halo, saya ingin order {{ $service->name }}" target="_blank" class="btn btn-orange" style="font-size:13px;padding:10px 20px;">Order {{ $service->name }}</a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════ CALCULATOR ══════════════════════════ --}}
<section class="section" id="kalkulator">
    <div class="container">
        <div style="max-width:640px;margin:0 auto;text-align:center;">
            <div class="section-label" style="justify-content:center;">Kalkulator Harga</div>
            <h2 style="font-size:clamp(36px,5vw,52px);font-weight:900;margin-bottom:16px;">Hitung Biaya Produksi</h2>
            <p style="font-size:15px;color:var(--text-muted);margin-bottom:40px;">Harga transparan langsung dari database kami. Tidak ada biaya tersembunyi.</p>
        </div>

        <div style="max-width:560px;margin:0 auto;background:var(--bg3);border:1px solid var(--border);padding:40px;">
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:10px;">Pilih Layanan</label>
                <select id="calc-service" style="width:100%;background:var(--bg2);border:1px solid var(--border);color:#fff;padding:12px 16px;font-size:14px;appearance:none;">
                    <option value="">-- Pilih Layanan --</option>
                    @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:10px;">Pilih Bahan</label>
                <select id="calc-material" style="width:100%;background:var(--bg2);border:1px solid var(--border);color:#fff;padding:12px 16px;font-size:14px;appearance:none;">
                    <option value="">-- Pilih Bahan --</option>
                    @foreach($materials as $material)
                    <option value="{{ $material->id }}">{{ $material->name }}{{ $material->price_start ? ' (mulai Rp '.number_format($material->price_start,0,',','.').')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:28px;">
                <label style="display:block;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:10px;">Jumlah (pcs)</label>
                <input type="number" id="calc-qty" min="1" value="12" style="width:100%;background:var(--bg2);border:1px solid var(--border);color:#fff;padding:12px 16px;font-size:14px;">
            </div>

            @if($discounts->isNotEmpty())
            <div style="background:var(--bg2);border:1px solid var(--border);padding:16px;margin-bottom:24px;">
                <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--orange);margin-bottom:12px;">Diskon Quantity</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach($discounts as $disc)
                    <span style="font-size:12px;color:var(--text-muted);background:var(--bg3);border:1px solid var(--border);padding:4px 12px;">{{ $disc->min_qty }}+ pcs = {{ $disc->discount_percentage }}% OFF</span>
                    @endforeach
                </div>
            </div>
            @endif

            <button id="calc-btn" class="btn btn-orange" style="width:100%;justify-content:center;">Hitung Harga</button>

            <div id="calc-result" style="display:none;margin-top:24px;border:1px solid var(--orange);padding:24px;">
                <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--orange);margin-bottom:16px;">Estimasi Biaya</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;">Harga Dasar/pcs</div>
                        <div style="font-family:'Barlow Condensed',sans-serif;font-size:20px;font-weight:700;color:#fff;" id="r-base">-</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;">Diskon</div>
                        <div style="font-family:'Barlow Condensed',sans-serif;font-size:20px;font-weight:700;color:var(--green);" id="r-disc">-</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;">Harga/pcs (setelah diskon)</div>
                        <div style="font-family:'Barlow Condensed',sans-serif;font-size:20px;font-weight:700;color:#fff;" id="r-peritem">-</div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;">Total Keseluruhan</div>
                        <div style="font-family:'Barlow Condensed',sans-serif;font-size:28px;font-weight:900;color:var(--orange);" id="r-total">-</div>
                    </div>
                </div>
                @if($settings->whatsapp_primary)
                <a id="r-wa-link" href="#" class="btn btn-green" style="width:100%;justify-content:center;" target="_blank">Hubungi via WhatsApp</a>
                @endif
            </div>

            <div id="calc-error" style="display:none;margin-top:16px;padding:16px;border:1px solid #ef4444;color:#ef4444;font-size:14px;"></div>
        </div>
    </div>
</section>

{{-- ══════════════════════════ MATERIALS ══════════════════════════ --}}
@if($materials->isNotEmpty())
<section class="section" id="bahan" style="background:var(--bg3);">
    <div class="container">
        <div class="section-label">Pilihan Bahan</div>
        <h2 style="font-size:clamp(36px,5vw,52px);font-weight:900;margin-bottom:48px;">Bahan Berkualitas Premium</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1px;background:var(--border);">
            @foreach($materials as $material)
            <div style="background:var(--bg3);padding:24px;">
                @if($material->image)
                <div style="width:100%;aspect-ratio:4/3;overflow:hidden;margin-bottom:16px;">
                    <img src="{{ asset('storage/'.$material->image) }}" alt="{{ $material->name }}" style="width:100%;height:100%;object-fit:cover;">
                </div>
                @else
                <div style="width:100%;aspect-ratio:4/3;background:var(--bg2);border:1px solid var(--border);margin-bottom:16px;display:flex;align-items:center;justify-content:center;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--border)" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                </div>
                @endif
                <div style="font-size:11px;color:var(--orange);text-transform:uppercase;letter-spacing:0.1em;font-weight:700;margin-bottom:4px;">{{ $material->category }}</div>
                <h3 style="font-size:20px;font-weight:800;margin-bottom:8px;">{{ $material->name }}</h3>
                @if($material->description)
                <p style="font-size:12px;color:var(--text-muted);line-height:1.5;margin-bottom:12px;">{{ $material->description }}</p>
                @endif
                @if($material->price_start)
                <div style="font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:700;color:var(--orange);">
                    Mulai Rp {{ number_format($material->price_start, 0, ',', '.') }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════ PORTFOLIO ══════════════════════════ --}}
@if($portfolios->isNotEmpty())
<section class="section" id="portofolio">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:48px;">
            <div>
                <div class="section-label">Portofolio</div>
                <h2 style="font-size:clamp(36px,5vw,52px);font-weight:900;">Hasil Produksi Kami</h2>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1px;background:var(--border);">
            @foreach($portfolios as $portfolio)
            <div style="background:var(--bg);overflow:hidden;position:relative;group;">
                <div style="width:100%;aspect-ratio:4/3;overflow:hidden;background:var(--bg3);">
                    @if($portfolio->image)
                    <img src="{{ asset('storage/'.$portfolio->image) }}" alt="{{ $portfolio->title }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:14px;">No Image</div>
                    @endif
                </div>
                <div style="padding:20px;">
                    @if($portfolio->category)
                    <div style="font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--orange);margin-bottom:8px;">{{ $portfolio->category }}</div>
                    @endif
                    <h3 style="font-size:20px;font-weight:800;margin-bottom:8px;">{{ $portfolio->title }}</h3>
                    @if($portfolio->description)
                    <p style="font-size:13px;color:var(--text-muted);line-height:1.5;">{{ Str::limit($portfolio->description, 80) }}</p>
                    @endif
                    @if($portfolio->is_featured)
                    <span style="display:inline-block;margin-top:12px;background:var(--orange);font-size:10px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:3px 8px;color:#fff;">Featured</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════ TESTIMONIALS ══════════════════════════ --}}
@if($testimonials->isNotEmpty())
<section class="section" id="testimoni" style="background:var(--bg3);">
    <div class="container">
        <div style="text-align:center;margin-bottom:48px;">
            <div class="section-label" style="justify-content:center;">Testimoni</div>
            <h2 style="font-size:clamp(36px,5vw,52px);font-weight:900;">Kata Pelanggan Kami</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1px;background:var(--border);">
            @foreach($testimonials as $testimonial)
            <div style="background:var(--bg3);padding:32px;">
                <div style="display:flex;gap:2px;margin-bottom:16px;">
                    @for($i=1;$i<=5;$i++)
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ $i <= $testimonial->rating ? '#f97316' : '#2a2a2a' }}"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    @endfor
                </div>
                <p style="font-size:14px;line-height:1.7;color:var(--text-muted);margin-bottom:24px;font-style:italic;">"{{ $testimonial->review }}"</p>
                <div style="display:flex;align-items:center;gap:12px;">
                    @if($testimonial->customer_photo)
                    <img src="{{ asset('storage/'.$testimonial->customer_photo) }}" alt="{{ $testimonial->customer_name }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                    @else
                    <div style="width:40px;height:40px;border-radius:50%;background:var(--orange);display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:900;color:#fff;">{{ substr($testimonial->customer_name, 0, 1) }}</div>
                    @endif
                    <div>
                        <div style="font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;color:#fff;">{{ $testimonial->customer_name }}</div>
                        @if($testimonial->customer_position)
                        <div style="font-size:11px;color:var(--text-muted);">{{ $testimonial->customer_position }}</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════ SERVICE AREAS ══════════════════════════ --}}
@if($service_areas->isNotEmpty())
<section class="section" id="area">
    <div class="container">
        <div style="text-align:center;margin-bottom:48px;">
            <div class="section-label" style="justify-content:center;">Area Layanan</div>
            <h2 style="font-size:clamp(36px,5vw,52px);font-weight:900;">Melayani Seluruh Indonesia</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:32px;">
            @foreach($service_areas as $region => $areas)
            <div>
                <div style="font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--orange);border-bottom:1px solid var(--border);padding-bottom:12px;margin-bottom:16px;">{{ $region }}</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    @foreach($areas as $area)
                    <span style="font-size:13px;color:var(--text-muted);background:var(--bg3);border:1px solid var(--border);padding:6px 14px;">{{ $area->name }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════ TRUST POINTS ══════════════════════════ --}}
@if($trust_points->isNotEmpty())
<section class="section" style="background:var(--bg3);">
    <div class="container">
        <div style="text-align:center;margin-bottom:48px;">
            <div class="section-label" style="justify-content:center;">Kenapa Kami</div>
            <h2 style="font-size:clamp(36px,5vw,52px);font-weight:900;">Keunggulan Amanah DZ</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1px;background:var(--border);">
            @foreach($trust_points as $point)
            <div style="background:var(--bg3);padding:32px;">
                <div style="width:48px;height:48px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                </div>
                <h3 style="font-size:22px;font-weight:800;margin-bottom:12px;">{{ $point->title }}</h3>
                @if($point->description)
                <p style="font-size:13px;color:var(--text-muted);line-height:1.6;">{{ $point->description }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════ CONTACTS ══════════════════════════ --}}
@if($contacts->isNotEmpty())
<section class="section" id="kontak">
    <div class="container">
        <div style="text-align:center;margin-bottom:48px;">
            <div class="section-label" style="justify-content:center;">Hubungi Kami</div>
            <h2 style="font-size:clamp(36px,5vw,52px);font-weight:900;">Siap Melayani Anda</h2>
            <p style="font-size:15px;color:var(--text-muted);margin-top:16px;">Pilih divisi yang sesuai dengan kebutuhan Anda</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:1px;background:var(--border);max-width:900px;margin:0 auto;">
            @foreach($contacts as $contact)
            <div style="background:var(--bg3);padding:32px;text-align:center;">
                <div style="width:60px;height:60px;background:var(--bg2);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" style="color:var(--orange);"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                </div>
                <div style="font-size:12px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--orange);margin-bottom:8px;">{{ $contact->division }}</div>
                <div style="font-family:'Barlow Condensed',sans-serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:16px;">{{ $contact->contact_name }}</div>
                <a href="https://wa.me/{{ $contact->whatsapp_number }}" target="_blank" class="btn btn-green" style="width:100%;justify-content:center;font-size:13px;">
                    Chat WhatsApp
                </a>
                @if($contact->email)
                <div style="margin-top:12px;font-size:12px;color:var(--text-muted);">{{ $contact->email }}</div>
                @endif
            </div>
            @endforeach
        </div>

        @if($settings->address)
        <div style="text-align:center;margin-top:48px;padding:32px;border:1px solid var(--border);max-width:500px;margin-left:auto;margin-right:auto;">
            <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--orange);margin-bottom:12px;">Alamat Workshop</div>
            <div style="font-size:15px;color:var(--text-muted);line-height:1.7;">{{ $settings->address }}</div>
        </div>
        @endif
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('calc-btn');
    const result = document.getElementById('calc-result');
    const error = document.getElementById('calc-error');

    function formatRp(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    if (btn) {
        btn.addEventListener('click', async function () {
            const serviceId  = document.getElementById('calc-service').value;
            const materialId = document.getElementById('calc-material').value;
            const qty        = document.getElementById('calc-qty').value;

            result.style.display = 'none';
            error.style.display  = 'none';

            if (!serviceId || !materialId || !qty) {
                error.style.display = 'block';
                error.textContent = 'Silakan pilih layanan, bahan, dan masukkan jumlah.';
                return;
            }

            btn.textContent = 'Menghitung...';
            btn.disabled = true;

            try {
                const res = await fetch('{{ route("calculator.calculate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ service_id: serviceId, material_id: materialId, quantity: parseInt(qty) })
                });

                const data = await res.json();

                if (!data.success) {
                    error.style.display = 'block';
                    error.textContent = data.message || 'Kombinasi tidak tersedia. Silakan pilih yang lain.';
                } else {
                    document.getElementById('r-base').textContent    = formatRp(data.base_price);
                    document.getElementById('r-disc').textContent    = data.discount_pct > 0 ? data.discount_pct + '% (' + formatRp(data.discount) + ')' : '-';
                    document.getElementById('r-peritem').textContent = formatRp(data.price_per_item);
                    document.getElementById('r-total').textContent   = formatRp(data.total);

                    const waLink = document.getElementById('r-wa-link');
                    if (waLink) {
                        const svcName = document.getElementById('calc-service').options[document.getElementById('calc-service').selectedIndex].text;
                        const matName = document.getElementById('calc-material').options[document.getElementById('calc-material').selectedIndex].text;
                        const msg = encodeURIComponent(`Halo, saya ingin order:\nLayanan: ${svcName}\nBahan: ${matName}\nJumlah: ${qty} pcs\nTotal: ${formatRp(data.total)}`);
                        waLink.href = `https://wa.me/{{ $settings->whatsapp_primary ?? '' }}?text=${msg}`;
                    }
                    result.style.display = 'block';
                }
            } catch (e) {
                error.style.display = 'block';
                error.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
            } finally {
                btn.textContent = 'Hitung Harga';
                btn.disabled = false;
            }
        });
    }
});
</script>
@endpush

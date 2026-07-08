@extends('layouts.app')

@section('title', $brand->name . ' - SAGIA')

@section('meta_description', $brand->description ? strip_tags($brand->description) : 'Pelajari lebih lanjut tentang ' . $brand->name . ' — bagian dari PT Sandi Grup Indonesia (SAGIA).')
@section('og_image', $brand->logo_path ? asset('storage/' . $brand->logo_path) : '')

@section('styles')
<style>
    .detail-hero {
        position: relative;
        background: linear-gradient(135deg, #f5f6ff 0%, #eeeffa 100%);
        padding: 3rem 0 5rem;
        overflow: hidden;
    }
    .detail-hero::before {
        content: '';
        position: absolute; inset: 0;
        background-image:
            radial-gradient(circle at 20% 50%, rgba(59,63,207,0.04) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(99,102,241,0.03) 0%, transparent 50%);
        pointer-events: none;
    }
    .detail-hero::after {
        content: '';
        position: absolute; inset: 0;
        background-image: repeating-linear-gradient(0deg, transparent, transparent 40px, rgba(59,63,207,0.02) 40px, rgba(59,63,207,0.02) 41px);
        pointer-events: none;
    }

    .breadcrumb {
        display: flex; align-items: center; gap: 0.5rem;
        font-size: 0.8rem; font-weight: 500; color: var(--muted);
        margin-bottom: 2.5rem; position: relative; z-index: 1;
    }
    .breadcrumb a { color: var(--muted); transition: color 0.2s; text-decoration: none; }
    .breadcrumb a:hover { color: var(--primary); }
    .breadcrumb span { color: var(--fg); }

    .hero-grid {
        display: grid;
        grid-template-columns: 1fr 1.4fr;
        gap: 3rem;
        align-items: center;
        position: relative; z-index: 1;
    }

    .hero-logo-wrap {
        display: flex; justify-content: center;
    }
    .hero-logo {
        width: 100%; max-width: 320px; aspect-ratio: 1;
        border-radius: 1.5rem;
        object-fit: contain;
        background: rgba(255,255,255,0.95);
        box-shadow:
            0 0 0 1px rgba(0,0,0,0.04),
            0 4px 24px rgba(0,0,0,0.08),
            0 0 40px rgba(59,63,207,0.08);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .hero-logo:hover {
        transform: scale(1.02) translateY(-4px);
        box-shadow:
            0 0 0 1px rgba(0,0,0,0.06),
            0 8px 32px rgba(0,0,0,0.12),
            0 0 60px rgba(59,63,207,0.12);
    }
    .hero-logo-placeholder {
        width: 100%; max-width: 320px; aspect-ratio: 1;
        border-radius: 1.5rem;
        background: linear-gradient(135deg, var(--secondary), #e2e2f0);
        border: 1px solid var(--border);
        display: flex; align-items: center; justify-content: center;
        font-size: 4rem; font-weight: 800; color: var(--muted);
        box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    }

    .hero-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        color: var(--fg);
        letter-spacing: -0.03em;
    }
    .hero-tagline {
        font-size: 1.05rem;
        font-weight: 400;
        color: var(--muted);
        margin-top: 0.75rem;
        line-height: 1.6;
        max-width: 32rem;
    }
    .hero-sector {
        display: inline-flex; align-items: center; gap: 0.4rem;
        margin-top: 1rem;
        font-size: 0.8rem; font-weight: 500;
        color: var(--muted);
        background: var(--secondary);
        padding: 0.35rem 1rem;
        border-radius: 9999px;
        border: 1px solid var(--border);
    }

    /* ------------------------------------------------------------------ */
    /*  Content section                                                    */
    /* ------------------------------------------------------------------ */
    .detail-content {
        background: var(--bg);
        padding: 4rem 0;
    }

    .content-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 1.25rem;
        padding: 2.5rem;
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04), 0 0 0 1px rgba(0,0,0,0.02);
    }
    .content-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .content-card p {
        color: var(--fg);
        font-size: 1rem;
        line-height: 1.8;
    }
    .content-card p + p {
        margin-top: 1rem;
    }

    .content-card-header {
        display: flex; align-items: center; gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .content-card-header svg {
        width: 28px; height: 28px;
        color: var(--primary);
        flex-shrink: 0;
    }
    .content-card-header h3 {
        font-family: 'Poppins', sans-serif;
        font-size: 1.2rem; font-weight: 700;
        color: var(--fg);
    }

    .deco-divider {
        display: flex; align-items: center; justify-content: center;
        gap: 0.75rem;
        margin: 2rem 0;
        opacity: 0.3;
    }
    .deco-divider .dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--primary);
    }
    .deco-divider .dot:nth-child(2) { opacity: 0.6; }
    .deco-divider .dot:nth-child(3) { opacity: 0.3; }

    .deco-icon-row {
        display: flex; justify-content: center;
        gap: 2.5rem;
        margin: 2.5rem 0;
    }
    .deco-icon-item {
        display: flex; flex-direction: column; align-items: center;
        gap: 0.5rem;
        cursor: default;
        position: relative;
    }
.deco-icon-item::before {
        content: '';
        position: absolute;
        width: 64px; height: 64px;
        border-radius: 50%;
        background: rgba(59,63,207,0.06);
        top: 50%; left: 50%;
        transform: translate(-50%, -50%) scale(0);
        transform-origin: center;
        transition: transform 0.35s ease, background 0.35s ease;
        pointer-events: none;
        will-change: transform;
    }
    .deco-icon-item:hover::before {
        transform: translate(-50%, -50%) scale(1);
        background: rgba(59,63,207,0.1);
    }

    .deco-icon-item svg {
        width: 40px; height: 40px;
        color: var(--primary);
        opacity: 0.4;
        transition: opacity 0.35s ease, transform 0.35s ease;
        will-change: transform;
        position: relative;
        z-index: 1;
    }
    .deco-icon-item:hover svg {
        opacity: 1;
        transform: scale(1.25);
    }

    .deco-icon-item span {
        font-size: 0.7rem;
        font-weight: 500;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        transition: color 0.35s ease;
        position: relative;
        z-index: 1;
    }
    .deco-icon-item:hover span {
        color: var(--primary);
    }

    /* ------------------------------------------------------------------ */
    /*  CTA section                                                        */
    /* ------------------------------------------------------------------ */
    .cta-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
        justify-content: center;
        margin-top: 2.5rem;
    }

    .btn-primary {
        display: inline-flex; align-items: center; gap: 0.6rem;
        padding: 0.9rem 2.2rem;
        border-radius: 9999px;
        font-size: 0.95rem; font-weight: 600;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: #fff;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        box-shadow: 0 4px 16px rgba(79,70,229,0.3);
    }
    .btn-primary:hover {
        transform: scale(1.04) translateY(-1px);
        box-shadow: 0 8px 28px rgba(79,70,229,0.45);
    }
    .btn-primary svg {
        width: 18px; height: 18px;
        transition: transform 0.25s ease;
    }
    .btn-primary:hover svg {
        transform: translateX(3px) rotate(-5deg);
    }

    .btn-whatsapp {
        display: inline-flex; align-items: center; gap: 0.6rem;
        padding: 0.9rem 2rem;
        border-radius: 9999px;
        font-size: 0.95rem; font-weight: 600;
        background: #25D366;
        color: #fff;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        box-shadow: 0 4px 16px rgba(37,211,102,0.3);
    }
    .btn-whatsapp:hover {
        transform: scale(1.04) translateY(-1px);
        box-shadow: 0 8px 28px rgba(37,211,102,0.45);
    }
    .btn-whatsapp svg {
        width: 20px; height: 20px;
    }

    .btn-portfolio {
        display: inline-flex; align-items: center; gap: 0.6rem;
        padding: 0.9rem 2rem;
        border-radius: 9999px;
        font-size: 0.95rem; font-weight: 600;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        box-shadow: 0 4px 16px rgba(99,102,241,0.3);
    }
    .btn-portfolio:hover {
        transform: scale(1.04) translateY(-1px);
        box-shadow: 0 8px 28px rgba(99,102,241,0.45);
    }
    .btn-portfolio svg {
        width: 18px; height: 18px;
    }

    /* ── Modal ── */
    .modal-overlay {
        display: none;
        position: fixed; inset: 0;
        z-index: 9999;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(4px);
        align-items: center; justify-content: center;
        padding: 1rem;
    }
    .modal-overlay.open { display: flex; }
    .modal-content {
        background: #fff;
        border-radius: 1.25rem;
        max-width: 900px; width: 100%;
        max-height: 85vh;
        overflow-y: auto;
        padding: 2rem;
        box-shadow: 0 24px 48px rgba(0,0,0,0.2);
        position: relative;
    }
    .modal-close {
        position: absolute; top: 1rem; right: 1rem;
        width: 36px; height: 36px;
        border-radius: 50%;
        border: none;
        background: var(--secondary);
        color: var(--fg);
        font-size: 1.25rem;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.2s;
    }
    .modal-close:hover { background: #e0e0e8; }
    .modal-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.4rem; font-weight: 700;
        margin-bottom: 1.5rem;
        padding-right: 2rem;
    }

    /* ── Portfolio list in modal ── */
    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }
    .portfolio-card {
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .portfolio-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .portfolio-card img {
        width: 100%; height: 150px;
        object-fit: cover;
    }
    .portfolio-card-body {
        padding: 0.75rem;
    }
    .portfolio-card-body p {
        font-size: 0.85rem;
        color: var(--muted);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* ── Portfolio detail ── */
    .portfolio-detail { display: none; }
    .portfolio-detail.active { display: block; }
    .portfolio-detail img {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .portfolio-detail img:hover {
        transform: scale(1.01);
    }
    .portfolio-detail p {
        margin-top: 1rem;
        font-size: 1rem;
        line-height: 1.7;
        color: var(--fg);
    }
    .portfolio-back {
        display: inline-flex; align-items: center; gap: 0.4rem;
        margin-bottom: 1rem;
        color: var(--primary);
        cursor: pointer;
        font-size: 0.9rem; font-weight: 500;
        border: none; background: none;
        padding: 0;
    }
    .portfolio-back:hover { text-decoration: underline; }

    /* ── Lightbox ── */
    .lightbox {
        display: none;
        position: fixed; inset: 0;
        z-index: 99999;
        background: rgba(0,0,0,0.9);
        align-items: center; justify-content: center;
        padding: 2rem;
    }
    .lightbox.open { display: flex; }
    .lightbox img {
        max-width: 90vw;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 0.5rem;
    }
    .lightbox-nav {
        position: absolute;
        top: 50%; transform: translateY(-50%);
        width: 48px; height: 48px;
        border-radius: 50%;
        border: none;
        background: rgba(255,255,255,0.15);
        color: #fff;
        font-size: 1.5rem;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.2s;
    }
    .lightbox-nav:hover { background: rgba(255,255,255,0.3); }
    .lightbox-prev { left: 1rem; }
    .lightbox-next { right: 1rem; }
    .lightbox-close {
        position: absolute; top: 1rem; right: 1rem;
        width: 40px; height: 40px;
        border-radius: 50%;
        border: none;
        background: rgba(255,255,255,0.15);
        color: #fff;
        font-size: 1.5rem;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.2s;
    }
    .lightbox-close:hover { background: rgba(255,255,255,0.3); }
    .lightbox-counter {
        position: absolute; bottom: 1.5rem; left: 50%; transform: translateX(-50%);
        color: rgba(255,255,255,0.7);
        font-size: 0.85rem;
        font-weight: 500;
    }

    /* ------------------------------------------------------------------ */
    /*  Responsive                                                         */
    /* ------------------------------------------------------------------ */
    @media (max-width: 768px) {
        .detail-hero { padding: 2rem 0 3rem; }
        .hero-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .hero-logo { max-width: 200px; }
        .hero-logo-placeholder { max-width: 200px; }
        .hero-title { font-size: clamp(2rem, 8vw, 2.8rem); }
        .content-card { padding: 1.5rem; }
        .deco-icon-row { gap: 1.5rem; flex-wrap: wrap; }
        .cta-wrap { flex-direction: column; align-items: stretch; }
        .btn-primary, .btn-whatsapp { justify-content: center; }
    }
    @media (max-width: 480px) {
        .hero-logo { max-width: 160px; }
        .breadcrumb { font-size: 0.7rem; }
        .detail-hero { padding: 1.5rem 0 2.5rem; }
    }
</style>
@endsection

@section('content')

{{-- Hero --}}
<section class="detail-hero">
    <div class="container">
        <nav class="breadcrumb" data-animate>
            <a href="{{ route('home') }}">Beranda</a>
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('business-sectors.index') }}">Layanan</a>
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            <span>{{ $brand->name }}</span>
        </nav>

        <div class="hero-grid">
            <div class="hero-logo-wrap" data-animate>
                @if($brand->logo_path)
                    <img class="hero-logo"
                         src="{{ asset('storage/' . $brand->logo_path) }}"
                         alt="{{ $brand->name }}">
                @else
                    <div class="hero-logo-placeholder">
                        {{ strtoupper(substr($brand->name, 0, 2)) }}
                    </div>
                @endif
            </div>

            <div data-animate style="transition-delay:0.15s">
                <h1 class="hero-title">{{ $brand->name }}</h1>
                @if($brand->tagline)
                    <p class="hero-tagline">{{ $brand->tagline }}</p>
                @endif
                @if($brand->sector)
                    <div class="hero-sector">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $brand->sector->name }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Content --}}
<section class="detail-content">
    <div class="container">
        @if($brand->content || $brand->description)
            @php
                $paragraphs = $brand->content
                    ? array_filter(explode("\n", $brand->content))
                    : [$brand->description];
            @endphp

            @foreach($paragraphs as $i => $para)
                @if(trim($para))
                    <div class="content-card" data-animate style="transition-delay:{{ $i * 0.08 }}s">
                        @if($i === 0)
                            <div class="content-card-header">
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                <h3>Tentang {{ $brand->name }}</h3>
                            </div>
                        @endif

                        <p>{{ trim($para) }}</p>
                    </div>

                    {{-- Decorative divider between cards --}}
                    @if($i < count($paragraphs) - 1 && trim($paragraphs[$i + 1] ?? ''))
                        <div class="deco-divider" data-animate>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                        </div>
                    @endif
                @endif
            @endforeach

            {{-- CTA --}}
            <div class="cta-wrap" data-animate>
                @if($portfolios->isNotEmpty())
                    <button onclick="openPortfolioModal()"
                            class="btn-portfolio">
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                        Lihat Portofolio
                    </button>
                @endif
                @if($brand->website_url)
                    <a href="{{ $brand->website_url }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn-primary">
                        Kunjungi Website Resmi
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                @endif
                @if($brand->whatsapp)
                    <a href="https://wa.me/{{ $brand->whatsapp }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn-whatsapp">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/><path d="M16.5 13.5c-.33-.16-.87-.42-1-.5-.16-.1-.28-.16-.4 0-.12.16-.46.64-.56.78-.1.12-.2.14-.38.05a5.67 5.67 0 01-2.13-1.32 5.67 5.67 0 01-1.32-2.13c-.08-.18-.04-.28.06-.38.1-.1.3-.34.44-.52.14-.18.19-.32.28-.53.08-.22.04-.4-.02-.56-.06-.16-.5-1.22-.7-1.68-.18-.44-.36-.38-.5-.38h-.42a.84.84 0 00-.6.28 2.55 2.55 0 00-.78 1.86 4.5 4.5 0 00.96 2.4 10.32 10.32 0 003.9 3.33 4.5 4.5 0 002.4.96 2.55 2.55 0 001.86-.78.84.84 0 00.28-.6V14c0-.14-.04-.24-.14-.3-.14-.1-.62-.3-.96-.45l.1.25z"/></svg>
                        Hubungi WhatsApp
                    </a>
                @endif
            </div>

            {{-- Decorative icon row --}}
            <div class="deco-icon-row" data-animate>
                <div class="deco-icon-item">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 6v12M6 12h12"/></svg>
                    <span>Creative</span>
                </div>
                <div class="deco-icon-item">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M2 4a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V4z"/><path d="M8 22h8"/><path d="M12 18v4"/></svg>
                    <span>Digital</span>
                </div>
                <div class="deco-icon-item">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11M8 14v3m4-3v3m4-3v3"/></svg>
                    <span>Hospitality</span>
                </div>
                <div class="deco-icon-item">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 22V12m0 0a7 7 0 007-7h-7m0 0a7 7 0 00-7 7h7z"/></svg>
                    <span>Agriculture</span>
                </div>
                <div class="deco-icon-item">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c.896.248 1.783.52 2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/></svg>
                    <span>Education</span>
                </div>
            </div>
        @else
            <div class="content-card" data-animate>
                <div class="content-card-header">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <h3>Tentang {{ $brand->name }}</h3>
                </div>
                <p>Tidak ada deskripsi tersedia.</p>
            </div>

            <div class="cta-wrap" data-animate>
                @if($portfolios->isNotEmpty())
                    <button onclick="openPortfolioModal()"
                            class="btn-portfolio">
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                        Lihat Portofolio
                    </button>
                @endif
                @if($brand->website_url)
                    <a href="{{ $brand->website_url }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn-primary">
                        Kunjungi Website Resmi
                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                @endif
                @if($brand->whatsapp)
                    <a href="https://wa.me/{{ $brand->whatsapp }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn-whatsapp">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/><path d="M16.5 13.5c-.33-.16-.87-.42-1-.5-.16-.1-.28-.16-.4 0-.12.16-.46.64-.56.78-.1.12-.2.14-.38.05a5.67 5.67 0 01-2.13-1.32 5.67 5.67 0 01-1.32-2.13c-.08-.18-.04-.28.06-.38.1-.1.3-.34.44-.52.14-.18.19-.32.28-.53.08-.22.04-.4-.02-.56-.06-.16-.5-1.22-.7-1.68-.18-.44-.36-.38-.5-.38h-.42a.84.84 0 00-.6.28 2.55 2.55 0 00-.78 1.86 4.5 4.5 0 00.96 2.4 10.32 10.32 0 003.9 3.33 4.5 4.5 0 002.4.96 2.55 2.55 0 001.86-.78.84.84 0 00.28-.6V14c0-.14-.04-.24-.14-.3-.14-.1-.62-.3-.96-.45l.1.25z"/></svg>
                        Hubungi WhatsApp
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

{{-- Modal Portofolio --}}
<div class="modal-overlay" id="portfolioModal" onclick="if(event.target===this)closePortfolioModal()">
    <div class="modal-content">
        <button class="modal-close" onclick="closePortfolioModal()">&times;</button>
        <h2 class="modal-title">Portofolio {{ $brand->name }}</h2>

        <div class="portfolio-grid" id="portfolioGrid">
            @foreach ($portfolios as $index => $pf)
                <div class="portfolio-card" onclick="showPortfolioDetail({{ $index }})">
                    @if ($pf->main_image_path)
                        <img src="{{ asset('storage/' . $pf->main_image_path) }}" alt="">
                    @endif
                    <div class="portfolio-card-body">
                        <p>{{ Str::limit($pf->description, 100) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        @foreach ($portfolios as $index => $pf)
            <div class="portfolio-detail" id="portfolioDetail{{ $index }}">
                <button class="portfolio-back" onclick="showPortfolioGrid()">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    Kembali
                </button>
                @if ($pf->main_image_path)
                    <img src="{{ asset('storage/' . $pf->main_image_path) }}"
                         alt=""
                         onclick="openLightbox({{ $index }})"
                         style="cursor:pointer">
                @endif
                @if ($pf->description)
                    <p>{{ $pf->description }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>

{{-- Lightbox --}}
<div class="lightbox" id="lightbox" onclick="if(event.target===this)closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <button class="lightbox-nav lightbox-prev" onclick="changeLightbox(-1)">&#8249;</button>
    <img id="lightboxImg" src="" alt="">
    <button class="lightbox-nav lightbox-next" onclick="changeLightbox(1)">&#8250;</button>
    <div class="lightbox-counter" id="lightboxCounter"></div>
</div>

<script>
var portfolios = @json($portfolios->map(fn($pf) => [
    'main_image' => $pf->main_image_path ? asset('storage/' . $pf->main_image_path) : null,
    'images' => $pf->images->map(fn($img) => asset('storage/' . $img->image_path))->toArray(),
])->values());

var currentPortfolioIndex = 0;
var currentLightboxIndex = 0;
var lightboxImages = [];

function openPortfolioModal() {
    document.getElementById('portfolioModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closePortfolioModal() {
    document.getElementById('portfolioModal').classList.remove('open');
    document.body.style.overflow = '';
    showPortfolioGrid();
}

function showPortfolioGrid() {
    document.querySelectorAll('.portfolio-detail').forEach(function(el) { el.classList.remove('active'); });
    document.getElementById('portfolioGrid').style.display = 'grid';
}

function showPortfolioDetail(index) {
    document.getElementById('portfolioGrid').style.display = 'none';
    document.querySelectorAll('.portfolio-detail').forEach(function(el) { el.classList.remove('active'); });
    document.getElementById('portfolioDetail' + index).classList.add('active');
    currentPortfolioIndex = index;
}

function openLightbox(portfolioIndex) {
    var pf = portfolios[portfolioIndex];
    var images = [];
    if (pf.main_image) images.push(pf.main_image);
    pf.images.forEach(function(img) { images.push(img); });
    lightboxImages = images;
    currentLightboxIndex = 0;
    currentPortfolioIndex = portfolioIndex;
    showLightboxImage();
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
}

function showLightboxImage() {
    if (lightboxImages.length === 0) return;
    document.getElementById('lightboxImg').src = lightboxImages[currentLightboxIndex];
    document.getElementById('lightboxCounter').textContent = (currentLightboxIndex + 1) + ' / ' + lightboxImages.length;
}

function changeLightbox(direction) {
    currentLightboxIndex += direction;
    if (currentLightboxIndex < 0) currentLightboxIndex = lightboxImages.length - 1;
    if (currentLightboxIndex >= lightboxImages.length) currentLightboxIndex = 0;
    showLightboxImage();
}
</script>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var elements = document.querySelectorAll('[data-animate]');
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.style.transition = 'opacity 0.7s ease-out, transform 0.7s ease-out';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        elements.forEach(function (el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            observer.observe(el);
        });
    });
</script>
@endsection

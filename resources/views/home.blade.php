@extends('layouts.app')

@section('title', ($companyProfile?->name ?? 'SAGIA') . ' - PT. Sandi Grup Indonesia')

@section('meta_description', 'PT Sandi Grup Indonesia (SAGIA) — perusahaan holding yang menghadirkan solusi bisnis inovatif di bidang edukasi, teknologi, farming, dan digital marketing.')
@section('og_image', $companyProfile?->logo_path ? asset('storage/' . $companyProfile->logo_path) : '')

@section('styles')
<style>
    /* Hero */
    .hero {
        background-color: #efefF4;
        background-image: repeating-linear-gradient(135deg, #f2f2f7 0px, #f2f2f7 2px, #e9e9f0 2px, #e9e9f0 60px);
        position: relative;
        overflow: hidden;
    }
    .hero::after {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(59,63,207,0.08) 0%, transparent 60%);
        pointer-events: none;
        z-index: 0;
        transition: background 0.05s;
    }
    .hero-inner { max-width: 72rem; margin: 0 auto; padding: 5rem 1.5rem 7rem; position: relative; z-index: 1; }
    .hero h1 { font-size: clamp(3rem, 8vw, 5rem); font-weight: 800; letter-spacing: -0.04em; color: var(--primary); line-height: 1; }
    .hero-sub { margin-top: 0.25rem; font-size: 0.875rem; font-weight: 500; color: var(--muted); }
    .hero-desc { margin-top: 1.5rem; max-width: 38rem; font-size: 1.1rem; font-weight: 500; color: rgba(26,26,46,0.75); line-height: 1.7; }

    /* Text stagger */
    @keyframes letter-in {
        0% { opacity: 0; transform: translateY(40px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .hero-letter {
        display: inline-block;
        opacity: 0;
        transform: translateY(40px);
        animation: letter-in 0.6s ease-out forwards;
    }

    /* Intro */
    .intro h2 { font-size: clamp(1.75rem, 4vw, 2.25rem); font-weight: 700; }
    .intro p { margin-top: 1.25rem; max-width: 48rem; font-size: 1rem; color: var(--muted); line-height: 1.75; }
    .intro-link { margin-top: 1.25rem; display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600; color: var(--primary); transition: opacity 0.2s; }
    .intro-link:hover { opacity: 0.75; }
    .intro-link svg { transition: transform 0.3s ease; }
    .intro-link:hover svg { transform: translateX(4px); }

    /* Businesses */
    .businesses-grid { margin-top: 2.5rem; display: flex; flex-wrap: wrap; justify-content: center; gap: 1.5rem; }
    .businesses-grid > * { flex: 0 0 calc((100% - 3 * 1.5rem) / 4); }
    .biz-card { background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25); border-radius: 1rem; padding: 1.5rem; display: flex; flex-direction: column; transition: transform 0.3s ease, box-shadow 0.3s ease; will-change: transform; backface-visibility: hidden; }
    .biz-card-header { display: flex; align-items: center; gap: 0.75rem; }
    .biz-initials { width: 44px; height: 44px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.875rem; flex-shrink: 0; }
    .biz-initials.red    { background: rgba(254,226,226,0.3); color: #fca5a5; }
    .biz-initials.blue   { background: rgba(219,234,254,0.3); color: #93c5fd; }
    .biz-initials.green  { background: rgba(209,250,229,0.3); color: #6ee7b7; }
    .biz-initials.lime   { background: rgba(236,252,203,0.3); color: #bef264; }
    .biz-initials.amber  { background: rgba(254,243,199,0.3); color: #fcd34d; }
    .biz-logo { width: 56px; height: 56px; border-radius: 0.75rem; object-fit: contain; flex-shrink: 0; background: #ffffff; }
    .biz-name { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1rem; color: #ffffff; line-height: 1.2; }
    .biz-tagline { font-size: 0.75rem; font-weight: 500; color: rgba(255,255,255,0.6); margin-top: 0.1rem; }
    @media (max-width: 1024px) {
        .businesses-grid > * { flex: 0 0 calc((100% - 1.5rem) / 2); }
    }
    @media (max-width: 640px) {
        .hero-inner { padding: 3rem 1.5rem 4rem; }
        .businesses-grid > * { flex: 0 0 100%; }
    }
</style>
@endsection

@section('content')

{{-- Hero --}}
<section class="hero">
    <div class="deco-blob" style="width:500px;height:500px;background:rgba(59,63,207,0.04);top:-200px;left:-100px;animation:float-slow 14s ease-in-out infinite;"></div>
    <div class="deco-blob" style="width:400px;height:400px;background:rgba(99,102,241,0.03);bottom:-150px;right:-80px;animation:float-slower 18s ease-in-out infinite;"></div>
    <div class="deco-blob" style="width:250px;height:250px;background:rgba(59,63,207,0.03);top:20%;right:15%;animation:float-slow 12s ease-in-out infinite reverse;"></div>
    <div class="hero-inner">
        <h1>
            <span class="hero-letter" style="animation-delay:0s">S</span>
            <span class="hero-letter" style="animation-delay:0.08s">A</span>
            <span class="hero-letter" style="animation-delay:0.16s">G</span>
            <span class="hero-letter" style="animation-delay:0.24s">I</span>
            <span class="hero-letter" style="animation-delay:0.32s">A</span>
        </h1>
        <p class="hero-sub" data-animate style="transition-delay:0.1s">PT Sandi Grup Indonesia</p>
        <p class="hero-desc" data-animate style="transition-delay:0.2s">
            Building sustainable business through innovation &amp; collaboration.<br>
            Focused on strategic growth &amp; long-term value.
        </p>
    </div>
</section>

{{-- Intro --}}
<section class="section">
    <div class="container intro">
        <h2 data-animate>Bidang bisnis kami dan layanan kami</h2>
        <p data-animate style="transition-delay:0.1s">
            <strong>PT Sandi Grup Indonesia</strong> menyediakan berbagai solusi dan layanan yang mendukung kebutuhan bisnis
            modern. Dengan mengutamakan kualitas, inovasi, dan keandalan, kami berkomitmen membantu pelanggan
            mencapai tujuan bisnis secara efektif dan berkelanjutan.
        </p>
        <a href="{{ route('business-sectors.index') }}" class="intro-link" data-animate style="transition-delay:0.2s">
            Learn more
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>
</section>

{{-- Ruang Lingkup --}}
<section class="section section-dark">
    <div class="container">
        <h2 style="font-size: clamp(1.75rem, 4vw, 2.25rem);" data-animate>Ruang Lingkup Kami :</h2>
        <div class="businesses-grid">
            @foreach($subsidiaries as $sub)
                @php
                    $colors = ['red','blue','green','lime','amber'];
                    $color = $colors[$loop->index % count($colors)];
                    $initials = strtoupper(substr($sub->name, 0, 2));
                @endphp
                <a href="{{ route('business-sectors.index') }}" class="biz-card" data-animate style="transition-delay:{{ $loop->index * 0.1 }}s">
                    <div class="biz-card-header">
                        @if($sub->logo_path)
                            <img class="biz-logo" src="{{ asset('storage/' . $sub->logo_path) }}" alt="{{ $sub->name }}">
                        @else
                            <div class="biz-initials {{ $color }}">{{ $initials }}</div>
                        @endif
                        <div>
                            <div class="biz-name">{{ $sub->name }}</div>
                            @if($sub->tagline)
                                <div class="biz-tagline">{{ $sub->tagline }}</div>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var heroEl = document.querySelector('.hero');
    if (heroEl) {
        heroEl.addEventListener('mousemove', function (e) {
            var rect = heroEl.getBoundingClientRect();
            heroEl.style.setProperty('--mouse-x', ((e.clientX - rect.left) / rect.width * 100) + '%');
            heroEl.style.setProperty('--mouse-y', ((e.clientY - rect.top) / rect.height * 100) + '%');
        });
    }

    var bizCards = document.querySelectorAll('.biz-card');
    bizCards.forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            var rect = card.getBoundingClientRect();
            var x = (e.clientX - rect.left) / rect.width - 0.5;
            var y = (e.clientY - rect.top) / rect.height - 0.5;
            card.style.transform = 'perspective(400px) rotateY(' + (x * 10) + 'deg) rotateX(' + (-y * 10) + 'deg) translateY(-6px)';
        });
        card.addEventListener('mouseleave', function () {
            card.style.transform = '';
        });
    });
});
</script>
@endsection

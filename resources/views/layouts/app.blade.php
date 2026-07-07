<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SAGIA - PT. Sandi Grup Indonesia')</title>
    <meta name="description" content="@yield('meta_description', $companyProfile->tagline ?? 'PT Sandi Grup Indonesia — Building sustainable business through innovation & collaboration.')">
    <meta property="og:title" content="@yield('title', 'SAGIA - PT. Sandi Grup Indonesia')">
    <meta property="og:description" content="@yield('meta_description', $companyProfile->tagline ?? 'PT Sandi Grup Indonesia — Building sustainable business through innovation & collaboration.')">
    <meta property="og:image" content="@yield('og_image', $companyProfile?->logo_path ? asset('storage/' . $companyProfile->logo_path) : '')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>S</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:       #3b3fcf;
            --primary-fg:    #ffffff;
            --bg:            #ffffff;
            --fg:            #1a1a2e;
            --muted:         #6b7280;
            --secondary:     #f4f4f8;
            --card:          #ffffff;
            --border:        #e5e7eb;
            --radius:        0.625rem;
        }

        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--fg); line-height: 1.6; }
        h1,h2,h3,h4 { font-family: 'Poppins', sans-serif; }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }

        /* ── NAVBAR ── */
        .navbar-wrap {
            position: sticky; top: 0; z-index: 50; width: 100%;
            padding: 0.75rem 1rem;
        }
        .navbar {
            max-width: 72rem; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(244,244,248,0.85);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 9999px;
            padding: 0.75rem 1.5rem;
        }
        .navbar-brand { display: flex; align-items: center; gap: 0.75rem; }
        .navbar-brand img { width: 32px; height: 32px; object-fit: contain; transform: scale(1.3); transform-origin: left center; transition: transform 0.3s ease; }
        .navbar-brand:hover img { transform: scale(1.4); }
        .navbar-brand span { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.35rem; color: var(--primary); }
        .navbar-nav { display: flex; gap: 2rem; }
        .navbar-nav a { font-size: 0.95rem; font-weight: 500; padding: 0.4rem 0; color: rgba(26,26,46,0.75); transition: color 0.2s; }
        .navbar-nav a:hover { color: var(--primary); }
        .navbar-nav .nav-btn {
            background: var(--primary); color: var(--primary-fg) !important;
            padding: 0.4rem 1.2rem; border-radius: 9999px;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }
        .navbar-nav .nav-btn:hover { background: #2d31b5; transform: scale(1.05); box-shadow: 0 4px 12px rgba(59,63,207,0.35); }
        .navbar-toggle { display: none; background: none; border: none; cursor: pointer; padding: 0.4rem; }
        .mobile-nav { display: none; max-width: 72rem; margin: 0.5rem auto 0; background: var(--bg); border: 1px solid var(--border); border-radius: 1rem; padding: 0.75rem; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .mobile-nav a { display: block; padding: 0.625rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; color: rgba(26,26,46,0.75); transition: background 0.2s, color 0.2s; }
        .mobile-nav a:hover { background: var(--secondary); color: var(--primary); }
        .mobile-nav .nav-btn-mobile {
            background: var(--primary); color: var(--primary-fg) !important;
            text-align: center; padding: 0.625rem 1rem; border-radius: 9999px;
            margin-top: 0.25rem; transition: background 0.2s, transform 0.2s;
        }
        .mobile-nav .nav-btn-mobile:hover { background: #2d31b5; transform: scale(1.02); }
        .mobile-nav.open { display: block; }

        /* ── FOOTER ── */
        footer { border-top: 1px solid var(--border); background: var(--bg); }
        .footer-inner { max-width: 72rem; margin: 0 auto; padding: 2rem 1.5rem; display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: space-between; }
        .footer-brand h3 { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.1rem; }
        .footer-brand p { margin-top: 0.25rem; font-size: 0.875rem; color: var(--muted); max-width: 18rem; }
        .footer-links { display: grid; grid-template-columns: repeat(3, auto); gap: 1.5rem; }
        .footer-col h4 { font-size: 0.875rem; font-weight: 600; margin-bottom: 0.4rem; }
        .footer-col a, .footer-col li { font-size: 0.875rem; color: var(--muted); list-style: none; }
        .footer-col a { display: inline-flex; align-items: center; gap: 0.4rem; transition: color 0.2s; }
        .footer-col a:hover { color: var(--primary); }
        .footer-socials { display: flex; gap: 0.75rem; }
        .footer-copy { border-top: 1px solid var(--border); padding: 0.75rem; text-align: center; font-size: 0.75rem; color: var(--muted); }

        /* ── UTILITIES ── */
        .container { max-width: 72rem; margin: 0 auto; padding: 0 1.5rem; }
        .section { padding: 4rem 0; }
        .section-dark { background: var(--primary); color: var(--primary-fg); }

        /* ── DECORATIVE EFFECTS ── */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-15px) rotate(2deg); }
            66% { transform: translateY(8px) rotate(-1deg); }
        }
        @keyframes float-slower {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(4deg); }
        }
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.8; }
        }
        .section-glow {
            position: relative;
            overflow: hidden;
        }
        .section-glow::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                radial-gradient(ellipse at 20% 40%, rgba(59,63,207,0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 60%, rgba(99,102,241,0.04) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        .section-glow > .container { position: relative; z-index: 1; }
        .deco-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }

        /* ── SCROLL ANIMATION ── */
        [data-animate] {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }
        [data-animate].animated {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .navbar-nav { display: none; }
            .navbar-toggle { display: flex; }
            .footer-links { grid-template-columns: repeat(2, auto); }
        }
        @media (max-width: 480px) {
            .footer-inner { flex-direction: column; }
            .footer-links { grid-template-columns: 1fr; }
        }
    </style>
    @yield('styles')
</head>
<body>

{{-- NAVBAR --}}
<div class="navbar-wrap">
    <div class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            <img src="{{ asset('storage/' . ($companyProfile?->logo_path ?? 'images/sagia-logo.png')) }}" alt="SAGIA logo">
            <span>SAGIA</span>
        </a>
        <nav class="navbar-nav">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('business-sectors.index') }}">Layanan</a>
            <a href="{{ route('portofolio.index') }}">Portofolio</a>
            <a href="{{ route('contact.index') }}" class="nav-btn">Contact Us</a>
        </nav>
        <button class="navbar-toggle" onclick="toggleMenu()" aria-label="Toggle menu" aria-expanded="false">
            <svg id="icon-menu" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            <svg id="icon-close" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <div class="mobile-nav" id="mobileNav" role="navigation" aria-label="Navigasi mobile">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('business-sectors.index') }}">Layanan</a>
        <a href="{{ route('portofolio.index') }}">Portofolio</a>
        <a href="{{ route('contact.index') }}" class="nav-btn-mobile">Contact Us</a>
    </div>
</div>

<main>
    @yield('content')
</main>

{{-- FOOTER --}}
<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <h3>PT Sandi Grup Indonesia</h3>
            <p>Bertumbuh bersama membangun masa depan bersama.</p>
        </div>
        <div class="footer-links">
            <div class="footer-col">
                <h4>Office</h4>
                <a href="{{ $companyProfile?->maps_url ?? '#' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Maps
                </a>
            </div>
            <div class="footer-col">
                <h4>Follow us</h4>
                <div class="footer-socials">
                    <a href="{{ $companyProfile?->instagram_url ?? '#' }}" aria-label="Instagram" style="display:inline-flex;align-items:center;gap:0.4rem;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                        Instagram
                    </a>
                </div>
            </div>
            @php
                $waNumber = $companyProfile?->phone ? '62' . ltrim(preg_replace('/[^0-9]/', '', $companyProfile->phone), '0') : null;
            @endphp
            <div class="footer-col">
                <h4>Contact Us :</h4>
                <ul>
                    @if($waNumber)
                        <li><a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2A19.86 19.86 0 013.09 4.18 2 2 0 015.07 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L9.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            WhatsApp
                        </a></li>
                    @endif
                    <li><a href="mailto:{{ $companyProfile?->email }}">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        Email
                    </a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-copy">
        © {{ date('Y') }} PT Sandi Grup Indonesia. All rights reserved.
    </div>
</footer>

<script>
function toggleMenu() {
    const nav = document.getElementById('mobileNav');
    const btn = document.querySelector('.navbar-toggle');
    const iconMenu = document.getElementById('icon-menu');
    const iconClose = document.getElementById('icon-close');
    const isOpen = nav.classList.toggle('open');
    iconMenu.style.display = isOpen ? 'none' : 'block';
    iconClose.style.display = isOpen ? 'block' : 'none';
    if (btn) btn.setAttribute('aria-expanded', isOpen);
}

document.addEventListener('DOMContentLoaded', function () {
    var elements = document.querySelectorAll('[data-animate]');
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                entry.target.style.transitionDelay = '';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });
    elements.forEach(function (el) { observer.observe(el); });
});
</script>
@yield('scripts')
</body>
</html>

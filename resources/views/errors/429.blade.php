@extends('layouts.app')

@section('title', '429 - Terlalu Banyak Permintaan - SAGIA')

@section('content')
<section class="section" style="min-height:60vh;display:flex;align-items:center;">
    <div class="container" style="text-align:center;">
        <h1 style="font-size:clamp(6rem,15vw,10rem);font-weight:800;color:var(--primary);line-height:1;">429</h1>
        <h2 style="font-size:clamp(1.25rem,3vw,1.75rem);font-weight:700;margin-top:0.5rem;">Terlalu Banyak Permintaan</h2>
        <p style="margin-top:0.75rem;color:var(--muted);max-width:28rem;margin-inline:auto;">Anda terlalu sering mengirim permintaan. Silakan coba lagi nanti.</p>
        <a href="{{ route('home') }}" class="intro-link" style="margin-top:1.5rem;display:inline-flex;align-items:center;gap:0.5rem;font-size:0.875rem;font-weight:600;color:var(--primary);">
            Kembali ke Beranda
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>
</section>
@endsection

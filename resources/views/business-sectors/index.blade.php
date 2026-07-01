@extends('layouts.app')

@section('title', 'Layanan Kami - SAGIA')

@section('styles')
<style>
    .layanan-intro h1 { font-size: clamp(2rem,5vw,3rem); font-weight: 800; }
    .layanan-intro p { margin-top: 1.25rem; max-width: 48rem; font-size: 1rem; color: var(--muted); line-height: 1.75; }

    .layanan-grid { margin-top: 3rem; display: grid; gap: 2rem; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }

    .layanan-card {
        border-radius: 1rem; background: var(--card);
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 0 0 1px rgba(0,0,0,0.04);
        overflow: hidden; transition: transform 0.25s, box-shadow 0.25s;
        display: flex; flex-direction: column;
        will-change: transform; backface-visibility: hidden;
    }
    .layanan-card:hover { transform: translateY(-6px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
    .layanan-card-img { width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block; background: var(--secondary); }
    .layanan-card-img-placeholder { width: 100%; aspect-ratio: 16/9; background: linear-gradient(135deg, var(--secondary), #e2e2f0); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; }
    .layanan-card-body { padding: 1.5rem; flex: 1; display: flex; flex-direction: column; }
    .layanan-card-body h2 { font-size: 1.25rem; font-weight: 700; }
    .layanan-card-body p { margin-top: 0.5rem; font-size: 0.875rem; color: var(--muted); line-height: 1.65; flex: 1; }
    .layanan-card-footer { padding: 0 1.5rem 1.5rem; }
    .btn-read-more {
        display: inline-flex; align-items: center; gap: 0.4rem;
        background: var(--primary); color: var(--primary-fg);
        font-size: 0.875rem; font-weight: 600; padding: 0.55rem 1.25rem;
        border-radius: 9999px; transition: background 0.2s, transform 0.2s;
    }
    .btn-read-more:hover { background: #2d31b5; transform: scale(1.03); }

    @media (max-width: 640px) {
        .layanan-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<section class="section">
    <div class="container layanan-intro">
        <h1 data-animate>Layanan Kami</h1>
        <p data-animate style="transition-delay:0.1s">
            <strong>PT Sandi Grup Indonesia</strong> menghadirkan berbagai brand unggulan yang berfokus pada
            inovasi, kualitas, dan dampak positif. Setiap brand kami hadir untuk memberikan solusi terbaik
            di bidangnya masing-masing.
        </p>

        <div class="layanan-grid">
            @foreach($brands as $brand)
                <article class="layanan-card" data-animate style="transition-delay:{{ $loop->index * 0.1 }}s">
                    @if($brand->logo_path)
                        <img class="layanan-card-img"
                             src="{{ asset('storage/' . $brand->logo_path) }}"
                             alt="{{ $brand->name }}">
                    @else
                        <div class="layanan-card-img-placeholder">
                            {{ strtoupper(substr($brand->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="layanan-card-body">
                        <h2>{{ $brand->name }}</h2>
                        <p>{{ $brand->description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>
                    <div class="layanan-card-footer">
                        <a href="{{ route('business-sectors.show', $brand->id) }}" class="btn-read-more">
                            Read More
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@endsection
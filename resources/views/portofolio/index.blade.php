@extends('layouts.app')

@section('title', 'Portofolio - SAGIA')

@section('meta_description', 'Kumpulan proyek dan karya terbaik PT Sandi Grup Indonesia (SAGIA) dalam berbagai bidang bisnis — edukasi, teknologi, farming, dan digital marketing.')

@section('styles')
<style>
    .porto-intro h1 { font-size: clamp(2rem,5vw,3rem); font-weight: 800; }
    .porto-intro p { margin-top: 1.25rem; max-width: 48rem; font-size: 1rem; color: var(--muted); line-height: 1.75; }

    .porto-grid { margin-top: 3rem; display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; }
    .porto-grid > * { flex: 0 0 calc((100% - 2 * 2rem) / 3); }

    .porto-card {
        border-radius: 1rem; background: var(--card);
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 0 0 1px rgba(0,0,0,0.04);
        overflow: hidden; transition: transform 0.2s, box-shadow 0.2s;
        will-change: transform; backface-visibility: hidden;
    }
    .porto-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }

    .porto-card-img-wrap { position: relative; overflow: hidden; }
    .porto-card-img { width: 100%; aspect-ratio: 16/10; object-fit: cover; display: block; background: var(--secondary); transition: transform 0.3s; }
    .porto-card:hover .porto-card-img { transform: scale(1.05); }
    .porto-card-img-placeholder { width: 100%; aspect-ratio: 16/10; background: var(--secondary); display: flex; align-items: center; justify-content: center; color: var(--muted); font-size: 2.5rem; }

    .porto-card-body { padding: 1.5rem; }
    .porto-card-body h2 { font-size: 1.25rem; font-weight: 700; }
    .porto-card-body p { margin-top: 0.5rem; font-size: 0.875rem; color: var(--muted); line-height: 1.65; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

    .porto-card-link { text-decoration: none; color: inherit; display: block; }

    @media (max-width: 1024px) {
        .porto-grid > * { flex: 0 0 calc((100% - 2rem) / 2); }
    }
    @media (max-width: 640px) {
        .porto-grid > * { flex: 0 0 100%; }
    }
</style>
@endsection

@section('content')

<section class="section section-glow" style="background:linear-gradient(135deg,#f8f9ff 0%,#f0f2ff 50%,#eeeffa 100%);">
    <div class="deco-blob" style="width:500px;height:500px;background:rgba(59,63,207,0.04);top:-200px;left:-100px;animation:float-slow 14s ease-in-out infinite;"></div>
    <div class="deco-blob" style="width:350px;height:350px;background:rgba(99,102,241,0.03);bottom:-120px;right:-80px;animation:float-slower 18s ease-in-out infinite;"></div>
    <div class="container porto-intro">
        <h1 data-animate>Portofolio</h1>
        <p data-animate style="transition-delay:0.1s">
            Kumpulan proyek dan karya terbaik <strong>PT Sandi Grup Indonesia</strong>
            dalam berbagai bidang bisnis.
        </p>

        <div class="porto-grid">
            @forelse($portofolios as $item)
                <article class="porto-card" data-animate style="transition-delay:{{ $loop->index * 0.1 }}s">
                    <a href="{{ route('portofolio.show', $item->slug) }}" class="porto-card-link">
                        <div class="porto-card-img-wrap">
                            @if($item->image_path)
                                <img class="porto-card-img"
                                     src="{{ asset('storage/' . $item->image_path) }}"
                                     alt="{{ $item->title }}">
                            @else
                                <div class="porto-card-img-placeholder">📁</div>
                            @endif
                        </div>
                        <div class="porto-card-body">
                            <h2>{{ $item->title }}</h2>
                            @if($item->description)
                                <p>{{ strip_tags($item->description) }}</p>
                            @endif
                        </div>
                    </a>
                </article>
            @empty
                <p style="text-align:center;padding:3rem 0;color:var(--muted);">Belum ada portofolio.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection

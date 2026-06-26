@extends('layouts.app')

@section('title', 'Bidang Bisnis Kami - SAGIA')

@section('styles')
<style>
    .layanan-intro h1 { font-size: clamp(2rem,5vw,3rem); font-weight: 800; }
    .layanan-intro p { margin-top: 1.25rem; max-width: 48rem; font-size: 1rem; color: var(--muted); line-height: 1.75; }

    .layanan-grid { margin-top: 3rem; display: grid; gap: 2rem; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }

    .layanan-card {
        border-radius: 1rem; background: var(--card);
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 0 0 1px rgba(0,0,0,0.04);
        overflow: hidden; transition: transform 0.2s;
    }
    .layanan-card:hover { transform: translateY(-4px); }
    .layanan-card-img { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; background: var(--secondary); }
    .layanan-card-img-placeholder { width: 100%; aspect-ratio: 4/3; background: var(--secondary); display: flex; align-items: center; justify-content: center; color: var(--muted); font-size: 2rem; }
    .layanan-card-body { padding: 1.5rem; }
    .layanan-card-body h2 { font-size: 1.25rem; font-weight: 700; }
    .layanan-card-body p { margin-top: 0.5rem; font-size: 0.875rem; color: var(--muted); line-height: 1.65; }

    @media (max-width: 640px) {
        .layanan-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<section class="section">
    <div class="container layanan-intro">
        <h1>Bidang Bisnis Kami</h1>
        <p>
            <strong>PT Sandi Grup Indonesia</strong> hadir sebagai perusahaan yang berkomitmen membangun ekosistem bisnis
            yang berkelanjutan melalui inovasi, kolaborasi, dan pengembangan berbagai sektor strategis.
            Kami percaya bahwa pertumbuhan jangka panjang lahir dari sinergi antar bidang usaha yang saling menguatkan.
        </p>

        <div class="layanan-grid">
            @foreach($businessSectors as $sector)
                <article class="layanan-card">
                    @if($sector->image_path)
                        <img class="layanan-card-img"
                             src="{{ asset($sector->image_path) }}"
                             alt="{{ $sector->name }}">
                    @else
                        <div class="layanan-card-img-placeholder">🏢</div>
                    @endif
                    <div class="layanan-card-body">
                        <h2>{{ $sector->name }}</h2>
                        <p>{{ $sector->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@endsection

@extends('layouts.app')

@section('title', $portofolio->title . ' - SAGIA')

@section('meta_description', $portofolio->description ? strip_tags($portofolio->description) : 'Lihat proyek ' . $portofolio->title . ' — bagian dari portofolio PT Sandi Grup Indonesia (SAGIA).')
@section('og_image', $portofolio->image_path ? asset('storage/' . $portofolio->image_path) : '')

@section('styles')
<style>
    .porto-detail-hero {
        width: 100%; aspect-ratio: 21/9; min-height: 280px;
        object-fit: cover; display: block; border-radius: 1rem;
        background: var(--secondary);
    }
    .porto-detail-hero-placeholder {
        width: 100%; aspect-ratio: 21/9; min-height: 280px;
        background: var(--secondary); border-radius: 1rem;
        display: flex; align-items: center; justify-content: center;
        color: var(--muted); font-size: 3rem;
    }

    .porto-detail-back {
        display: inline-flex; align-items: center; gap: 0.4rem;
        font-size: 0.875rem; color: var(--muted);
        margin-bottom: 1.5rem; transition: color 0.2s;
    }
    .porto-detail-back:hover { color: var(--primary); }

    .porto-detail-title {
        font-size: clamp(1.75rem,4vw,2.75rem); font-weight: 800;
        margin-top: 1.5rem; line-height: 1.2;
    }

    .porto-detail-meta {
        margin-top: 0.75rem; font-size: 0.875rem; color: var(--muted);
        display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
    }

    .porto-detail-body {
        margin-top: 2.5rem; font-size: 1rem; line-height: 1.85;
        color: var(--fg);
    }
    .porto-detail-body p { margin-top: 1.25rem; }
    .porto-detail-body img { border-radius: 0.75rem; margin: 2rem 0; }
    .porto-detail-body h2,
    .porto-detail-body h3 { margin-top: 2rem; font-weight: 700; }
    .porto-detail-body h2 { font-size: 1.5rem; }
    .porto-detail-body h3 { font-size: 1.25rem; }
    .porto-detail-body ul,
    .porto-detail-body ol { margin-top: 1rem; padding-left: 1.5rem; }
    .porto-detail-body li { margin-top: 0.5rem; }
    .porto-detail-body blockquote {
        margin: 1.5rem 0; padding: 1rem 1.5rem;
        border-left: 4px solid var(--primary);
        background: var(--secondary); border-radius: 0.5rem;
        font-style: italic; color: var(--muted);
    }
</style>
@endsection

@section('content')

<section class="section">
    <div class="container" style="max-width:48rem">
        <a href="{{ route('portofolio.index') }}" class="porto-detail-back" data-animate>
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali ke Portofolio
        </a>

        <div data-animate style="transition-delay:0.1s">
        @if($portofolio->image_path)
            <img class="porto-detail-hero"
                 src="{{ asset('storage/' . $portofolio->image_path) }}"
                 alt="{{ $portofolio->title }}">
        @else
            <div class="porto-detail-hero-placeholder">📁</div>
        @endif
        </div>

        <h1 class="porto-detail-title" data-animate style="transition-delay:0.2s">{{ $portofolio->title }}</h1>

        <div class="porto-detail-meta" data-animate style="transition-delay:0.25s">
            <span>{{ $portofolio->created_at->format('d F Y') }}</span>
        </div>

        @if($portofolio->description)
            <div class="porto-detail-body" data-animate style="transition-delay:0.3s">
                <div style="font-size:1.125rem;color:var(--muted)">{!! strip_tags($portofolio->description, '<p><br><strong><em><b><i><u><a><ul><ol><li><h2><h3><h4><blockquote><pre><code><span><img>') !!}</div>
            </div>
        @endif

        @if($portofolio->content)
            <div class="porto-detail-body" data-animate style="transition-delay:0.35s">
                {!! strip_tags($portofolio->content, '<p><br><strong><em><b><i><u><a><ul><ol><li><h2><h3><h4><blockquote><pre><code><span><img><figure><figcaption><div>') !!}
            </div>
        @endif
    </div>
</section>

@endsection

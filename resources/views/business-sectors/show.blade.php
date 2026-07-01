@extends('layouts.app')

@section('title', $brand->name . ' - SAGIA')

@section('styles')
<style>
    .detail-back {
        display: inline-flex; align-items: center; gap: 0.4rem;
        font-size: 0.875rem; font-weight: 500; color: var(--muted);
        transition: color 0.2s;
    }
    .detail-back:hover { color: var(--primary); }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.6fr;
        gap: 3rem;
        align-items: start;
        margin-top: 2rem;
    }

    .detail-logo-wrapper {
        position: sticky; top: 6rem;
    }
    .detail-logo {
        width: 100%; max-width: 340px;
        border-radius: 1rem;
        box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        object-fit: contain;
        background: var(--card);
        transition: transform 0.3s;
    }
    .detail-logo:hover {
        transform: scale(1.02);
    }
    .detail-logo-placeholder {
        width: 100%; max-width: 340px; aspect-ratio: 1;
        border-radius: 1rem;
        background: linear-gradient(135deg, var(--secondary), #e2e2f0);
        display: flex; align-items: center; justify-content: center;
        font-size: 3rem; font-weight: 800; color: var(--muted);
        box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    }

    .detail-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        line-height: 1.15;
    }

    .detail-sub {
        font-size: 0.9rem;
        color: var(--muted);
        margin-top: 0.5rem;
    }

    .detail-body {
        margin-top: 1.75rem;
        font-size: 1rem;
        line-height: 1.8;
        color: var(--fg);
    }
    .detail-body p { margin-top: 1rem; }

    .detail-footer {
        margin-top: 2rem;
        display: flex;
    }
    .btn-website {
        display: inline-flex; align-items: center; gap: 0.6rem;
        padding: 0.85rem 2rem;
        border-radius: 9999px;
        font-size: 1rem; font-weight: 600;
        background: var(--primary); color: var(--primary-fg);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-website:hover {
        transform: scale(1.04);
        box-shadow: 0 6px 20px rgba(59,63,207,0.35);
    }

    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .detail-logo-wrapper { position: static; }
        .detail-logo, .detail-logo-placeholder { max-width: 100%; max-height: 280px; }
    }
</style>
@endsection

@section('content')

<section class="section" style="padding-top:0">
    <div class="container">

        <div style="padding: 2rem 0 0;">
            <a href="{{ route('business-sectors.index') }}" class="detail-back" data-animate>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Layanan
            </a>
        </div>

        <div class="detail-grid">

            <div>
                <div class="detail-logo-wrapper" data-animate>
                    @if($brand->logo_path)
                        <img class="detail-logo"
                             src="{{ asset('storage/' . $brand->logo_path) }}"
                             alt="{{ $brand->name }}">
                    @else
                        <div class="detail-logo-placeholder">
                            {{ strtoupper(substr($brand->name, 0, 2)) }}
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <h1 class="detail-title" data-animate>{{ $brand->name }}</h1>

                @if($brand->sector)
                    <p class="detail-sub" data-animate>Bidang {{ $brand->sector->name }}</p>
                @endif

                <div class="detail-body" data-animate>
                    @if($brand->content)
                        {!! nl2br(e($brand->content)) !!}
                    @elseif($brand->description)
                        <p>{{ $brand->description }}</p>
                    @else
                        <p>Tidak ada deskripsi tersedia.</p>
                    @endif
                </div>

                <div class="detail-footer" data-animate>
                    <a href="{{ $brand->website_url ?? '#' }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn-website">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Kunjungi Website Resmi
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

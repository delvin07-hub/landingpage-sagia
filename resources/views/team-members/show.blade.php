@extends('layouts.app')

@section('title', $teamMember->name . ' - Tim Kami - SAGIA')

@section('meta_description', $teamMember->description ? strip_tags($teamMember->description) : 'Kenali ' . $teamMember->name . ' — anggota tim PT Sandi Grup Indonesia (SAGIA).')

@section('styles')
<style>
    .team-detail-hero {
        background: linear-gradient(135deg, #f5f6ff 0%, #eeeffa 100%);
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }
    .team-detail-hero::before {
        content: '';
        position: absolute; inset: 0;
        background-image:
            radial-gradient(circle at 30% 40%, rgba(59,63,207,0.04) 0%, transparent 50%),
            radial-gradient(circle at 70% 60%, rgba(99,102,241,0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    .team-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.4fr;
        gap: 3rem;
        align-items: start;
        position: relative; z-index: 1;
    }

    .team-detail-photo {
        width: 100%; max-width: 340px;
        aspect-ratio: 1;
        border-radius: 1rem;
        object-fit: cover;
        box-shadow: 0 4px 24px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .team-detail-photo:hover {
        transform: scale(1.01);
    }
    .team-detail-photo-placeholder {
        width: 100%; max-width: 340px; aspect-ratio: 1;
        border-radius: 1rem;
        background: linear-gradient(135deg, var(--secondary), #e2e2f0);
        display: flex; align-items: center; justify-content: center;
        font-size: 4rem; font-weight: 800; color: var(--muted);
        box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    }

    .team-detail-name {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        line-height: 1.15;
        color: var(--fg);
    }
.team-detail-position {
        display: inline-flex; align-items: center; gap: 0.4rem;
        margin-top: 0.75rem;
        font-size: 0.85rem; font-weight: 600;
        color: var(--primary);
        background: rgba(59,63,207,0.08);
        padding: 0.35rem 1rem;
        border-radius: 9999px;
        letter-spacing: 0.02em;
    }
    .team-detail-desc {
        margin-top: 1.5rem;
        font-size: 1rem;
        line-height: 1.8;
        color: var(--fg);
    }

    @media (max-width: 768px) {
        .team-detail-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .team-detail-photo { max-width: 240px; }
        .team-detail-photo-placeholder { max-width: 240px; }
        .team-detail-hero { padding: 2.5rem 0; }
    }
</style>
@endsection

@section('content')

<section class="team-detail-hero">
    <div class="container">
        <nav class="breadcrumb" style="margin-bottom:2rem; font-size:0.8rem; font-weight:500; color:var(--muted); display:flex; align-items:center; gap:0.5rem;">
            <a href="{{ route('home') }}" style="color:var(--muted); text-decoration:none; transition:color 0.2s;">Beranda</a>
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            <a href="{{ route('about') }}" style="color:var(--muted); text-decoration:none; transition:color 0.2s;">Tentang</a>
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            <span style="color:var(--fg);">{{ $teamMember->name }}</span>
        </nav>

        <div class="team-detail-grid">
            <div data-animate>
                @if($teamMember->photo_path)
                    <img class="team-detail-photo"
                         src="{{ asset('storage/' . $teamMember->photo_path) }}"
                         alt="{{ $teamMember->name }}">
                @else
                    <div class="team-detail-photo-placeholder">
                        {{ strtoupper(substr($teamMember->name, 0, 2)) }}
                    </div>
                @endif
            </div>

            <div data-animate style="transition-delay:0.15s">
                <h1 class="team-detail-name">{{ $teamMember->name }}</h1>
                @if ($teamMember->position || $teamMember->division)
                    <div class="team-detail-position">{{ $teamMember->position }}{{ $teamMember->position && $teamMember->division ? ' · ' : '' }}{{ $teamMember->division }}</div>
                @endif

                @if($teamMember->description)
                    <div class="team-detail-desc">{{ $teamMember->description }}</div>
                @endif

            </div>
        </div>
    </div>
</section>

@endsection

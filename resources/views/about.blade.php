@extends('layouts.app')

@section('title', 'About - SAGIA')

@section('meta_description', 'Pelajari lebih lanjut tentang PT Sandi Grup Indonesia (SAGIA) — perusahaan holding yang berfokus pada inovasi, kolaborasi, dan pengembangan bisnis berkelanjutan.')

@section('styles')
<style>
    /* Profile section */
    .profile-grid { display: grid; gap: 2.5rem; margin-top: 2.5rem; align-items: center; }
    .profile-image-box {
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        aspect-ratio: 1/1;
        transition: box-shadow 0.3s ease, transform 0.3s ease;
    }
    .profile-image-box:hover {
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        transform: translateY(-4px);
    }
    .profile-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .profile-text h2 { font-size: 1.5rem; font-weight: 700; }
    .profile-text p { margin-top: 1rem; font-size: 1rem; color: var(--muted); line-height: 1.75; }

    .about-hero { background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 50%, #eeeffa 100%); }
    .tim-section {
        background: var(--primary);
        color: var(--primary-fg);
        position: relative;
        overflow: hidden;
    }
    .tim-section h2 { color: #fff; }
    .visi-section {
        background: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .visi-section h2 { color: var(--fg); }
    .visi-section p, .visi-section li { color: var(--muted); }
    .visi-section .misi-num { color: var(--primary); }

    /* Tim Kami */
    .team-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 1.5rem; margin-top: 2rem; }
    .team-grid > * { flex: 0 0 calc((100% - 3 * 1.5rem) / 4); }
    .team-card {
        border-radius: 1rem; background: var(--card);
        box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 0 0 1px rgba(0,0,0,0.04);
        overflow: hidden; transition: transform 0.25s, box-shadow 0.25s;
        display: flex; flex-direction: column;
        text-decoration: none; color: inherit;
    }
    .team-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }
    .team-card-photo {
        width: 100%; aspect-ratio: 1;
        object-fit: cover; display: block;
    }
    .team-card-photo-placeholder {
        width: 100%; aspect-ratio: 1;
        background: linear-gradient(135deg, var(--secondary), #e2e2f0);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.5rem; font-weight: 800; color: var(--muted);
    }
    .team-card-body { padding: 1.5rem; text-align: left; }
    .team-card-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700; font-size: 1.35rem;
        color: var(--fg);
    }
    .team-card-position {
        display: inline-block;
        margin-top: 0.5rem;
        font-size: 0.8rem; font-weight: 600;
        color: var(--primary);
        background: rgba(59,63,207,0.08);
        padding: 0.25rem 0.85rem;
        border-radius: 9999px;
        letter-spacing: 0.02em;
    }


    /* Visi Misi */
    .visimisi-grid { display: grid; gap: 2.5rem; }
    .visimisi-grid h2 { font-size: 1.5rem; font-weight: 700; }
    .visimisi-grid p, .visimisi-grid li { font-size: 1rem; line-height: 1.75; }
    .misi-list { margin-top: 1rem; list-style: none; display: flex; flex-direction: column; gap: 0.75rem; }
    .misi-list li { display: flex; gap: 0.75rem; }
    .misi-num { font-weight: 700; flex-shrink: 0; }

    @media (min-width: 768px) {
        .profile-grid { grid-template-columns: 0.72fr 1.28fr; }
        .visimisi-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 1024px) {
        .team-grid > * { flex: 0 0 calc((100% - 1.5rem) / 2); }
    }
    @media (max-width: 640px) {
        .team-grid > * { flex: 0 0 100%; }
    }
</style>
@endsection

@section('content')

{{-- Profil --}}
<section class="section section-glow about-hero">
    <div class="container">
        <h1 style="font-size: clamp(2rem,5vw,3rem); font-weight: 800;" data-animate>Profil Perusahaan</h1>
        <div class="profile-grid">
            @if ($companyProfile?->about_image_path)
                <div class="profile-image-box" data-animate style="transition-delay:0.1s">
                    <img src="{{ asset('storage/' . $companyProfile?->about_image_path) }}"
                         alt="{{ $companyProfile?->name }}">
                </div>
            @endif
            <div class="profile-text" data-animate style="transition-delay:0.2s">
                <h2>Siapa kami?</h2>
                <p>
                    <strong>PT Sandi Grup Indonesia</strong>
                    {{ $companyProfile?->description ?? 'merupakan perusahaan holding yang hadir untuk menciptakan pertumbuhan bisnis yang berkelanjutan melalui inovasi, kolaborasi, dan pengembangan berbagai sektor strategis. Kami berkomitmen membangun ekosistem bisnis yang memberikan nilai, peluang, dan dampak positif bagi masa depan.' }}
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Tim Kami --}}
<section class="section tim-section">
    <div class="deco-blob" style="width:400px;height:400px;background:rgba(255,255,255,0.04);top:-120px;right:-80px;animation:float-slow 16s ease-in-out infinite;"></div>
    <div class="deco-blob" style="width:300px;height:300px;background:rgba(255,255,255,0.03);bottom:-80px;left:-60px;animation:float-slower 14s ease-in-out infinite;"></div>
    <div class="container">
        <h2 style="font-size: clamp(1.75rem, 4vw, 2.25rem); font-weight: 700; color: #fff;" data-animate>Tim Kami</h2>
        <div class="team-grid">
            @forelse ($teamMembers as $member)
                <a href="{{ route('team-members.show', $member) }}" class="team-card" data-animate style="transition-delay:{{ $loop->index * 0.08 }}s">
                    @if($member->photo_path)
                        <img class="team-card-photo"
                             src="{{ asset('storage/' . $member->photo_path) }}"
                             alt="{{ $member->name }}">
                    @else
                        <div class="team-card-photo-placeholder">
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="team-card-body">
                        <div class="team-card-name">{{ $member->name }}</div>
                        @if ($member->position || $member->division)
                            <div class="team-card-position">{{ $member->position }}{{ $member->position && $member->division ? ' · ' : '' }}{{ $member->division }}</div>
                        @endif
                    </div>
                </a>
            @empty
                <p style="color: var(--muted); font-size: 0.9rem; text-align: center; width: 100%;">Belum ada anggota tim.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Visi Misi --}}
<section class="section visi-section">
    <div class="deco-blob" style="width:400px;height:400px;background:rgba(59,63,207,0.04);top:-100px;right:-100px;animation:float-slow 16s ease-in-out infinite;"></div>
    <div class="deco-blob" style="width:300px;height:300px;background:rgba(99,102,241,0.03);bottom:-80px;left:-60px;animation:float-slower 14s ease-in-out infinite;"></div>
    <div class="container">
        <div class="visimisi-grid">
            <div data-animate>
                <h2>VISI</h2>
                <p style="margin-top:1rem">{{ $vision->content ?? '' }}</p>
            </div>
            <div data-animate style="transition-delay:0.15s">
                <h2>MISI</h2>
                <ol class="misi-list">
                    @foreach($missions as $mission)
                        <li>
                            <span class="misi-num">{{ $mission->order }}.</span>
                            <span>{{ $mission->content }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>

@endsection

@extends('layouts.app')

@section('title', 'About - SAGIA')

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

    /* Visi Misi */
    .visimisi-grid { display: grid; gap: 2.5rem; }
    .visimisi-grid h2 { font-size: 1.5rem; font-weight: 700; color: #fff; }
    .visimisi-grid p, .visimisi-grid li { font-size: 1rem; color: rgba(255,255,255,0.85); line-height: 1.75; }
    .misi-list { margin-top: 1rem; list-style: none; display: flex; flex-direction: column; gap: 0.75rem; }
    .misi-list li { display: flex; gap: 0.75rem; }
    .misi-num { font-weight: 700; color: #fff; flex-shrink: 0; }

    @media (min-width: 768px) {
        .profile-grid { grid-template-columns: 0.72fr 1.28fr; }
        .visimisi-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
@endsection

@section('content')

{{-- Profil --}}
<section class="section">
    <div class="container">
        <h1 style="font-size: clamp(2rem,5vw,3rem); font-weight: 800;" data-animate>Profil Perusahaan</h1>
        <div class="profile-grid">
            @if ($companyProfile->about_image_path)
                <div class="profile-image-box" data-animate style="transition-delay:0.1s">
                    <img src="{{ asset('storage/' . $companyProfile->about_image_path) }}"
                         alt="{{ $companyProfile->name }}">
                </div>
            @endif
            <div class="profile-text" data-animate style="transition-delay:0.2s">
                <h2>Siapa kami?</h2>
                <p>
                    <strong>PT Sandi Grup Indonesia</strong>
                    {{ $companyProfile->description ?? 'merupakan perusahaan holding yang hadir untuk menciptakan pertumbuhan bisnis yang berkelanjutan melalui inovasi, kolaborasi, dan pengembangan berbagai sektor strategis. Kami berkomitmen membangun ekosistem bisnis yang memberikan nilai, peluang, dan dampak positif bagi masa depan.' }}
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Visi Misi --}}
<section class="section section-dark">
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

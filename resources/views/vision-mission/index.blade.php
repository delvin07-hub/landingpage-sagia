@extends('layouts.app')

@section('title', 'Visi & Misi - SAGIA')

@section('meta_description', 'Visi dan misi PT Sandi Grup Indonesia (SAGIA) — menjadi perusahaan yang terus bertumbuh dan berkontribusi positif bagi masyarakat serta kemajuan peradaban.')

@section('styles')
<style>
    .vm-hero {
        background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 50%, #eeeffa 100%);
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
    }
    .vm-hero h1 { font-size: clamp(2rem,5vw,3rem); font-weight: 800; }
    .vm-hero p { margin-top: 1.25rem; max-width: 48rem; font-size: 1rem; color: var(--muted); line-height: 1.75; }
    .vm-grid { display: grid; gap: 2.5rem; margin-top: 3rem; }
    .vm-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 1.25rem;
        padding: 2.5rem;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04), 0 0 0 1px rgba(0,0,0,0.02);
    }
    .vm-card h2 {
        font-family: 'Poppins', sans-serif;
        font-size: 1.5rem; font-weight: 700;
        display: flex; align-items: center; gap: 0.75rem;
    }
    .vm-card h2 svg { width: 28px; height: 28px; color: var(--primary); flex-shrink: 0; }
    .vm-card p { margin-top: 1rem; font-size: 1rem; color: var(--fg); line-height: 1.8; }
    .vm-card ol { margin-top: 1rem; list-style: none; display: flex; flex-direction: column; gap: 0.75rem; }
    .vm-card li { display: flex; gap: 0.75rem; font-size: 1rem; color: var(--fg); line-height: 1.8; }
    .vm-num { font-weight: 700; color: var(--primary); flex-shrink: 0; }
    @media (min-width: 768px) {
        .vm-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
@endsection

@section('content')
<section class="vm-hero">
    <div class="container">
        <h1 data-animate>Visi & Misi</h1>
        <p data-animate style="transition-delay:0.1s">Nilai dan arah yang menjadi fondasi setiap langkah <strong>PT Sandi Grup Indonesia</strong>.</p>
        <div class="vm-grid">
            <div class="vm-card" data-animate>
                <h2>
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    VISI
                </h2>
                <p>{{ $vision->content ?? '' }}</p>
            </div>
            <div class="vm-card" data-animate style="transition-delay:0.15s">
                <h2>
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    MISI
                </h2>
                <ol>
                    @foreach($missions as $mission)
                        <li>
                            <span class="vm-num">{{ $mission->order }}.</span>
                            <span>{{ $mission->content }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>
@endsection

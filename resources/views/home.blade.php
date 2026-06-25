@extends('layouts.app')

@section('title', $companyProfile->name ?? 'SAGIA')

@section('content')
    {{-- TODO(frontend): Hero Section --}}
    <section>
        <h1>{{ $companyProfile->name ?? '' }}</h1>
        <p>{{ $companyProfile->tagline ?? '' }}</p>
    </section>

    {{-- TODO(frontend): About Section --}}
    <section>
        <h2>Siapa Kami?</h2>
        <p>{{ $companyProfile->description ?? '' }}</p>
    </section>

    {{-- TODO(frontend): Visi Section --}}
    <section>
        <h2>Visi</h2>
        <p>{{ $vision->content ?? '' }}</p>
    </section>

    {{-- TODO(frontend): Misi Section --}}
    <section>
        <h2>Misi</h2>
        <ol>
            @foreach($missions as $mission)
                <li>{{ $mission->content }}</li>
            @endforeach
        </ol>
    </section>

    {{-- TODO(frontend): Bidang Bisnis Kami --}}
    <section>
        <h2>Bidang Bisnis Kami</h2>
        @foreach($businessSectors as $sector)
            <div>
                <h3>{{ $sector->name }}</h3>
                <p>{{ $sector->description }}</p>
            </div>
        @endforeach
    </section>

    {{-- TODO(frontend): Ruang Lingkup Bisnis (logo anak perusahaan) --}}
    <section>
        <h2>Ruang Lingkup Bisnis Kami</h2>
        @foreach($subsidiaries as $subsidiary)
            <div>{{ $subsidiary->name }}</div>
        @endforeach
    </section>
@endsection

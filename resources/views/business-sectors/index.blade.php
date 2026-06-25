@extends('layouts.app')

@section('title', 'Bidang Bisnis Kami - SAGIA')

@section('content')
    {{-- TODO(frontend): styling sesuai Figma --}}
    <section>
        <h1>Bidang Bisnis Kami</h1>
        @foreach($businessSectors as $sector)
            <div>
                <h2>{{ $sector->name }}</h2>
                <p>{{ $sector->description }}</p>
                <a href="{{ route('business-sectors.show', $sector->id) }}">Detail</a>
            </div>
        @endforeach
    </section>
@endsection

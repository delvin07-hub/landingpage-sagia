@extends('layouts.app')

@section('title', $businessSector->name . ' - SAGIA')

@section('content')
    {{-- TODO(frontend): styling sesuai Figma --}}
    <section>
        <h1>{{ $businessSector->name }}</h1>
        <p>{{ $businessSector->description }}</p>

        <h2>Anak Perusahaan</h2>
        @foreach($businessSector->subsidiaries as $subsidiary)
            <div>{{ $subsidiary->name }}</div>
        @endforeach
    </section>
@endsection

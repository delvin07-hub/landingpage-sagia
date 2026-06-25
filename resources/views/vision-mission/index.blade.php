@extends('layouts.app')

@section('title', 'Visi & Misi - SAGIA')

@section('content')
    {{-- TODO(frontend): styling sesuai Figma --}}
    <section>
        <h1>Visi</h1>
        <p>{{ $vision->content ?? '' }}</p>
    </section>

    <section>
        <h1>Misi</h1>
        <ol>
            @foreach($missions as $mission)
                <li>{{ $mission->content }}</li>
            @endforeach
        </ol>
    </section>
@endsection

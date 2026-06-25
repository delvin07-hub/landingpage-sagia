@extends('layouts.app')

@section('title', $mediaPost->title . ' - SAGIA')

@section('content')
    {{-- TODO(frontend): styling sesuai Figma --}}
    <article>
        <h1>{{ $mediaPost->title }}</h1>
        <div>{!! $mediaPost->content !!}</div>
    </article>
@endsection

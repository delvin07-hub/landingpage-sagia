@extends('layouts.app')

@section('title', 'Media - SAGIA')

@section('content')
    {{-- TODO(frontend): styling sesuai Figma --}}
    <section>
        <h1>Media</h1>
        @forelse($mediaPosts as $post)
            <article>
                <h2><a href="{{ route('media.show', $post->slug) }}">{{ $post->title }}</a></h2>
                <p>{{ $post->excerpt }}</p>
            </article>
        @empty
            <p>Belum ada konten media.</p>
        @endforelse
    </section>
@endsection

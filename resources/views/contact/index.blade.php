@extends('layouts.app')

@section('title', 'Contact Us - SAGIA')

@section('content')
    {{-- TODO(frontend): styling sesuai Figma --}}
    <section>
        <h1>Contact Us</h1>

        @if(session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('contact.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Nama" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="text" name="phone" placeholder="No. HP" value="{{ old('phone') }}">
            <input type="text" name="subject" placeholder="Subjek" value="{{ old('subject') }}">
            <textarea name="message" placeholder="Pesan" required>{{ old('message') }}</textarea>
            <button type="submit">Kirim</button>
        </form>
    </section>
@endsection

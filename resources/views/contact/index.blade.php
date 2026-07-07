@extends('layouts.app')

@section('title', 'Contact Us - SAGIA')

@section('meta_description', 'Hubungi PT Sandi Grup Indonesia (SAGIA) — kirim pesan untuk pertanyaan, kolaborasi, atau informasi lebih lanjut tentang layanan kami.')

@section('styles')
<style>
    .contact-wrap { max-width: 40rem; margin: 0 auto; }
    .contact-wrap h1 { font-size: clamp(2rem,5vw,3rem); font-weight: 800; }
    .contact-wrap p { margin-top: 0.75rem; color: var(--muted); font-size: 1rem; }

    .alert-success {
        margin-top: 1.5rem; padding: 1rem 1.25rem;
        background: #dcfce7; border: 1px solid #bbf7d0;
        border-radius: var(--radius); color: #166534; font-size: 0.875rem;
    }
    .alert-errors {
        margin-top: 1.5rem; padding: 1rem 1.25rem;
        background: #fee2e2; border: 1px solid #fecaca;
        border-radius: var(--radius); color: #991b1b; font-size: 0.875rem;
    }
    .alert-errors ul { margin-top: 0.5rem; padding-left: 1.25rem; }

    .form { margin-top: 2rem; display: flex; flex-direction: column; gap: 1.25rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .form-group label { font-size: 0.875rem; font-weight: 500; }
    .form-group input,
    .form-group textarea {
        padding: 0.625rem 0.875rem;
        border: 1px solid var(--border); border-radius: var(--radius);
        font-size: 0.9rem; font-family: 'Inter', sans-serif;
        background: var(--bg); color: var(--fg);
        transition: border-color 0.2s, box-shadow 0.2s;
        width: 100%;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none; border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(59,63,207,0.12);
    }
    .form-group textarea { resize: vertical; min-height: 120px; }

    .btn-submit {
        padding: 0.75rem 2rem; background: var(--primary); color: #fff;
        border: none; border-radius: var(--radius);
        font-size: 0.9rem; font-weight: 600; cursor: pointer;
        transition: opacity 0.2s; align-self: flex-start;
    }
    .btn-submit:hover { opacity: 0.85; }
</style>
@endsection

@section('content')
<section class="section">
    <div class="container">
        <div class="contact-wrap">
            <h1 data-animate>Contact Us</h1>
            <p data-animate style="transition-delay:0.1s">Ada pertanyaan atau ingin berkolaborasi? Kirimkan pesan kepada kami.</p>

            @if(session('success'))
                <div class="alert-success" data-animate>{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-errors" data-animate>
                    <strong>Terdapat kesalahan:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="form" method="POST" action="{{ route('contact.store') }}" data-animate style="transition-delay:0.2s">
                @csrf
                <div class="form-group">
                    <label for="name">Nama <span style="color:red" aria-hidden="true">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required aria-required="true" placeholder="Nama lengkap Anda">
                </div>
                <div class="form-group">
                    <label for="email">Email <span style="color:red" aria-hidden="true">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required aria-required="true" placeholder="email@contoh.com">
                </div>
                <div class="form-group">
                    <label for="phone">No. HP</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label for="subject">Subjek</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Topik pesan Anda">
                </div>
                <div class="form-group">
                    <label for="message">Pesan <span style="color:red" aria-hidden="true">*</span></label>
                    <textarea id="message" name="message" required aria-required="true" placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn-submit" onclick="this.disabled=true;this.innerHTML='Mengirim...';this.form.submit();">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>
@endsection

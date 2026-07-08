<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - SAGIA')</title>
    <link rel="icon" type="image/png" href="{{ asset('sagia.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.css">
    <style>
        trix-editor.trix-content {
            min-height: 120px;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
        }
        trix-editor.trix-content.border-red-500 {
            border-color: #ef4444;
        }
        trix-toolbar .trix-button-group {
            margin-bottom: 0;
        }
        trix-toolbar .trix-button--icon-attach {
            display: none;
        }

        input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):focus,
        textarea:focus,
        select:focus {
            outline: none;
            box-shadow: 0 0 0 2px #3b82f6;
            border-color: #3b82f6;
        }

        .nav-link {
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            transform: translateX(2px);
        }
        .nav-link.active {
            border-left: 3px solid #3b82f6;
            background-color: #374151;
        }

        .toast-notification {
            animation: fadeInDown 0.4s ease forwards;
        }
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-12px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .toast-notification.hiding {
            animation: fadeOutUp 0.3s ease forwards;
        }
        @keyframes fadeOutUp {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateY(-12px) scale(0.96);
            }
        }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        <aside class="w-64 bg-gray-900 text-white flex flex-col shrink-0">
            <div class="p-4 border-b border-gray-700">
                <h1 class="text-lg font-bold tracking-tight">SAGIA Admin</h1>
            </div>
            <nav class="flex-1 overflow-y-auto p-3 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.dashboard') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                <p class="text-gray-500 text-xs uppercase tracking-wider px-3 pt-5 pb-1 font-semibold">Konten</p>

                <a href="{{ route('admin.company-profile.edit') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.company-profile.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    <span>Company Profile</span>
                </a>

                <a href="{{ route('admin.business-sectors.index') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.business-sectors.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Bidang Bisnis</span>
                </a>

                <a href="{{ route('admin.subsidiaries.index') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.subsidiaries.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Anak Perusahaan</span>
                </a>

                <a href="{{ route('admin.team-members.index') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.team-members.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Tim Kami</span>
                </a>

                <a href="{{ route('admin.visions.edit') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.visions.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Visi & Misi</span>
                </a>

                <a href="{{ route('admin.portofolios.index') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.portofolios.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Portofolio SAGIA</span>
                </a>

                <a href="{{ route('admin.service-portfolios.index') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.service-portfolios.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Portofolio Layanan</span>
                </a>

                <a href="{{ route('admin.contact-messages.index') }}"
                    class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md {{ request()->routeIs('admin.contact-messages.*') ? 'active' : 'hover:bg-gray-800' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Pesan Masuk</span>
                </a>
            </nav>
            <div class="p-3 border-t border-gray-700">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nav-link flex items-center gap-3 px-3 py-2.5 rounded-md hover:bg-gray-800 w-full text-left text-gray-300 hover:text-white">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 overflow-y-auto relative">
            {{-- Flash Messages as Toast --}}
            @if (session('success'))
                <div id="toast" class="toast-notification fixed top-4 right-4 z-50 bg-green-600 text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-2 text-sm font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div id="toast" class="toast-notification fixed top-4 right-4 z-50 bg-red-600 text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-2 text-sm font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-6">
                @yield('content')
            </div>
        </main>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/trix/1.3.1/trix.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toast = document.getElementById('toast');
            if (toast) {
                setTimeout(function () {
                    toast.classList.add('hiding');
                    setTimeout(function () { toast.remove(); }, 300);
                }, 3500);
            }

            document.querySelectorAll('form[data-loading]').forEach(function (form) {
                form.addEventListener('submit', function () {
                    var btn = form.querySelector('button[type="submit"]');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = 'Menyimpan...';
                    }
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>

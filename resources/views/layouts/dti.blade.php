<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DTI. — Digital Services & Support Center | Institut Hijau Indonesia')</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/logoihi.webp') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900">
    <!-- Clean 5-Menu Header (No public login button/icon) -->
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-3">
            <a href="{{ route('dti.home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/logountukfooter.png') }}" alt="Institut Hijau Indonesia — Digital Technology & Innovation" class="h-9 sm:h-11 w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-1 text-xs font-semibold">
                <a href="{{ route('dti.home') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('dti.home') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Beranda</a>
                <a href="{{ route('dti.services') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('dti.services*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Layanan Digital</a>
                <a href="{{ route('dti.guides') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('dti.guides*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Pusat Panduan</a>
                <a href="{{ route('dti.faq') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('dti.faq') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">FAQ</a>
                <a href="{{ route('dti.contact') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('dti.contact') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-600 hover:bg-slate-100' }}">Kontak Kami</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    @if(strtolower(auth()->user()->email) === strtolower(config('services.in_portal.admin_email', 'dti@instituthijauindonesia.or.id')))
                        <div class="flex items-center gap-2 text-xs">
                            <a href="{{ route('dti.admin.index') }}" class="px-3 py-1.5 rounded-xl bg-emerald-900 text-white font-semibold hover:bg-emerald-800">CMS Admin</a>
                            <form action="{{ route('logout') }}" method="POST">@csrf<button class="px-2.5 py-1.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100">Keluar</button></form>
                        </div>
                    @endif
                @endauth

                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobile-menu-btn" aria-label="Buka menu navigasi"
                    class="md:hidden h-9 w-9 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 flex items-center justify-center hover:bg-emerald-50 hover:text-emerald-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Slide-Down Drawer -->
        <div id="mobile-menu-drawer" class="hidden md:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1 text-xs font-semibold shadow-lg">
            <a href="{{ route('dti.home') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('dti.home') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>Beranda</span><span class="text-slate-400">&rarr;</span>
            </a>
            <a href="{{ route('dti.services') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('dti.services*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>Layanan Digital</span><span class="text-slate-400">&rarr;</span>
            </a>
            <a href="{{ route('dti.guides') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('dti.guides*') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>Pusat Panduan</span><span class="text-slate-400">&rarr;</span>
            </a>
            <a href="{{ route('dti.faq') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('dti.faq') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>FAQ Teknis</span><span class="text-slate-400">&rarr;</span>
            </a>
            <a href="{{ route('dti.contact') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl {{ request()->routeIs('dti.contact') ? 'bg-emerald-50 text-emerald-800 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>Kontak Kami</span><span class="text-slate-400">&rarr;</span>
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8 pb-8 space-y-6 sm:space-y-8">
        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-900">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-emerald-950 text-emerald-100 mt-auto border-t border-emerald-900 pb-20 md:pb-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8">
                <!-- Brand & Institutional Info -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="inline-flex items-center rounded-2xl bg-white px-4 py-2.5 shadow-sm">
                        <img src="{{ asset('images/logountukfooter.png') }}" alt="Institut Hijau Indonesia — Digital Technology & Innovation" class="h-10 w-auto object-contain">
                    </div>
                    <p class="text-xs text-emerald-200/80 leading-relaxed max-w-md">
                        Pusat layanan digital, panduan penggunaan aplikasi, informasi operasional sistem, dan dukungan teknis resmi bagi peserta, alumni, mitra, dan civitas Institut Hijau Indonesia.
                    </p>
                </div>

                <!-- Navigasi -->
                <div class="lg:col-span-2 space-y-3 text-xs">
                    <div class="font-bold text-white uppercase tracking-wider text-[11px]">Navigasi</div>
                    <ul class="space-y-2 text-emerald-200/80">
                        <li><a href="{{ route('dti.home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('dti.services') }}" class="hover:text-white transition">Layanan Digital</a></li>
                        <li><a href="{{ route('dti.guides') }}" class="hover:text-white transition">Pusat Panduan</a></li>
                        <li><a href="{{ route('dti.faq') }}" class="hover:text-white transition">FAQ Teknis</a></li>
                        <li><a href="{{ route('dti.contact') }}" class="hover:text-white transition">Kontak Kami</a></li>
                    </ul>
                </div>

                <!-- Ekosistem -->
                <div class="lg:col-span-2 space-y-3 text-xs">
                    <div class="font-bold text-white uppercase tracking-wider text-[11px]">Ekosistem IHI</div>
                    <ul class="space-y-2 text-emerald-200/80">
                        <li><a href="https://e-learning.instituthijauindonesia.or.id" target="_blank" class="hover:text-white transition">E-Learning (LMS)</a></li>
                        <li><a href="https://program.instituthijauindonesia.or.id" target="_blank" class="hover:text-white transition">Portal Program</a></li>
                        <li><a href="https://forum.instituthijauindonesia.or.id" target="_blank" class="hover:text-white transition">Green Forum</a></li>
                        <li><a href="https://care.instituthijauindonesia.or.id" target="_blank" class="hover:text-white transition">CARE Institute</a></li>
                    </ul>
                </div>

                <!-- Kanal Dukungan -->
                <div class="lg:col-span-3 space-y-3 text-xs">
                    <div class="font-bold text-white uppercase tracking-wider text-[11px]">Kanal Resmi DTI</div>
                    <ul class="space-y-2 text-emerald-200/85 font-mono text-[11px]">
                        <li><a href="mailto:itsupport@instituthijauindonesia.or.id" class="hover:text-white transition">itsupport@instituthijauindonesia.or.id</a></li>
                        <li><a href="mailto:dti@instituthijauindonesia.or.id" class="hover:text-white transition">dti@instituthijauindonesia.or.id</a></li>
                        <li><a href="mailto:innovation@instituthijauindonesia.or.id" class="hover:text-white transition">innovation@instituthijauindonesia.or.id</a></li>
                        <li><a href="mailto:rnd@instituthijauindonesia.or.id" class="hover:text-white transition">rnd@instituthijauindonesia.or.id</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-emerald-900/90 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-emerald-300/80">
                <div>&copy; {{ date('Y') }} Institut Hijau Indonesia &middot; Digital Technology &amp; Innovation (DTI)</div>
                <div class="font-mono text-emerald-200">dti.instituthijauindonesia.or.id</div>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation Bar (All 5 Menus Always Visible) -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
        <div class="grid grid-cols-5 h-16 max-w-md mx-auto text-[10px] font-semibold">
            <a href="{{ route('dti.home') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('dti.home') ? 'text-emerald-800 font-bold' : 'text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('dti.services') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('dti.services*') ? 'text-emerald-800 font-bold' : 'text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                <span>Layanan</span>
            </a>
            <a href="{{ route('dti.guides') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('dti.guides*') ? 'text-emerald-800 font-bold' : 'text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span>Panduan</span>
            </a>
            <a href="{{ route('dti.faq') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('dti.faq') ? 'text-emerald-800 font-bold' : 'text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>FAQ</span>
            </a>
            <a href="{{ route('dti.contact') }}" class="flex flex-col items-center justify-center gap-1 {{ request()->routeIs('dti.contact') ? 'text-emerald-800 font-bold' : 'text-slate-500' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Kontak</span>
            </a>
        </div>
    </nav>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
            document.getElementById('mobile-menu-drawer')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>

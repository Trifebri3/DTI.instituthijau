@extends('layouts.dti')

@section('content')
@php
    $serviceLogos = [
        'e-learning' => 'images/logoelearning.PNG',
        'program' => 'images/logoprogram.PNG',
        'internal-portal' => 'images/logoin.PNG',
        'in-portal' => 'images/logoin.PNG',
        'green-forum' => 'images/logogreenforum.PNG',
        'alumni' => 'images/logoalumni.webp',
        'care' => 'images/logocare.PNG',
        'kmo' => 'images/logokmo.PNG',
        'meet' => 'images/logomeet.PNG',
        'shortlink' => 'images/logoshortlink.png',
        'website-ihi' => 'images/logoihi.webp',
    ];
@endphp

<!-- Hero: Illustrated 2-Column Eco-Tech Banner -->
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 text-white p-5 sm:p-10 lg:p-12 shadow-xl">
    <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-emerald-400/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-teal-300/10 blur-3xl"></div>

    <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
        <div class="lg:col-span-7 space-y-3.5 sm:space-y-5 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] sm:text-xs font-semibold text-emerald-100 backdrop-blur-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                <span>Digital Service &amp; Help Center</span>
            </div>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                Ada yang bisa kami bantu?
            </h1>
            <p class="text-xs sm:text-sm text-emerald-100/90 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                Satu pusat akses untuk layanan digital, panduan penggunaan, informasi teknis, dan dukungan teknologi Institut Hijau Indonesia.
            </p>
            <form action="{{ route('dti.home') }}" method="GET" class="max-w-xl mx-auto lg:mx-0 relative">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari panduan, layanan, atau solusi..."
                    class="w-full rounded-2xl bg-white text-slate-900 placeholder-slate-400 pl-4 pr-20 sm:pr-24 py-3 sm:py-3.5 text-xs sm:text-sm shadow-lg focus:outline-none focus:ring-2 focus:ring-emerald-400">
                <button type="submit" class="absolute right-1.5 top-1.5 sm:right-2 sm:top-2 px-3.5 sm:px-4 py-1.5 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-900 transition">Cari</button>
            </form>
            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-1.5 sm:gap-2 pt-0.5 text-[11px]">
                <span class="text-emerald-200/80 font-semibold">Populer:</span>
                <a href="{{ route('dti.guides', ['category' => 'Panduan Akun']) }}" class="px-2.5 sm:px-3 py-1 rounded-full bg-white/10 hover:bg-white/20 text-emerald-50 font-medium transition">Panduan Akun</a>
                <a href="{{ route('dti.guides', ['category' => 'Panduan E-Learning']) }}" class="px-2.5 sm:px-3 py-1 rounded-full bg-white/10 hover:bg-white/20 text-emerald-50 font-medium transition">E-Learning</a>
                <a href="{{ route('dti.faq') }}" class="px-2.5 sm:px-3 py-1 rounded-full bg-white/10 hover:bg-white/20 text-emerald-50 font-medium transition">FAQ Teknis</a>
            </div>
        </div>

        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-md">
                <div class="rounded-2xl sm:rounded-3xl bg-white/10 p-2 sm:p-2.5 backdrop-blur-md border border-white/20 shadow-2xl">
                    <img src="{{ asset('images/dti-hero.jpg') }}" alt="Ilustrasi Layanan Digital DTI Institut Hijau Indonesia"
                        class="w-full h-40 sm:h-64 lg:h-72 object-cover rounded-xl sm:rounded-2xl">
                </div>
                <div class="hidden sm:flex items-center gap-2.5 absolute -bottom-4 -left-4 rounded-2xl bg-white text-slate-900 px-3.5 py-2.5 shadow-xl border border-emerald-100">
                    <div class="h-8 w-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="text-[11px]">
                        <div class="font-extrabold text-slate-900">Pusat Panduan</div>
                        <div class="text-slate-500">PDF, Video &amp; Web</div>
                    </div>
                </div>
                <div class="hidden sm:flex items-center gap-2.5 absolute -top-3 -right-3 rounded-2xl bg-emerald-800 text-white px-3.5 py-2 shadow-xl border border-emerald-600/40">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                    <span class="text-[11px] font-bold">Support Aktif 4 Kanal</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pengumuman Pemeliharaan / Operasional Sistem -->
@if($announcements->isNotEmpty())
    <section class="space-y-3">
        @foreach($announcements as $ann)
            <div class="rounded-2xl border px-4 py-3 flex items-start justify-between gap-3 {{ $ann->type === 'outage' ? 'bg-red-50 border-red-200 text-red-900' : ($ann->type === 'maintenance' ? 'bg-amber-50 border-amber-200 text-amber-950' : 'bg-emerald-50 border-emerald-200 text-emerald-950') }}">
                <div class="text-xs">
                    <span class="font-extrabold uppercase tracking-wider mr-2">[{{ strtoupper($ann->type) }}]</span>
                    <strong>{{ $ann->title }}:</strong> {{ $ann->message }}
                </div>
                <span class="text-[11px] opacity-70 shrink-0">{{ $ann->created_at?->diffForHumans() }}</span>
            </div>
        @endforeach
    </section>
@endif

<!-- Kategori & Layanan Digital (Horizontal Auto-Slider) -->
<section class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Layanan Digital IHI</h2>
            <p class="text-xs text-slate-500">Geser untuk melihat seluruh aplikasi &amp; ekosistem digital Institut Hijau Indonesia.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" id="slider-prev" aria-label="Geser kiri"
                class="h-9 w-9 rounded-xl bg-white border border-slate-200 text-slate-700 hover:border-emerald-500 hover:text-emerald-800 flex items-center justify-center shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" id="slider-next" aria-label="Geser kanan"
                class="h-9 w-9 rounded-xl bg-white border border-slate-200 text-slate-700 hover:border-emerald-500 hover:text-emerald-800 flex items-center justify-center shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
            <a href="{{ route('dti.services') }}" class="ml-1 text-xs font-bold text-emerald-700 hover:underline whitespace-nowrap">Lihat semua &rarr;</a>
        </div>
    </div>

    <div id="services-slider" class="flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-3 -mx-1 px-1" style="scrollbar-width: none; -ms-overflow-style: none;">
        @foreach($services as $svc)
            @php
                $logoPath = $serviceLogos[$svc->slug] ?? 'images/logoihi.webp';
                $isDarkLogoBg = $svc->slug === 'green-forum';
                $host = parse_url($svc->app_url, PHP_URL_HOST) ?: $svc->app_url;
            @endphp
            <div class="snap-start shrink-0 w-[84%] sm:w-[47%] lg:w-[24%] group overflow-hidden rounded-3xl bg-white border border-slate-200 flex flex-col justify-between hover:border-emerald-400 hover:shadow-xl transition">
                <div>
                    <!-- Top Illustrated Eco Showcase Header -->
                    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-800 px-5 pt-5 pb-4">
                        <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-emerald-400/20 blur-xl"></div>
                        <div class="relative flex items-start justify-between gap-2">
                            <div class="h-18 w-18 sm:h-20 sm:w-20 rounded-2xl p-2.5 flex items-center justify-center shrink-0 shadow-md border {{ $isDarkLogoBg ? 'bg-emerald-950 border-emerald-700' : 'bg-white border-white/80' }}" style="height: 4.75rem; width: 4.75rem;">
                                <img src="{{ asset($logoPath) }}" alt="{{ $svc->name }}" class="h-full w-full object-contain group-hover:scale-105 transition duration-300">
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-white text-[10px] font-bold">{{ $svc->category }}</span>
                        </div>
                        <div class="relative mt-3 font-mono text-[10px] text-emerald-200/90 truncate">{{ $host }}</div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 space-y-2">
                        <h3 class="font-extrabold text-base text-slate-900 group-hover:text-emerald-800 transition leading-snug">{{ $svc->name }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">{{ $svc->short_description }}</p>
                        @if($svc->functions)
                            <div class="pt-1.5 text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                                <span class="font-bold text-emerald-800">Fungsi:</span> {{ $svc->functions }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-2">
                    <a href="{{ route('dti.services.show', $svc->slug) }}" class="text-xs font-bold text-emerald-800 hover:underline">Detail &rarr;</a>
                    <a href="{{ $svc->app_url }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-emerald-800 text-white text-[11px] font-bold hover:bg-emerald-900 shadow-xs transition">Buka &#8599;</a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<style>
    #services-slider::-webkit-scrollbar { display: none; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.getElementById('services-slider');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    if (!slider) return;

    const getStep = () => {
        const card = slider.firstElementChild;
        return card ? card.getBoundingClientRect().width + 16 : 300;
    };

    const slideNext = () => {
        if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 8) {
            slider.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            slider.scrollBy({ left: getStep(), behavior: 'smooth' });
        }
    };

    prevBtn?.addEventListener('click', () => {
        if (slider.scrollLeft <= 8) {
            slider.scrollTo({ left: slider.scrollWidth, behavior: 'smooth' });
        } else {
            slider.scrollBy({ left: -getStep(), behavior: 'smooth' });
        }
    });

    nextBtn?.addEventListener('click', slideNext);

    let timer = setInterval(slideNext, 3500);
    const pause = () => clearInterval(timer);
    const resume = () => { clearInterval(timer); timer = setInterval(slideNext, 3500); };

    slider.addEventListener('mouseenter', pause);
    slider.addEventListener('mouseleave', resume);
    slider.addEventListener('touchstart', pause, { passive: true });
    slider.addEventListener('touchend', resume);
});
</script>

<!-- Panduan Populer -->
<section class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-extrabold text-slate-900">Panduan Populer</h2>
        <a href="{{ route('dti.guides') }}" class="text-xs font-bold text-emerald-700 hover:underline">Buka Pusat Panduan &rarr;</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($popularGuides as $guide)
            @php
                $coverPath = $guide->format === 'pdf'
                    ? 'images/guide-cover-pdf.svg'
                    : ($guide->format === 'video' ? 'images/guide-cover-video.jpg' : 'images/guide-cover-web.jpg');
                $guideLogo = $serviceLogos[$guide->service?->slug ?? ''] ?? 'images/logoihi.webp';
            @endphp
            <a href="{{ route('dti.guides.show', $guide->slug) }}" class="group overflow-hidden rounded-3xl bg-white border border-slate-200 hover:border-emerald-400 hover:shadow-lg transition flex flex-col">
                <div class="relative h-40 w-full overflow-hidden bg-emerald-900">
                    <img src="{{ asset($coverPath) }}" alt="{{ $guide->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-slate-900/20"></div>
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide shadow-sm {{ $guide->format === 'pdf' ? 'bg-rose-600 text-white' : ($guide->format === 'video' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white') }}">
                        {{ $guide->format }}
                    </span>
                    <div class="absolute bottom-3 left-3 flex items-center gap-2">
                        <div class="h-8 w-8 rounded-xl bg-white/95 p-1 shadow-md flex items-center justify-center">
                            <img src="{{ asset($guideLogo) }}" alt="{{ $guide->service?->name ?? 'IHI' }}" class="h-full w-full object-contain">
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-black/45 backdrop-blur-sm text-white text-[10px] font-semibold">
                            {{ $guide->category }}
                        </span>
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-2">
                    <div class="space-y-1.5">
                        <h3 class="font-bold text-sm text-slate-900 group-hover:text-emerald-800 transition">{{ $guide->title }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $guide->summary }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-400">{{ $guide->service?->name ?? 'Umum' }}</span>
                        <span class="font-bold text-emerald-700">Baca panduan &rarr;</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- Ringkasan Kontak Tim DTI -->
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-50/80 via-white to-teal-50/70 border border-emerald-100 p-6 sm:p-8 shadow-sm space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="h-11 w-11 rounded-2xl bg-emerald-800 text-white flex items-center justify-center shadow-md shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Kontak Tim DTI</h2>
                <p class="text-xs text-slate-500">Hubungi kanal resmi kami sesuai kebutuhan layanan, inovasi, riset, atau dukungan teknis.</p>
            </div>
        </div>
        <a href="{{ route('dti.contact') }}" class="px-4 py-2 rounded-xl bg-white border border-emerald-200 text-xs font-bold text-emerald-800 hover:bg-emerald-800 hover:text-white transition shadow-sm">Detail kontak &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($contacts as $c)
            @php
                $isSupport = str_contains(strtolower($c->email), 'itsupport');
                $isRnd = str_contains(strtolower($c->email), 'rnd');
                $isInnov = str_contains(strtolower($c->email), 'innovation');
                $badgeBg = $isSupport ? 'bg-amber-50 text-amber-700 border-amber-200' : ($isRnd ? 'bg-sky-50 text-sky-700 border-sky-200' : ($isInnov ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200'));
            @endphp
            <div class="group rounded-2xl bg-white border border-slate-200/90 p-5 flex flex-col justify-between gap-4 hover:border-emerald-400 hover:shadow-md transition">
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="h-10 w-10 rounded-xl border flex items-center justify-center shrink-0 {{ $badgeBg }}">
                                @if($isSupport)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                @elseif($isRnd)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                @elseif($isInnov)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                @endif
                            </span>
                            <div>
                                <div class="font-extrabold text-sm text-slate-900 group-hover:text-emerald-800 transition">{{ $c->name }}</div>
                                <div class="text-[11px] text-slate-400">Kanal Resmi IHI</div>
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $c->description }}</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <a href="mailto:{{ $c->email }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200/80 font-mono text-[11px] font-bold text-emerald-800 hover:bg-emerald-100 transition">
                        {{ $c->email }}
                    </a>
                    <a href="mailto:{{ $c->email }}" class="text-xs font-bold text-emerald-700 hover:underline">Kirim Email &rarr;</a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection

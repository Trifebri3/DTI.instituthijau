@extends('layouts.dti')

@section('title', 'Layanan Digital — DTI Institut Hijau Indonesia')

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
    $darkBgSlugs = ['green-forum'];
@endphp
<div class="space-y-6">
    <!-- Directory Header Banner -->
    <div class="rounded-3xl bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 text-white p-6 sm:p-8 shadow-lg flex flex-col lg:flex-row lg:items-end justify-between gap-5">
        <div class="space-y-2 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold uppercase tracking-wider text-emerald-200">
                Digital Services Directory
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Temukan Layanan Digital Institut Hijau Indonesia</h1>
            <p class="text-xs sm:text-sm text-emerald-100/85 leading-relaxed">
                Katalog lengkap aplikasi pembelajaran, manajemen program, komunitas, dukungan teknis, serta sistem internal terintegrasi SSO.
            </p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('dti.services') }}" class="px-3.5 py-2 rounded-xl font-bold transition {{ $category === '' ? 'bg-white text-emerald-950 shadow-sm' : 'bg-white/10 text-emerald-100 hover:bg-white/20' }}">Semua</a>
            @foreach(['E-Learning', 'Program', 'Internal Portal', 'Layanan Lainnya'] as $cat)
                <a href="{{ route('dti.services', ['category' => $cat]) }}" class="px-3.5 py-2 rounded-xl font-bold transition {{ $category === $cat ? 'bg-white text-emerald-950 shadow-sm' : 'bg-white/10 text-emerald-100 hover:bg-white/20' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($services as $svc)
            @php
                $logoPath = $serviceLogos[$svc->slug] ?? 'images/logoihi.webp';
                $isDarkLogoBg = in_array($svc->slug, $darkBgSlugs, true);
                $host = parse_url($svc->app_url, PHP_URL_HOST) ?: $svc->app_url;
            @endphp
            <div class="group overflow-hidden rounded-3xl bg-white border border-slate-200 flex flex-col justify-between hover:border-emerald-400 hover:shadow-xl transition">
                <!-- Card Top Showcase with Large Logo -->
                <div class="bg-gradient-to-r from-emerald-50/90 via-white to-teal-50/70 border-b border-slate-100 p-5 sm:p-6 flex items-center gap-4 sm:gap-5">
                    <div class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl p-2.5 flex items-center justify-center shrink-0 shadow-sm border {{ $isDarkLogoBg ? 'bg-emerald-950 border-emerald-800' : 'bg-white border-emerald-100' }}">
                        <img src="{{ asset($logoPath) }}" alt="{{ $svc->name }}" class="h-full w-full object-contain">
                    </div>
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 text-[11px] font-bold">{{ $svc->category }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-mono text-[10px] font-semibold truncate">{{ $host }}</span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-emerald-800 transition leading-snug">{{ $svc->name }}</h2>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $svc->short_description }}</p>
                    </div>
                </div>

                <!-- Card Detailed Explanations -->
                <div class="p-5 sm:p-6 space-y-3 text-xs flex-1">
                    @if($svc->functions)
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3.5 space-y-1">
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-800">Fungsi &amp; Kegunaan</div>
                            <p class="text-slate-600 leading-relaxed">{{ $svc->functions }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @if($svc->target_users)
                            <div class="rounded-2xl bg-emerald-50/50 border border-emerald-100/80 p-3 space-y-1">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">Pengguna</div>
                                <p class="text-slate-600 leading-relaxed">{{ $svc->target_users }}</p>
                            </div>
                        @endif
                        @if($svc->access_requirements)
                            <div class="rounded-2xl bg-teal-50/50 border border-teal-100/80 p-3 space-y-1">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-teal-800">Persyaratan Akses</div>
                                <p class="text-slate-600 leading-relaxed">{{ $svc->access_requirements }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Footer Actions -->
                <div class="px-5 sm:px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-3">
                    <a href="{{ route('dti.services.show', $svc->slug) }}" class="text-xs font-bold text-emerald-800 hover:underline">Lihat detail &amp; panduan &rarr;</a>
                    <a href="{{ $svc->app_url }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-900 shadow-sm transition">Buka Aplikasi &#8599;</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

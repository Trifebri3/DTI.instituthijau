@extends('layouts.dti')

@section('title', 'Pusat Panduan — DTI Institut Hijau Indonesia')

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
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">User Guide &amp; Tutorials</div>
            <h1 class="text-2xl font-extrabold text-slate-900 mt-0.5">Pusat Panduan</h1>
            <p class="text-xs text-slate-500 mt-1">Buku Panduan (PDF), Video Tutorial, dan Panduan Online langkah demi langkah.</p>
        </div>

        <form action="{{ route('dti.guides') }}" method="GET" class="flex flex-wrap gap-2 text-xs">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari panduan..." class="rounded-xl border border-slate-300 px-3 py-2 bg-white">
            <select name="category" class="rounded-xl border border-slate-300 px-3 py-2 bg-white">
                <option value="">Semua Kategori</option>
                @foreach(['Panduan Pendaftaran', 'Panduan Akun', 'Panduan E-Learning', 'Panduan Program', 'Panduan Teknis'] as $cat)
                    <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <select name="format" class="rounded-xl border border-slate-300 px-3 py-2 bg-white">
                <option value="">Semua Format</option>
                <option value="web" @selected($format === 'web')>Web (Online)</option>
                <option value="pdf" @selected($format === 'pdf')>PDF</option>
                <option value="video" @selected($format === 'video')>Video</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse($guides as $guide)
            @php
                $coverPath = $guide->format === 'pdf'
                    ? 'images/guide-cover-pdf.svg'
                    : ($guide->format === 'video' ? 'images/guide-cover-video.jpg' : 'images/guide-cover-web.jpg');
                $guideLogo = $serviceLogos[$guide->service?->slug ?? ''] ?? 'images/logoihi.webp';
            @endphp
            <a href="{{ route('dti.guides.show', $guide->slug) }}" class="group overflow-hidden rounded-3xl bg-white border border-slate-200 flex flex-col justify-between hover:border-emerald-400 hover:shadow-lg transition">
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
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="space-y-2">
                        <h2 class="font-extrabold text-base text-slate-900 group-hover:text-emerald-800 transition">{{ $guide->title }}</h2>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $guide->summary }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                        <span>{{ $guide->service?->name ?? 'Umum' }}</span>
                        <span class="font-bold text-emerald-700">Baca panduan &rarr;</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="md:col-span-3 rounded-2xl bg-white border border-slate-200 p-8 text-center text-xs text-slate-400">Tidak ada panduan yang cocok.</div>
        @endforelse
    </div>
</div>
@endsection

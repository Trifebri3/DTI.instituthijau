@extends('layouts.dti')

@section('title', $service->name . ' — Layanan Digital DTI')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <a href="{{ route('dti.services') }}" class="inline-flex text-xs font-semibold text-emerald-800 hover:underline">&larr; Kembali ke Direktori Layanan</a>

    <div class="rounded-3xl bg-white border border-slate-200 p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold">{{ $service->category }}</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-2">{{ $service->name }}</h1>
                <p class="text-sm text-slate-600 mt-1">{{ $service->short_description }}</p>
            </div>
            <a href="{{ $service->app_url }}" target="_blank" class="px-5 py-3 rounded-2xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-900 shadow-xs">
                Buka Aplikasi &#8599;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-slate-100 text-xs">
            <div class="rounded-2xl bg-slate-50 p-4 space-y-1">
                <div class="font-bold text-slate-900">Fungsi &amp; Kegunaan</div>
                <p class="text-slate-600 leading-relaxed">{{ $service->functions ?: '-' }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 space-y-1">
                <div class="font-bold text-slate-900">Siapa yang Dapat Menggunakan</div>
                <p class="text-slate-600 leading-relaxed">{{ $service->target_users ?: '-' }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 space-y-1">
                <div class="font-bold text-slate-900">Persyaratan Akses</div>
                <p class="text-slate-600 leading-relaxed">{{ $service->access_requirements ?: '-' }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-3xl bg-white border border-slate-200 p-6 space-y-4">
        <h2 class="text-base font-extrabold text-slate-900">Panduan &amp; Tutorial Terkait</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            @forelse($service->guides as $g)
                <a href="{{ route('dti.guides.show', $g->slug) }}" class="p-4 rounded-2xl border border-slate-200 hover:border-emerald-400 space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-emerald-700">{{ $g->category }}</span>
                        <span class="px-2 py-0.5 rounded bg-slate-100 font-bold uppercase">{{ $g->format }}</span>
                    </div>
                    <div class="font-bold text-sm text-slate-900">{{ $g->title }}</div>
                    <p class="text-slate-500">{{ $g->summary }}</p>
                </a>
            @empty
                <p class="text-slate-400">Belum ada panduan khusus untuk layanan ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

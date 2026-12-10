@extends('layouts.dti')

@section('title', 'Kontak Tim DTI — Institut Hijau Indonesia')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="text-center space-y-2">
        <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Contact &amp; Communication</div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Hubungi Kanal Resmi DTI</h1>
        <p class="text-xs text-slate-500">Pilih alamat email resmi sesuai kebutuhan komunikasi Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($channels as $ch)
            @php
                $isSupport = str_contains(strtolower($ch->email), 'itsupport');
                $isRnd = str_contains(strtolower($ch->email), 'rnd');
                $isInnov = str_contains(strtolower($ch->email), 'innovation');
                $badgeBg = $isSupport ? 'bg-amber-50 text-amber-700 border-amber-200' : ($isRnd ? 'bg-sky-50 text-sky-700 border-sky-200' : ($isInnov ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200'));
            @endphp
            <div class="group rounded-3xl bg-white border border-slate-200 p-6 flex flex-col justify-between gap-4 hover:border-emerald-400 hover:shadow-lg transition">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-2xl border flex items-center justify-center shrink-0 {{ $badgeBg }}">
                            @if($isSupport)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            @elseif($isRnd)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                            @elseif($isInnov)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            @endif
                        </div>
                        <h2 class="text-base font-extrabold text-slate-900 group-hover:text-emerald-800 transition">{{ $ch->name }}</h2>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $ch->description }}</p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <a href="mailto:{{ $ch->email }}" class="inline-block px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 font-mono text-xs font-bold text-emerald-800 hover:bg-emerald-100 transition">
                        {{ $ch->email }}
                    </a>
                    <a href="mailto:{{ $ch->email }}" class="text-xs font-bold text-emerald-700 hover:underline">Kirim Email &rarr;</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@extends('layouts.dti')

@section('title', 'FAQ — Tanya Jawab Teknis DTI')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="text-center space-y-2">
        <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Frequently Asked Questions</div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Tanya Jawab Teknis</h1>
        <p class="text-xs text-slate-500">Temukan jawaban cepat seputar akun, pendaftaran, E-Learning, dan sertifikat.</p>
    </div>

    <form action="{{ route('dti.faq') }}" method="GET" class="flex flex-wrap gap-2 text-xs">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari pertanyaan..." class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 bg-white">
        <select name="category" class="rounded-xl border border-slate-300 px-3 py-2.5 bg-white">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-800 text-white font-bold">Cari</button>
    </form>

    <div class="space-y-3">
        @forelse($faqs as $faq)
            <details class="group rounded-2xl bg-white border border-slate-200 p-5 open:border-emerald-400 transition">
                <summary class="cursor-pointer list-none flex items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-emerald-700">{{ $faq->category }}</span>
                        <h2 class="font-bold text-sm text-slate-900 mt-0.5">{{ $faq->question }}</h2>
                    </div>
                    <span class="text-emerald-700 font-bold text-lg group-open:rotate-45 transition">+</span>
                </summary>
                <p class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-600 leading-relaxed">{{ $faq->answer }}</p>
            </details>
        @empty
            <div class="rounded-2xl bg-white border border-slate-200 p-8 text-center text-xs text-slate-400">Tidak ada FAQ yang ditemukan.</div>
        @endforelse
    </div>
</div>
@endsection

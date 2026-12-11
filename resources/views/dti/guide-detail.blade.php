@extends('layouts.dti')

@section('title', $guide->title . ' — Pusat Panduan DTI')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('dti.guides') }}" class="inline-flex text-xs font-semibold text-emerald-800 hover:underline">&larr; Kembali ke Pusat Panduan</a>

    <article class="overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm">
        @php
            $coverPath = $guide->format === 'pdf'
                ? 'images/guide-cover-pdf.svg'
                : ($guide->format === 'video' ? 'images/guide-cover-video.jpg' : 'images/guide-cover-web.jpg');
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
            $guideLogo = $serviceLogos[$guide->service?->slug ?? ''] ?? 'images/logoihi.webp';
        @endphp

        <!-- Sampul Panduan -->
        <div class="relative h-48 sm:h-60 w-full overflow-hidden bg-emerald-950">
            <img src="{{ asset($coverPath) }}" alt="{{ $guide->title }}" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-900/20 to-transparent"></div>
            <span class="absolute top-4 right-4 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wide shadow-sm {{ $guide->format === 'pdf' ? 'bg-rose-600 text-white' : ($guide->format === 'video' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white') }}">
                {{ $guide->format }}
            </span>
            <div class="absolute bottom-4 left-6 flex items-center gap-3">
                <div class="h-11 w-11 rounded-2xl bg-white/95 p-1.5 shadow-md flex items-center justify-center">
                    <img src="{{ asset($guideLogo) }}" alt="{{ $guide->service?->name ?? 'IHI' }}" class="h-full w-full object-contain">
                </div>
                <div class="text-white">
                    <div class="text-[11px] font-bold text-emerald-200">{{ $guide->category }}</div>
                    @if($guide->service)
                        <div class="text-xs font-semibold">{{ $guide->service->name }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-bold">{{ $guide->category }}</span>
            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 font-bold uppercase">{{ $guide->format }}</span>
            @if($guide->service)
                <span class="text-slate-500">&middot; {{ $guide->service->name }}</span>
            @endif
        </div>

        <h1 class="text-2xl font-extrabold text-slate-900">{{ $guide->title }}</h1>
        @if($guide->summary)
            <p class="text-sm text-slate-600">{{ $guide->summary }}</p>
        @endif

        @if($guide->format === 'pdf')
            @php
                $pdfBasename = $guide->pdf_path ? basename($guide->pdf_path) : null;
                if ($guide->pdf_path && file_exists(public_path('storage/' . $guide->pdf_path))) {
                    $pdfHref = asset('storage/' . $guide->pdf_path);
                } elseif ($pdfBasename && file_exists(public_path('docs/manual-book/' . $pdfBasename))) {
                    $pdfHref = asset('docs/manual-book/' . $pdfBasename);
                } else {
                    $pdfHref = $guide->pdf_path ? asset('storage/' . $guide->pdf_path) : $guide->pdf_url;
                }
                $canPreviewPdf = $guide->pdf_path || ($pdfHref && preg_match('/\.pdf(\?.*)?$/i', $pdfHref));
            @endphp
            <div class="space-y-3">
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-5 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-xs text-emerald-950 font-semibold">Dokumen Buku Panduan PDF siap dibaca / diunduh.</div>
                    <a href="{{ $pdfHref }}" target="_blank"
                       class="px-4 py-2.5 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-900">
                        Unduh / Buka PDF &#8599;
                    </a>
                </div>
                @if($canPreviewPdf)
                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100" style="height: 560px;">
                        <iframe src="{{ $pdfHref }}" title="{{ $guide->title }}" class="w-full h-full border-0"></iframe>
                    </div>
                @endif
            </div>
        @endif

        @if($guide->format === 'video' && $guide->video_url)
            @php
                $vUrl = trim($guide->video_url);
                $embedUrl = null;
                $isDirectVideo = preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $vUrl);

                if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i', $vUrl, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1] . '?rel=0';
                } elseif (preg_match('/drive\.google\.com\/file\/d\/([A-Za-z0-9_-]+)/i', $vUrl, $m)) {
                    $embedUrl = 'https://drive.google.com/file/d/' . $m[1] . '/preview';
                } elseif (preg_match('/vimeo\.com\/(\d+)/i', $vUrl, $m)) {
                    $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
                }
            @endphp

            <div class="space-y-3">
                @if($embedUrl)
                    <div class="relative w-full overflow-hidden rounded-2xl bg-slate-950 shadow-lg border border-slate-200" style="aspect-ratio: 16 / 9;">
                        <iframe src="{{ $embedUrl }}" title="{{ $guide->title }}"
                            class="w-full h-full border-0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    </div>
                @elseif($isDirectVideo)
                    <div class="relative w-full overflow-hidden rounded-2xl bg-black shadow-lg border border-slate-200" style="aspect-ratio: 16 / 9;">
                        <video controls playsinline class="w-full h-full object-contain">
                            <source src="{{ $vUrl }}">
                            Browser Anda tidak mendukung pemutar video HTML5.
                        </video>
                    </div>
                @endif

                <div class="rounded-2xl bg-slate-900 text-white px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-xs font-semibold text-slate-200">Video Tutorial Langkah demi Langkah</div>
                    <a href="{{ $vUrl }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-500 transition">
                        Buka Video di Tab Baru &#8599;
                    </a>
                </div>
            </div>
        @endif

        @if($guide->content)
            @php
                $isHtml = strip_tags($guide->content) !== $guide->content;
            @endphp
            <div class="guide-prose pt-5 border-t border-slate-100 text-sm text-slate-700 leading-relaxed">
                @if($isHtml)
                    {!! $guide->content !!}
                @else
                    <div class="whitespace-pre-line">{{ $guide->content }}</div>
                @endif
            </div>
        @endif
        </div>
    </article>
</div>

<style>
    .guide-prose h1 { font-size: 1.45rem; font-weight: 800; color: #0f172a; margin: 1.25rem 0 0.6rem; }
    .guide-prose h2 { font-size: 1.2rem; font-weight: 800; color: #064e3b; margin: 1.1rem 0 0.5rem; }
    .guide-prose h3 { font-size: 1.05rem; font-weight: 700; color: #065f46; margin: 0.9rem 0 0.4rem; }
    .guide-prose p { margin-bottom: 0.75rem; }
    .guide-prose ul { list-style: disc; padding-left: 1.4rem; margin-bottom: 0.85rem; }
    .guide-prose ol { list-style: decimal; padding-left: 1.4rem; margin-bottom: 0.85rem; }
    .guide-prose li { margin-bottom: 0.3rem; }
    .guide-prose a { color: #047857; font-weight: 600; text-decoration: underline; }
    .guide-prose blockquote { border-left: 4px solid #10b981; background: #ecfdf5; padding: 0.75rem 1rem; border-radius: 0.75rem; margin: 1rem 0; color: #065f46; }
    .guide-prose pre { background: #0f172a; color: #f8fafc; padding: 0.9rem 1rem; border-radius: 0.75rem; overflow-x: auto; font-size: 0.8rem; margin: 0.9rem 0; }
    .guide-prose img { max-width: 100%; height: auto; border-radius: 1rem; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(15,23,42,0.08); margin: 1rem 0; }
</style>
@endsection

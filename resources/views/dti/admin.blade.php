@extends('layouts.dti')

@section('title', 'CMS Admin DTI — Digital Technology & Innovation')

@section('content')
<div class="space-y-8">
    <!-- Admin Header -->
    <div class="rounded-3xl bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 text-white p-6 sm:p-8 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold text-emerald-200">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                SSO Verified &middot; {{ auth()->user()->email }}
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">CMS Admin DTI Service Center</h1>
            <p class="text-xs text-emerald-100/85">Kelola penuh (Tambah, Ubah, Hapus) Layanan Digital, Panduan, FAQ, Pengumuman, dan Kanal Kontak.</p>
        </div>
        <div class="grid grid-cols-5 gap-2 text-center text-[11px]">
            <a href="#sec-services" class="rounded-2xl bg-white/10 hover:bg-white/20 px-3 py-2 transition"><div class="text-base font-extrabold">{{ $services->count() }}</div><div class="text-emerald-200">Layanan</div></a>
            <a href="#sec-guides" class="rounded-2xl bg-white/10 hover:bg-white/20 px-3 py-2 transition"><div class="text-base font-extrabold">{{ $guides->count() }}</div><div class="text-emerald-200">Panduan</div></a>
            <a href="#sec-faqs" class="rounded-2xl bg-white/10 hover:bg-white/20 px-3 py-2 transition"><div class="text-base font-extrabold">{{ $faqs->count() }}</div><div class="text-emerald-200">FAQ</div></a>
            <a href="#sec-announcements" class="rounded-2xl bg-white/10 hover:bg-white/20 px-3 py-2 transition"><div class="text-base font-extrabold">{{ $announcements->count() }}</div><div class="text-emerald-200">Info</div></a>
            <a href="#sec-contacts" class="rounded-2xl bg-white/10 hover:bg-white/20 px-3 py-2 transition"><div class="text-base font-extrabold">{{ $contacts->count() }}</div><div class="text-emerald-200">Kontak</div></a>
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-xs text-red-800 space-y-1">
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <!-- 1. LAYANAN DIGITAL CRUD -->
    <section id="sec-services" class="rounded-3xl bg-white border border-slate-200 p-6 space-y-5 text-xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">1. Layanan Digital ({{ $services->count() }})</h2>
                <p class="text-slate-500">Tambah, edit, atau hapus aplikasi pada direktori layanan.</p>
            </div>
        </div>

        <details class="rounded-2xl bg-emerald-50/50 border border-emerald-200/80 p-4">
            <summary class="cursor-pointer font-bold text-emerald-900">+ Tambah Layanan Digital Baru</summary>
            <form action="{{ route('dti.admin.services.store') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="text" name="name" placeholder="Nama Aplikasi / Layanan" required class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <select name="category" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                        <option value="E-Learning">E-Learning</option>
                        <option value="Program">Program</option>
                        <option value="Internal Portal">Internal Portal</option>
                        <option value="Layanan Lainnya">Layanan Lainnya</option>
                    </select>
                    <input type="url" name="app_url" placeholder="https://..." required class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                </div>
                <textarea name="short_description" rows="2" placeholder="Deskripsi singkat layanan..." required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2"></textarea>
                <textarea name="functions" rows="2" placeholder="Fungsi & kegunaan aplikasi..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2"></textarea>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="text" name="target_users" placeholder="Siapa yang dapat menggunakan?" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <input type="text" name="access_requirements" placeholder="Persyaratan akses..." class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <input type="number" name="sort_order" value="10" min="0" placeholder="Urutan" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                </div>
                <button class="px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold hover:bg-emerald-900">Simpan Layanan</button>
            </form>
        </details>

        <div class="space-y-2.5">
            @foreach($services as $svc)
                <div class="rounded-2xl border border-slate-200 p-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-bold text-[10px] mr-1.5">{{ $svc->category }}</span>
                            <strong class="text-sm text-slate-900">{{ $svc->name }}</strong>
                            <span class="ml-2 font-mono text-[11px] text-slate-400">{{ $svc->app_url }}</span>
                        </div>
                        <form action="{{ route('dti.admin.services.destroy', $svc) }}" method="POST" onsubmit="return confirm('Hapus layanan {{ $svc->name }}?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 rounded-lg bg-red-50 text-red-700 font-bold hover:bg-red-100">Hapus</button>
                        </form>
                    </div>
                    <details class="text-[11px]">
                        <summary class="cursor-pointer font-bold text-emerald-700">Edit Layanan</summary>
                        <form action="{{ route('dti.admin.services.update', $svc) }}" method="POST" class="mt-3 space-y-2 bg-slate-50 p-3 rounded-xl">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <input type="text" name="name" value="{{ $svc->name }}" required class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                <select name="category" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                    @foreach(['E-Learning', 'Program', 'Internal Portal', 'Layanan Lainnya'] as $cat)
                                        <option value="{{ $cat }}" @selected($svc->category === $cat)>{{ $cat }}</option>
                                    @endforeach
                                </select>
                                <input type="url" name="app_url" value="{{ $svc->app_url }}" required class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                            </div>
                            <textarea name="short_description" rows="2" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5">{{ $svc->short_description }}</textarea>
                            <textarea name="functions" rows="2" placeholder="Fungsi & kegunaan..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5">{{ $svc->functions }}</textarea>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <input type="text" name="target_users" value="{{ $svc->target_users }}" placeholder="Pengguna" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                <input type="text" name="access_requirements" value="{{ $svc->access_requirements }}" placeholder="Persyaratan" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                <input type="number" name="sort_order" value="{{ $svc->sort_order }}" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                            </div>
                            <div class="flex items-center gap-4 pt-1">
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($svc->is_active)> Aktif</label>
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" @checked($svc->is_featured)> Tampil di Beranda</label>
                                <button class="px-3.5 py-1.5 rounded-lg bg-emerald-800 text-white font-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </details>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 2. PUSAT PANDUAN CRUD -->
    <section id="sec-guides" class="rounded-3xl bg-white border border-slate-200 p-6 space-y-5 text-xs">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">2. Pusat Panduan ({{ $guides->count() }})</h2>
            <p class="text-slate-500">Kelola panduan online (Web), buku panduan (PDF), dan Video Tutorial.</p>
        </div>

        <details class="rounded-2xl bg-emerald-50/50 border border-emerald-200/80 p-4">
            <summary class="cursor-pointer font-bold text-emerald-900">+ Tambah Panduan Baru</summary>
            <form action="{{ route('dti.admin.guides.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <input type="text" name="title" placeholder="Judul Panduan" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <select name="category" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                        @foreach(['Panduan Pendaftaran', 'Panduan Akun', 'Panduan E-Learning', 'Panduan Program', 'Panduan Teknis'] as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                    <select name="format" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                        <option value="web">Web (Online)</option>
                        <option value="pdf">PDF</option>
                        <option value="video">Video Tutorial</option>
                    </select>
                    <select name="digital_service_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                        <option value="">-- Terkait Layanan (Opsional) --</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}">{{ $svc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <input type="text" name="summary" placeholder="Ringkasan singkat panduan..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2">
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Isi Panduan (Rich Text Editor — Bisa Upload Banyak Gambar)</label>
                    <div class="rounded-xl overflow-hidden border border-slate-300 bg-white">
                        <div class="quill-guide-editor min-h-[180px]" data-target="create-guide-content"></div>
                    </div>
                    <textarea id="create-guide-content" name="content" class="hidden"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="url" name="video_url" placeholder="Link Video Tutorial (opsional)" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <input type="url" name="pdf_url" placeholder="Link PDF eksternal (opsional)" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <input type="file" name="pdf_file" accept=".pdf" class="text-[11px]">
                </div>
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_popular" value="1"> Tampilkan di Panduan Populer</label>
                <div><button class="px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold">Publikasikan Panduan</button></div>
            </form>
        </details>

        <div class="space-y-2.5">
            @foreach($guides as $guide)
                <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 font-bold uppercase text-[10px] mr-1.5">{{ $guide->format }}</span>
                            <strong class="text-sm text-slate-900">{{ $guide->title }}</strong>
                            <span class="ml-2 text-emerald-700 font-semibold">{{ $guide->category }}</span>
                        </div>
                        <form action="{{ route('dti.admin.guides.destroy', $guide) }}" method="POST" onsubmit="return confirm('Hapus panduan ini?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 rounded-lg bg-red-50 text-red-700 font-bold hover:bg-red-100">Hapus</button>
                        </form>
                    </div>
                    <details class="text-[11px]">
                        <summary class="cursor-pointer font-bold text-emerald-700">Edit Panduan</summary>
                        <form action="{{ route('dti.admin.guides.update', $guide) }}" method="POST" enctype="multipart/form-data" class="mt-3 space-y-2 bg-slate-50 p-3 rounded-xl">
                            @csrf @method('PUT')
                            <input type="text" name="title" value="{{ $guide->title }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <select name="category" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                    @foreach(['Panduan Pendaftaran', 'Panduan Akun', 'Panduan E-Learning', 'Panduan Program', 'Panduan Teknis'] as $cat)
                                        <option value="{{ $cat }}" @selected($guide->category === $cat)>{{ $cat }}</option>
                                    @endforeach
                                </select>
                                <select name="format" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                    <option value="web" @selected($guide->format === 'web')>Web</option>
                                    <option value="pdf" @selected($guide->format === 'pdf')>PDF</option>
                                    <option value="video" @selected($guide->format === 'video')>Video</option>
                                </select>
                                <select name="digital_service_id" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                    <option value="">-- Umum --</option>
                                    @foreach($services as $svc)
                                        <option value="{{ $svc->id }}" @selected($guide->digital_service_id === $svc->id)>{{ $svc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="text" name="summary" value="{{ $guide->summary }}" placeholder="Ringkasan" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                            <div class="space-y-1">
                                <label class="block text-[11px] font-bold text-slate-700">Isi Panduan (Rich Text Editor &amp; Gambar)</label>
                                <div class="rounded-xl overflow-hidden border border-slate-300 bg-white">
                                    <div class="quill-guide-editor min-h-[160px]" data-target="edit-guide-content-{{ $guide->id }}"></div>
                                </div>
                                <textarea id="edit-guide-content-{{ $guide->id }}" name="content" class="hidden">{!! $guide->content !!}</textarea>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <input type="url" name="video_url" value="{{ $guide->video_url }}" placeholder="URL Video" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                <input type="url" name="pdf_url" value="{{ $guide->pdf_url }}" placeholder="URL PDF" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                <input type="file" name="pdf_file" accept=".pdf" class="text-[11px]">
                            </div>
                            <div class="flex flex-wrap items-center gap-4 pt-1">
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($guide->is_active)> Aktif</label>
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_popular" value="1" @checked($guide->is_popular)> Panduan Populer</label>
                                <button class="px-3.5 py-1.5 rounded-lg bg-emerald-800 text-white font-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </details>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 3. FAQ TEKNIS CRUD -->
    <section id="sec-faqs" class="rounded-3xl bg-white border border-slate-200 p-6 space-y-5 text-xs">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">3. FAQ — Tanya Jawab Teknis ({{ $faqs->count() }})</h2>
        </div>

        <details class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
            <summary class="cursor-pointer font-bold text-slate-900">+ Tambah FAQ Baru</summary>
            <form action="{{ route('dti.admin.faqs.store') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="text" name="category" placeholder="Kategori (misal: Akun & Login)" required class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <input type="text" name="question" placeholder="Pertanyaan..." required class="sm:col-span-2 rounded-xl border border-slate-300 bg-white px-3 py-2">
                </div>
                <textarea name="answer" rows="2" placeholder="Jawaban..." required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2"></textarea>
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold">Simpan FAQ</button>
            </form>
        </details>

        <div class="space-y-2.5">
            @foreach($faqs as $faq)
                <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-bold text-[10px] mr-1.5">{{ $faq->category }}</span>
                            <strong class="text-sm text-slate-900">{{ $faq->question }}</strong>
                        </div>
                        <form action="{{ route('dti.admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Hapus FAQ ini?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 rounded-lg bg-red-50 text-red-700 font-bold hover:bg-red-100">Hapus</button>
                        </form>
                    </div>
                    <details class="text-[11px]">
                        <summary class="cursor-pointer font-bold text-emerald-700">Edit FAQ</summary>
                        <form action="{{ route('dti.admin.faqs.update', $faq) }}" method="POST" class="mt-3 space-y-2 bg-slate-50 p-3 rounded-xl">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <input type="text" name="category" value="{{ $faq->category }}" required class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                <input type="text" name="question" value="{{ $faq->question }}" required class="sm:col-span-2 rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                            </div>
                            <textarea name="answer" rows="2" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5">{{ $faq->answer }}</textarea>
                            <div class="flex items-center gap-4">
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($faq->is_active)> Aktif</label>
                                <button class="px-3.5 py-1.5 rounded-lg bg-slate-900 text-white font-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </details>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 4. PENGUMUMAN OPERASIONAL CRUD -->
    <section id="sec-announcements" class="rounded-3xl bg-white border border-slate-200 p-6 space-y-5 text-xs">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">4. Pengumuman Operasional Sistem ({{ $announcements->count() }})</h2>
        </div>

        <details class="rounded-2xl bg-amber-50/60 border border-amber-200 p-4">
            <summary class="cursor-pointer font-bold text-amber-900">+ Buat Pengumuman Baru</summary>
            <form action="{{ route('dti.admin.announcements.store') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="text" name="title" placeholder="Judul pengumuman" required class="sm:col-span-2 rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <select name="type" class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                        <option value="maintenance">Pemeliharaan Sistem</option>
                        <option value="update">Pembaruan Aplikasi</option>
                        <option value="outage">Gangguan Layanan</option>
                        <option value="access">Perubahan Akses</option>
                        <option value="new_service">Layanan Baru</option>
                    </select>
                </div>
                <textarea name="message" rows="2" placeholder="Isi pengumuman singkat..." required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2"></textarea>
                <button class="px-4 py-2 rounded-xl bg-amber-600 text-white font-bold">Publikasikan</button>
            </form>
        </details>

        <div class="space-y-2.5">
            @foreach($announcements as $ann)
                <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 font-bold uppercase text-[10px] mr-1.5">{{ $ann->type }}</span>
                            <strong class="text-sm text-slate-900">{{ $ann->title }}</strong>
                        </div>
                        <form action="{{ route('dti.admin.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 rounded-lg bg-red-50 text-red-700 font-bold hover:bg-red-100">Hapus</button>
                        </form>
                    </div>
                    <details class="text-[11px]">
                        <summary class="cursor-pointer font-bold text-emerald-700">Edit Pengumuman</summary>
                        <form action="{{ route('dti.admin.announcements.update', $ann) }}" method="POST" class="mt-3 space-y-2 bg-slate-50 p-3 rounded-xl">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <input type="text" name="title" value="{{ $ann->title }}" required class="sm:col-span-2 rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                <select name="type" class="rounded-xl border border-slate-300 bg-white px-3 py-1.5">
                                    @foreach(['maintenance', 'update', 'outage', 'access', 'new_service'] as $tp)
                                        <option value="{{ $tp }}" @selected($ann->type === $tp)>{{ $tp }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <textarea name="message" rows="2" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5">{{ $ann->message }}</textarea>
                            <div class="flex items-center gap-4">
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($ann->is_active)> Aktif</label>
                                <button class="px-3.5 py-1.5 rounded-lg bg-amber-600 text-white font-bold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </details>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 5. KANAL KONTAK DTI CRUD -->
    <section id="sec-contacts" class="rounded-3xl bg-white border border-slate-200 p-6 space-y-5 text-xs">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">5. Kanal Kontak Tim DTI ({{ $contacts->count() }})</h2>
        </div>

        <details class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
            <summary class="cursor-pointer font-bold text-slate-900">+ Tambah Kanal Kontak Baru</summary>
            <form action="{{ route('dti.admin.contacts.store') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <input type="text" name="name" placeholder="Nama Kanal" required class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                    <input type="email" name="email" placeholder="email@instituthijauindonesia.or.id" required class="rounded-xl border border-slate-300 bg-white px-3 py-2">
                </div>
                <textarea name="description" rows="2" placeholder="Keterangan fungsi kanal..." required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2"></textarea>
                <button class="px-4 py-2 rounded-xl bg-emerald-800 text-white font-bold">Tambah Kanal</button>
            </form>
        </details>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($contacts as $c)
                <div class="rounded-2xl border border-slate-200 p-4 space-y-3">
                    <form action="{{ route('dti.admin.contacts.update', $c) }}" method="POST" class="space-y-2">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $c->name }}" required class="w-full rounded-xl border border-slate-300 px-3 py-1.5 font-bold">
                        <input type="email" name="email" value="{{ $c->email }}" required class="w-full rounded-xl border border-slate-300 px-3 py-1.5 font-mono">
                        <textarea name="description" rows="2" required class="w-full rounded-xl border border-slate-300 px-3 py-1.5">{{ $c->description }}</textarea>
                        <div class="flex items-center justify-between pt-1">
                            <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($c->is_active)> Aktif</label>
                            <button class="px-3.5 py-1.5 rounded-xl bg-emerald-800 text-white font-bold">Simpan</button>
                        </div>
                    </form>
                    <form action="{{ route('dti.admin.contacts.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus kanal kontak {{ $c->name }}?')">
                        @csrf @method('DELETE')
                        <button class="text-[11px] font-bold text-red-600 hover:underline">Hapus kanal</button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>
</div>

<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploadUrl = @json(route('dti.admin.guides.upload-image'));
    const csrfToken = @json(csrf_token());

    async function uploadImageToServer(file) {
        const formData = new FormData();
        formData.append('image', file);
        const res = await fetch(uploadUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        });
        if (!res.ok) throw new Error('Gagal mengunggah gambar');
        const data = await res.json();
        return data.url;
    }

    document.querySelectorAll('.quill-guide-editor').forEach(function (el) {
        const targetId = el.getAttribute('data-target');
        const textarea = document.getElementById(targetId);
        if (!textarea) return;

        const quill = new Quill(el, {
            theme: 'snow',
            placeholder: 'Tulis langkah panduan lengkap, tambahkan heading, daftar, link, dan sisipkan banyak gambar...',
            modules: {
                toolbar: {
                    container: [
                        [{ header: [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['blockquote', 'code-block', 'link', 'image'],
                        ['clean'],
                    ],
                    handlers: {
                        image: function () {
                            const input = document.createElement('input');
                            input.setAttribute('type', 'file');
                            input.setAttribute('accept', 'image/*');
                            input.setAttribute('multiple', 'multiple');
                            input.click();

                            input.onchange = async () => {
                                const files = Array.from(input.files || []);
                                for (const file of files) {
                                    try {
                                        const url = await uploadImageToServer(file);
                                        const range = quill.getSelection(true) || { index: quill.getLength() };
                                        quill.insertEmbed(range.index, 'image', url, 'user');
                                        quill.setSelection(range.index + 1);
                                    } catch (err) {
                                        alert('Gagal mengunggah gambar: ' + file.name);
                                    }
                                }
                            };
                        }
                    }
                }
            }
        });

        // Pre-fill existing content (supports both HTML and legacy plain text)
        if (textarea.value.trim() !== '') {
            if (/<[a-z][\s\S]*>/i.test(textarea.value)) {
                quill.root.innerHTML = textarea.value;
            } else {
                quill.setText(textarea.value);
            }
        }

        const form = el.closest('form');
        if (form) {
            form.addEventListener('submit', function () {
                const html = quill.root.innerHTML;
                textarea.value = html === '<p><br></p>' ? '' : html;
            });
        }
    });
});
</script>
@endsection
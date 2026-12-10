@extends('layouts.dti')

@section('title', 'Akses Ditolak (403) — DTI Institut Hijau Indonesia')

@section('content')
<div class="max-w-lg mx-auto my-8 rounded-3xl bg-white border border-red-200 p-8 text-center shadow-sm space-y-4">
    <div class="mx-auto h-14 w-14 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center border border-red-100">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
    </div>
    <div class="text-xs font-extrabold uppercase tracking-wider text-red-600">Akses Ditolak &middot; 403</div>
    <h1 class="text-xl font-extrabold text-slate-900">Halaman Khusus Akun DTI</h1>
    <p class="text-xs text-slate-600 leading-relaxed">
        {{ $exception->getMessage() ?: 'Dashboard CMS Admin DTI hanya dapat diakses melalui SSO resmi menggunakan akun dti@instituthijauindonesia.or.id.' }}
    </p>
    <div class="pt-2 flex flex-wrap justify-center gap-2">
        <a href="{{ route('dti.home') }}" class="px-4 py-2 rounded-xl bg-emerald-800 text-white text-xs font-bold hover:bg-emerald-900">Kembali ke Beranda</a>
    </div>
</div>
@endsection
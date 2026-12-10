<?php

namespace Database\Seeders;

use App\Models\ContactChannel;
use App\Models\DigitalService;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\SystemAnnouncement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dti@instituthijauindonesia.or.id'],
            [
                'name' => 'Digital Technology & Innovation',
                'password' => Hash::make('IHIDti2026!'),
                'email_verified_at' => now(),
            ]
        );

        $services = [
            [
                'name' => 'E-Learning IHI (LMS)',
                'slug' => 'e-learning',
                'category' => 'E-Learning',
                'short_description' => 'Platform pembelajaran dan aktivitas peserta program Institut Hijau Indonesia.',
                'functions' => 'Mengakses kelas daring, modul pembelajaran, pengumpulan tugas, ujian, dan sertifikat kelulusan.',
                'target_users' => 'Peserta program, mentor, dan civitas IHI.',
                'access_requirements' => 'Akun terdaftar di Portal Program (program.instituthijauindonesia.or.id) atau Google SSO.',
                'app_url' => 'https://e-learning.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Portal Program IHI',
                'slug' => 'program',
                'category' => 'Program',
                'short_description' => 'Informasi, pendaftaran, dan sistem pengelolaan program Institut Hijau Indonesia.',
                'functions' => 'Pendaftaran program baru, pengisian biodata, verifikasi berkas, dan akses SSO peserta.',
                'target_users' => 'Calon peserta, peserta aktif, dan admin program.',
                'access_requirements' => 'Registrasi akun menggunakan email aktif atau Google Sign-In.',
                'app_url' => 'https://program.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'IN — Internal Portal',
                'slug' => 'in-portal',
                'category' => 'Internal Portal',
                'short_description' => 'Gerbang digital terpadu dan akses berbagai sistem internal institusi.',
                'functions' => 'Smart Digital Access Portal dengan Google Workspace SSO ke KMO, IHI Meet, Shortlink, dan Learning System.',
                'target_users' => 'Civitas dan tim internal @instituthijauindonesia.or.id.',
                'access_requirements' => 'Wajib menggunakan akun Google Workspace resmi @instituthijauindonesia.or.id.',
                'app_url' => 'https://in.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Green Forum IHI',
                'slug' => 'green-forum',
                'category' => 'Layanan Lainnya',
                'short_description' => 'Ruang diskusi, komunitas hijau, dan kolaborasi peserta maupun alumni IHI.',
                'functions' => 'Forum diskusi tematik, berbagi gagasan lingkungan, dan jejaring komunitas.',
                'target_users' => 'Peserta program, alumni, fasilitator, dan masyarakat umum.',
                'access_requirements' => 'Login menggunakan akun Portal Program atau Google SSO.',
                'app_url' => 'https://forum.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Portal Alumni IHI',
                'slug' => 'alumni',
                'category' => 'Layanan Lainnya',
                'short_description' => 'Jejaring alumni dan pelaporan dampak program Institut Hijau Indonesia.',
                'functions' => 'Direktori alumni, pelacakan kontribusi dampak, dan informasi peluang kolaborasi.',
                'target_users' => 'Alumni program Institut Hijau Indonesia.',
                'access_requirements' => 'Login menggunakan akun terdaftar di ekosistem IHI.',
                'app_url' => 'https://alumni.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'CARE Institute',
                'slug' => 'care',
                'category' => 'Layanan Lainnya',
                'short_description' => 'Pusat layanan bantuan, pengaduan, dan tiket dukungan peserta & mitra.',
                'functions' => 'Pengajuan tiket layanan, pelacakan status bantuan, dan konsultasi program.',
                'target_users' => 'Peserta, alumni, mitra, dan masyarakat umum.',
                'access_requirements' => 'Login menggunakan akun Portal Program atau IN Portal.',
                'app_url' => 'https://care.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'KMO — Content Management System',
                'slug' => 'kmo',
                'category' => 'Internal Portal',
                'short_description' => 'Content Management System: pengajuan konten, approval terpusat, dan manajemen produksi media IHI.',
                'functions' => 'Pengajuan request konten, distribusi tugas tim media, QC, dan bukti publikasi.',
                'target_users' => 'Tim internal, pengurus program, dan Tim Media IHI.',
                'access_requirements' => 'Login via IN Portal SSO atau undangan workspace resmi.',
                'app_url' => 'https://kmo.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'IHI Meet — Virtual Meet Management',
                'slug' => 'meet',
                'category' => 'Internal Portal',
                'short_description' => 'Virtual Meet Management System: penjadwalan & booking Zoom otomatis terintegrasi untuk kegiatan IHI.',
                'functions' => 'Cek jadwal bentrok real-time, pembuatan link Zoom otomatis, dan undangan email.',
                'target_users' => 'Staf dan tim internal @instituthijauindonesia.or.id.',
                'access_requirements' => 'Wajib login menggunakan akun Google Workspace @instituthijauindonesia.or.id.',
                'app_url' => 'https://meet.instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'Shortlink IHI (ihi.my.id)',
                'slug' => 'shortlink',
                'category' => 'Internal Portal',
                'short_description' => 'Shortlink & Link Management System: pemendek tautan resmi dan analitik klik Institut Hijau Indonesia.',
                'functions' => 'Membuat tautan pendek ihi.my.id, statistik klik per akun, dan QR Code.',
                'target_users' => 'Civitas dan tim internal @instituthijauindonesia.or.id.',
                'access_requirements' => 'Login otomatis melalui IN Portal SSO.',
                'app_url' => 'https://ihi.my.id',
                'is_featured' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'Website Resmi IHI',
                'slug' => 'website-ihi',
                'category' => 'Layanan Lainnya',
                'short_description' => 'Portal informasi resmi, profil lembaga, dan publikasi Institut Hijau Indonesia.',
                'functions' => 'Informasi profil lembaga, berita kegiatan, program unggulan, dan kemitraan.',
                'target_users' => 'Masyarakat umum, mitra, media, dan peserta.',
                'access_requirements' => 'Akses terbuka untuk publik tanpa perlu login.',
                'app_url' => 'https://instituthijauindonesia.or.id',
                'is_featured' => true,
                'sort_order' => 10,
            ],
        ];

        DigitalService::where('slug', 'layanan-lainnya')->delete();

        $serviceMap = [];
        foreach ($services as $s) {
            $rec = DigitalService::updateOrCreate(['slug' => $s['slug']], $s);
            $serviceMap[$s['slug']] = $rec->id;
        }

        $guides = [
            [
                'digital_service_id' => $serviceMap['program'],
                'category' => 'Panduan Pendaftaran',
                'title' => 'Cara Mendaftar Program & Melengkapi Biodata',
                'slug' => 'cara-mendaftar-program',
                'format' => 'web',
                'summary' => 'Langkah registrasi akun, memilih program aktif, dan melengkapi profil peserta.',
                'content' => "1. Buka https://program.instituthijauindonesia.or.id\n2. Klik Daftar atau Masuk dengan Google.\n3. Lengkapi data profil dan alamat.\n4. Pilih program yang tersedia dan kirim formulir pendaftaran.",
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['in-portal'],
                'category' => 'Panduan Akun',
                'title' => 'Panduan Login SSO & Pengaturan Akun',
                'slug' => 'panduan-login-sso',
                'format' => 'web',
                'summary' => 'Cara masuk menggunakan Google Sign-In dan mengatasi kendala lupa password.',
                'content' => "1. Untuk peserta umum, login melalui program.instituthijauindonesia.or.id.\n2. Untuk civitas internal (@instituthijauindonesia.or.id), login melalui in.instituthijauindonesia.or.id.\n3. Jika lupa password, gunakan fitur Lupa Password atau masuk via Google.",
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['e-learning'],
                'category' => 'Panduan E-Learning',
                'title' => 'Buku Panduan Peserta E-Learning IHI (PDF)',
                'slug' => 'buku-panduan-elearning-pdf',
                'format' => 'pdf',
                'summary' => 'Dokumen PDF lengkap cara mengakses kelas, materi, tugas, ujian, dan sertifikat.',
                'pdf_url' => 'https://e-learning.instituthijauindonesia.or.id',
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['e-learning'],
                'category' => 'Panduan Program',
                'title' => 'Video Tutorial: Mengakses Kelas & Mengumpulkan Tugas',
                'slug' => 'video-tutorial-elearning',
                'format' => 'video',
                'summary' => 'Panduan visual langkah demi langkah menggunakan LMS Institut Hijau Indonesia.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['care'],
                'category' => 'Panduan Teknis',
                'title' => 'Solusi Kendala Login & Cache Browser',
                'slug' => 'solusi-kendala-login',
                'format' => 'web',
                'summary' => 'Langkah cepat mengatasi sesi kedaluwarsa, error SSO, atau tampilan tidak termuat.',
                'content' => "1. Pastikan browser tidak memblokir cookie pihak pertama.\n2. Hapus cache/cookies untuk domain instituthijauindonesia.or.id atau coba mode Incognito.\n3. Jika kendala berlanjut, hubungi itsupport@instituthijauindonesia.or.id.",
                'is_popular' => false,
            ],
        ];

        foreach ($guides as $g) {
            Guide::updateOrCreate(['slug' => $g['slug']], $g);
        }

        $faqs = [
            ['category' => 'Akun & Login', 'question' => 'Bagaimana jika lupa password?', 'answer' => 'Anda dapat menggunakan tombol Lupa Password pada halaman login Portal Program, atau masuk langsung menggunakan tombol Login dengan Google.', 'sort_order' => 1],
            ['category' => 'Pendaftaran Program', 'question' => 'Bagaimana cara mendaftar program?', 'answer' => 'Kunjungi program.instituthijauindonesia.or.id, buat akun atau masuk dengan Google, lengkapi biodata wajib, lalu pilih program yang sedang dibuka.', 'sort_order' => 2],
            ['category' => 'Akun & Login', 'question' => 'Mengapa tidak bisa login?', 'answer' => 'Pastikan email sudah terverifikasi dan tidak salah memasukkan kata sandi. Untuk akun @instituthijauindonesia.or.id, gunakan login melalui in.instituthijauindonesia.or.id. Jika masih gagal, hubungi itsupport@instituthijauindonesia.or.id.', 'sort_order' => 3],
            ['category' => 'E-Learning', 'question' => 'Bagaimana cara mengakses kelas E-Learning?', 'answer' => 'Setelah terdaftar dan diterima di program, masuk ke e-learning.instituthijauindonesia.or.id atau klik E-Learning dari dashboard Portal Program / IN Portal.', 'sort_order' => 4],
            ['category' => 'Sertifikat', 'question' => 'Bagaimana jika sertifikat belum muncul?', 'answer' => 'Pastikan seluruh modul, tugas, dan evaluasi program telah diselesaikan. Jika status sudah lulus namun sertifikat belum terbit, laporkan melalui CARE Institute atau itsupport@instituthijauindonesia.or.id.', 'sort_order' => 5],
            ['category' => 'Akun & Login', 'question' => 'Bagaimana mengubah data akun?', 'answer' => 'Masuk ke Portal Program (program.instituthijauindonesia.or.id), buka menu Profil Saya untuk memperbarui nama, nomor WhatsApp, atau foto profil.', 'sort_order' => 6],
        ];

        foreach ($faqs as $f) {
            Faq::updateOrCreate(['question' => $f['question']], $f);
        }

        SystemAnnouncement::updateOrCreate(
            ['title' => 'Sistem Layanan Digital & SSO Terpadu Aktif'],
            [
                'message' => 'Seluruh ekosistem aplikasi Institut Hijau Indonesia kini terhubung melalui portal layanan terpadu. Gunakan Pusat Panduan atau hubungi IT Support bila membutuhkan bantuan.',
                'type' => 'new_service',
                'is_active' => true,
            ]
        );

        $contacts = [
            ['name' => 'Innovation & Development', 'email' => 'innovation@instituthijauindonesia.or.id', 'description' => 'Komunikasi mengenai inovasi, pengembangan teknologi, ide, dan kolaborasi inovatif.', 'sort_order' => 1],
            ['name' => 'Research & Development', 'email' => 'rnd@instituthijauindonesia.or.id', 'description' => 'Komunikasi mengenai riset, penelitian, eksperimen, dan pengembangan teknologi.', 'sort_order' => 2],
            ['name' => 'IT Support & Customer Service', 'email' => 'itsupport@instituthijauindonesia.or.id', 'description' => 'Bantuan penggunaan aplikasi, kendala teknis, akses akun, dan layanan pengguna.', 'sort_order' => 3],
            ['name' => 'DTI Official', 'email' => 'dti@instituthijauindonesia.or.id', 'description' => 'Informasi resmi, komunikasi umum, dan korespondensi dengan tim DTI.', 'sort_order' => 4],
        ];

        foreach ($contacts as $c) {
            ContactChannel::updateOrCreate(['email' => $c['email']], $c);
        }
    }
}

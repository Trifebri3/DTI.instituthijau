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

        Guide::whereIn('slug', [
            'cara-mendaftar-program',
            'panduan-login-sso',
            'buku-panduan-elearning-pdf',
            'video-tutorial-elearning',
            'solusi-kendala-login',
        ])->delete();

        $guides = [
            [
                'digital_service_id' => $serviceMap['program'],
                'category' => 'Panduan Akun',
                'title' => 'Panduan Pembuatan Akun di Portal Program IHI',
                'slug' => 'panduan-pembuatan-akun-program-ihi',
                'format' => 'pdf',
                'summary' => 'Langkah registrasi akun baru (Google atau formulir email), verifikasi alamat email, login, dan pengisian biodata awal peserta.',
                'pdf_path' => 'dti/guides/Panduan_Pembuatan_Akun_Program_IHI.pdf',
                'content' => <<<'HTML'
<h2>Ringkasan Panduan</h2>
<p>Setiap calon peserta program, seminar, maupun pengguna layanan ekosistem pembelajaran Institut Hijau Indonesia wajib memiliki akun resmi melalui <strong>Portal Program IHI</strong> (<code>https://program.instituthijauindonesia.or.id/register</code>).</p>
<h3>Materi yang Dibahas di Dalam Buku Panduan</h3>
<ol>
  <li><strong>Registrasi Akun Baru:</strong> Pilihan <em>Daftar Cepat dengan Google</em> atau pengisian formulir email (Nama Lengkap, Username, Email Aktif, Nomor WhatsApp +62, Kata Sandi, serta persetujuan Syarat &amp; Ketentuan).</li>
  <li><strong>Verifikasi Email:</strong> Cara mengecek tautan verifikasi di kotak masuk/spam dan mengirim ulang email verifikasi.</li>
  <li><strong>Login &amp; Lengkapi Biodata Awal:</strong> Masuk ke akun, melengkapi profil domisili pada <em>Identity Gate</em>, dan memperbarui data melalui menu <em>Identitas Lengkap</em>.</li>
</ol>
<blockquote><strong>Tips:</strong> Gunakan nama lengkap sesuai identitas resmi karena nama tersebut otomatis digunakan pada piagam dan sertifikat program.</blockquote>
HTML,
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['program'],
                'category' => 'Panduan Akun',
                'title' => 'Panduan Akses SSO untuk Layanan Ekosistem IHI',
                'slug' => 'panduan-akses-sso-layanan-ihi',
                'format' => 'pdf',
                'summary' => 'Cara menggunakan satu akun Portal Program untuk masuk otomatis (Single Sign-On) ke E-Learning, Portal Alumni, Green Forum, dan CARE Melayani.',
                'pdf_path' => 'dti/guides/Panduan_Akses_SSO_Layanan_IHI.pdf',
                'content' => <<<'HTML'
<h2>Satu Akun untuk Semua Layanan Pembelajaran IHI</h2>
<p>Melalui fitur <strong>Integrasi Sistem (SSO)</strong> di sidebar kiri Dashboard Portal Program, Anda dapat berpindah aplikasi tanpa perlu login ulang.</p>
<ul>
  <li><strong>E-Learning [SSO]:</strong> Akses kelas daring, materi, presensi, tugas, kuis, dan E-Raport.</li>
  <li><strong>Portal Alumni [SSO]:</strong> Akses Alumni Digital ID, jejaring lulusan, dan peta dampak nasional.</li>
  <li><strong>Green Forum [SSO]:</strong> Ruang diskusi komunitas, polling, dan Pindai Rekan Terdekat.</li>
  <li><strong>CARE Melayani [SSO]:</strong> Pengajuan tiket bantuan, konsultasi, dan pelacakan pengaduan.</li>
</ul>
<blockquote><strong>Catatan:</strong> Apabila terjadi sesi habis saat redirect SSO, silakan keluar terlebih dahulu lalu login ulang melalui Portal Program atau IN Portal.</blockquote>
HTML,
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['program'],
                'category' => 'Panduan Program',
                'title' => 'Manual Book Lengkap Portal Program IHI (Semua Fitur)',
                'slug' => 'manual-book-lengkap-portal-program-ihi',
                'format' => 'pdf',
                'summary' => 'Dokumentasi menyeluruh seluruh fitur publik & peserta pada program.instituthijauindonesia.or.id.',
                'pdf_path' => 'dti/guides/Manual_Book_Lengkap_Portal_Program_IHI.pdf',
                'content' => <<<'HTML'
<h2>Cakupan Manual Book Lengkap</h2>
<ul>
  <li><strong>Bab 1 — Beranda Publik &amp; Statistik:</strong> Program terbuka, agenda seminar, peta sebaran peserta, dan FAQ.</li>
  <li><strong>Bab 2 — Akun, Identitas &amp; Overview Dashboard:</strong> Navigasi peserta, verifikasi akun, dan tombol integrasi SSO.</li>
  <li><strong>Bab 3 — Katalog Program &amp; Dashboard Internal:</strong> Formulir seleksi bertahap, Announcement Gate, Biodata Program, dan Pos Pelayanan GTU.</li>
  <li><strong>Bab 4 — Seminar, Alumni, Piagam &amp; CARE:</strong> Tiket event, verifikasi alumni, unduh piagam QR Code, dan bantuan CARE.</li>
</ul>
HTML,
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['program'],
                'category' => 'Panduan Pendaftaran',
                'title' => 'Manual Book Pendaftaran Program IHI',
                'slug' => 'manual-book-pendaftaran-program-ihi',
                'format' => 'pdf',
                'summary' => 'Panduan memilih program di katalog, mengisi formulir seleksi bertahap, menyimpan draf, dan mengirim salinan jawaban ke email.',
                'pdf_path' => 'dti/guides/Manual_Book_Pendaftaran_Program_IHI.pdf',
                'content' => <<<'HTML'
<h2>Alur Pendaftaran Program Langkah demi Langkah</h2>
<ol>
  <li>Pastikan akun sudah terverifikasi email dan biodata dasar sudah lengkap.</li>
  <li>Buka menu <strong>Katalog Program</strong> dan pilih program yang berstatus dibuka.</li>
  <li>Isi formulir seleksi bertahap (<em>Google Form Style</em>). Gunakan tombol <strong>Simpan Draf</strong> jika ingin melanjutkan nanti.</li>
  <li>Centang <strong>Kirimkan salinan jawaban ke email saya</strong> sebelum menekan tombol kirim.</li>
  <li>Pantau status seleksi dan pengumuman tahap berikutnya pada <strong>Overview Dashboard</strong>.</li>
</ol>
HTML,
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['program'],
                'category' => 'Panduan Program',
                'title' => 'Manual Book Verifikasi Alumni IHI',
                'slug' => 'manual-book-verifikasi-alumni-ihi',
                'format' => 'pdf',
                'summary' => 'Cara memeriksa status kealumnian, mengajukan verifikasi berkas kelulusan secara manual bagi angkatan terdahulu, dan cek keaslian QR publik.',
                'pdf_path' => 'dti/guides/Manual_Book_Verifikasi_Alumni_IHI.pdf',
                'content' => <<<'HTML'
<h2>Verifikasi Otomatis vs Verifikasi Manual</h2>
<ul>
  <li><strong>Otomatis:</strong> Peserta yang lulus program melalui sistem terbaru otomatis tercatat di menu <strong>Portal Alumni</strong>.</li>
  <li><strong>Verifikasi Manual:</strong> Lulusan angkatan terdahulu dapat membuka menu <em>Verifikasi Manual Alumni</em>, memilih program (atau <em>Program Lama / Angkatan Terdahulu</em>), dan mengunggah scan piagam/bukti kelulusan (JPG, PNG, atau PDF maks. 5MB).</li>
  <li><strong>Verifikasi Publik:</strong> Setiap alumni terverifikasi memperoleh tautan dan QR Code resmi untuk validasi keabsahan oleh instansi/mitra.</li>
</ul>
HTML,
                'is_popular' => false,
            ],
            [
                'digital_service_id' => $serviceMap['program'],
                'category' => 'Panduan Program',
                'title' => 'Manual Book Lihat Piagam, Sertifikat & Seminar IHI',
                'slug' => 'manual-book-piagam-sertifikat-seminar-ihi',
                'format' => 'pdf',
                'summary' => 'Panduan mengakses, mengunduh PDF, dan memverifikasi keaslian piagam program maupun sertifikat seminar/webinar IHI.',
                'pdf_path' => 'dti/guides/Manual_Book_Piagam_Sertifikat_Seminar_IHI.pdf',
                'content' => <<<'HTML'
<h2>Jalur Mengakses Piagam &amp; Sertifikat</h2>
<ol>
  <li><strong>Piagam Program:</strong> Buka menu <strong>Sertifikat &amp; Piagam</strong> di Dashboard Portal Program untuk mengunduh PDF piagam kelulusan (lengkapi survei evaluasi jika diminta).</li>
  <li><strong>Sertifikat Seminar / Event:</strong> Daftar seminar di menu <strong>Seminar &amp; Event</strong>, isi presensi menggunakan nomor tiket saat acara berlangsung, lalu cetak sertifikat pada dashboard event.</li>
  <li><strong>Verifikasi QR Code:</strong> Pindai QR Code pada dokumen untuk memverifikasi keaslian sertifikat secara online.</li>
</ol>
HTML,
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['e-learning'],
                'category' => 'Panduan E-Learning',
                'title' => 'Panduan Lengkap Peserta E-Learning IHI (LMS)',
                'slug' => 'panduan-lengkap-peserta-elearning-ihi',
                'format' => 'pdf',
                'summary' => 'Panduan khusus peserta dalam mengakses ruang kelas, materi, presensi, tugas, kuis online, AI Learning Buddy, dan E-Raport PDF.',
                'pdf_path' => 'dti/guides/Panduan_Lengkap_Peserta_E_Learning_IHI.pdf',
                'content' => <<<'HTML'
<h2>Fitur Utama Peserta di E-Learning IHI</h2>
<ul>
  <li><strong>Kelasku &amp; Jadwal Kalender:</strong> Pantau daftar kelas aktif, status kelas, dan agenda mendatang.</li>
  <li><strong>Ruang Kelas &amp; Progress Kelulusan:</strong> Pantau 4 indikator kelulusan (Bahan Bacaan, Tugas, Kuis, Kehadiran Presensi) secara real-time.</li>
  <li><strong>Materi &amp; Presensi:</strong> Baca modul/tonton video lalu klik <strong>Tandai Selesai</strong>; isi presensi sesuai jam buka sesi.</li>
  <li><strong>Tugas &amp; Kuis Online:</strong> Unggah tugas sebelum tenggat dan kerjakan kuis sesuai durasi &amp; batas percobaan.</li>
  <li><strong>AI Learning Buddy &amp; E-Raport PDF:</strong> Gunakan tombol <em>AI Buddy</em> untuk bantuan belajar dan unduh E-Raport program dalam format PDF.</li>
</ul>
HTML,
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['care'],
                'category' => 'Panduan Teknis',
                'title' => 'Panduan Lengkap CARE Melayani (Helpdesk Terpadu)',
                'slug' => 'panduan-lengkap-care-melayani-ihi',
                'format' => 'pdf',
                'summary' => 'Cara mengajukan tiket bantuan/konsultasi, melacak nomor tiket CARE-YYYY-XXXX, membalas petugas, dan memberi feedback kepuasan.',
                'pdf_path' => 'dti/guides/Panduan_Lengkap_CARE_Melayani_IHI.pdf',
                'content' => <<<'HTML'
<h2>Alur Layanan CARE Melayani</h2>
<ol>
  <li>Login via SSO Portal Program / IN Portal pada <code>https://care.instituthijauindonesia.or.id</code>.</li>
  <li>Pilih kategori layanan yang dibutuhkan, isi subjek &amp; kronologi, lalu kirim untuk memperoleh nomor tiket <code>CARE-YYYY-XXXX</code>.</li>
  <li>Pantau progres penanganan melalui menu <strong>Tiket Saya</strong> atau halaman <strong>Lacak Tiket</strong>, balas pesan petugas, dan berikan rating setelah selesai.</li>
</ol>
HTML,
                'is_popular' => false,
            ],
            [
                'digital_service_id' => $serviceMap['alumni'],
                'category' => 'Panduan Program',
                'title' => 'Panduan Lengkap Alumni Impact Network IHI',
                'slug' => 'panduan-lengkap-alumni-impact-network-ihi',
                'format' => 'pdf',
                'summary' => 'Panduan Galeri Dampak Publik, Alumni Digital ID, Home Feed, National Impact Map, Alumni Directory, Opportunity Center, dan Chapters.',
                'pdf_path' => 'dti/guides/Panduan_Lengkap_Alumni_Impact_Network_IHI.pdf',
                'content' => <<<'HTML'
<h2>Ekosistem Jejaring Alumni IHI</h2>
<ul>
  <li><strong>Public Impact Gallery:</strong> Jelajahi cerita, prestasi, proyek, peta dampak nasional, dan portofolio publik alumni.</li>
  <li><strong>Dashboard &amp; Alumni Digital ID:</strong> Kelola portofolio publik, emblem program, dan <em>Digital Certificate Vault</em> (gunakan tombol <strong>Sync Portal</strong> untuk sinkronisasi).</li>
  <li><strong>National Impact Map &amp; Opportunity Center:</strong> Laporkan aksi dampak lokal (<em>+ Lapor Dampak</em>), bagikan peluang kolaborasi, dan bergabung ke Regional Chapters.</li>
</ul>
HTML,
                'is_popular' => false,
            ],
            [
                'digital_service_id' => $serviceMap['green-forum'],
                'category' => 'Panduan Program',
                'title' => 'Panduan Lengkap Green Forum IHI',
                'slug' => 'panduan-lengkap-green-forum-ihi',
                'format' => 'pdf',
                'summary' => 'Cara berdiskusi, membuat polling, bergabung dengan komunitas, mengirim pesan langsung (DM), dan menggunakan Pindai Rekan Terdekat.',
                'pdf_path' => 'dti/guides/Panduan_Lengkap_Green_Forum_IHI.pdf',
                'content' => <<<'HTML'
<h2>Berjejaring &amp; Berdiskusi di Green Forum</h2>
<ul>
  <li><strong>Home / Feed:</strong> Buat topik diskusi, polling, beri reaksi, komentar, repost, dan simpan topik favorit.</li>
  <li><strong>Explore &amp; Komunitas:</strong> Cari diskusi berdasarkan <code>#hashtag</code> atau filter program, serta bergabung ke komunitas tematik.</li>
  <li><strong>Pindai Rekan (Nearby Peers Radar):</strong> Temukan rekan gerakan hijau di sekitar kota/radius Anda dengan enkripsi lokasi AES-256 dan kontrol privasi penuh.</li>
  <li><strong>Pesan Langsung (DM):</strong> Kirim pesan pribadi antaranggota forum dan aktifkan notifikasi real-time.</li>
</ul>
HTML,
                'is_popular' => false,
            ],
            [
                'digital_service_id' => $serviceMap['in-portal'],
                'category' => 'Panduan Akun',
                'title' => 'Panduan Pengguna IN Portal (Gerbang SSO Internal IHI)',
                'slug' => 'panduan-pengguna-in-portal-ihi',
                'format' => 'pdf',
                'summary' => 'Panduan portal satu pintu internal untuk civitas @instituthijauindonesia.or.id dalam mengakses seluruh aplikasi IHI via Google Workspace SSO.',
                'pdf_path' => 'dti/guides/Panduan_Pengguna_IN_Portal_IHI.pdf',
                'content' => <<<'HTML'
<h2>Gerbang Satu Pintu Civitas Internal IHI</h2>
<p><strong>IN Portal</strong> (<code>https://in.instituthijauindonesia.or.id</code>) adalah hub autentikasi Google Workspace resmi bagi tim internal IHI untuk masuk sekali klik ke Shortlink, IHI Meet, KMO, Portal Program, E-Learning, hingga panel Admin DTI.</p>
HTML,
                'is_popular' => true,
            ],
            [
                'digital_service_id' => $serviceMap['shortlink'],
                'category' => 'Panduan Teknis',
                'title' => 'Panduan Lengkap Shortlink IHI (ihi.my.id)',
                'slug' => 'panduan-lengkap-shortlink-ihi',
                'format' => 'pdf',
                'summary' => 'Cara membuat tautan pendek resmi ihi.my.id, kustomisasi slug, mengunduh QR Code, dan memantau statistik klik pribadi.',
                'pdf_path' => 'dti/guides/Panduan_Lengkap_Shortlink_IHI.pdf',
                'content' => <<<'HTML'
<h2>Pemendek Tautan Resmi ihi.my.id</h2>
<p>Digunakan oleh tim internal IHI melalui IN Portal SSO untuk membuat tautan pendek <code>https://ihi.my.id/...</code> lengkap dengan QR Code dan statistik klik pribadi per akun.</p>
HTML,
                'is_popular' => false,
            ],
            [
                'digital_service_id' => $serviceMap['meet'],
                'category' => 'Panduan Teknis',
                'title' => 'Panduan Lengkap IHI Meet (Zoom Booking System)',
                'slug' => 'panduan-lengkap-ihi-meet-booking-zoom',
                'format' => 'pdf',
                'summary' => 'Panduan pemesanan jadwal Zoom otomatis, deteksi bentrok & koordinasi Breakout Room, pembuatan link meeting, dan undangan email peserta.',
                'pdf_path' => 'dti/guides/Panduan_Lengkap_IHI_Meet_Booking_Zoom.pdf',
                'content' => <<<'HTML'
<h2>Booking Zoom Otomatis Tanpa Pencatatan Manual</h2>
<p>Melalui <code>https://meet.instituthijauindonesia.or.id</code>, staf internal dapat memesan jadwal Zoom dalam hitungan detik, mengecek bentrok real-time, mengirim notifikasi Breakout Room otomatis bila jadwal bersamaan, dan mengirim undangan email ke peserta rapat.</p>
HTML,
                'is_popular' => false,
            ],
            [
                'digital_service_id' => $serviceMap['kmo'],
                'category' => 'Panduan Teknis',
                'title' => 'Panduan Lengkap KMO (Content Management System IHI)',
                'slug' => 'panduan-lengkap-kmo-content-management-ihi',
                'format' => 'pdf',
                'summary' => 'Panduan pengajuan request konten terpusat, review & approval, delegasi tugas tim media/program, QC, dan unggah bukti publikasi.',
                'pdf_path' => 'dti/guides/Panduan_Lengkap_KMO_Content_Management_IHI.pdf',
                'content' => <<<'HTML'
<h2>One Gate. Multiple Teams. One Integrated Workflow.</h2>
<p><strong>KMO</strong> (<code>https://kmo.instituthijauindonesia.or.id</code>) mengelola seluruh kebutuhan konten dan publikasi IHI dari pengajuan request, persetujuan pusat, distribusi ke tim pelaksana, QC, hingga verifikasi bukti tayang.</p>
HTML,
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

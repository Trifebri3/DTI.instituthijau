<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DtiServiceCenterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_without_login_button(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Ada yang bisa kami bantu?')->assertDontSee('Masuk dengan Google');
        $this->get('/layanan')->assertStatus(200)->assertSee('E-Learning IHI (LMS)');
        $this->get('/layanan/e-learning')->assertStatus(200)->assertSee('Fungsi');
        $this->get('/panduan')->assertStatus(200)->assertSee('Buku Panduan Peserta E-Learning IHI (PDF)');
        $this->get('/faq')->assertStatus(200)->assertSee('Bagaimana jika lupa password?');
        $this->get('/kontak')->assertStatus(200)->assertSee('itsupport@instituthijauindonesia.or.id');
    }

    public function test_only_dti_account_can_access_cms_admin(): void
    {
        $dti = User::where('email', 'dti@instituthijauindonesia.or.id')->firstOrFail();
        $other = User::create([
            'name' => 'Staf Biasa',
            'email' => 'tri@instituthijauindonesia.or.id',
            'password' => bcrypt('secret'),
        ]);

        $this->actingAs($other)->get('/admin')->assertStatus(403);
        $this->actingAs($other)->post('/admin/services', ['name' => 'Test'])->assertStatus(403);

        $this->actingAs($dti)->get('/admin')->assertStatus(200)->assertSee('CMS Admin DTI');
    }

    public function test_dti_account_can_crud_all_content_modules(): void
    {
        $dti = User::where('email', 'dti@instituthijauindonesia.or.id')->firstOrFail();
        $this->actingAs($dti);

        // 1. Service CRUD
        $this->post('/admin/services', [
            'name' => 'IHI Cloud Test',
            'category' => 'Program',
            'short_description' => 'Layanan uji coba.',
            'app_url' => 'https://example.org',
        ])->assertRedirect();
        $service = \App\Models\DigitalService::where('name', 'IHI Cloud Test')->firstOrFail();
        $this->put("/admin/services/{$service->id}", [
            'name' => 'IHI Cloud Updated',
            'category' => 'Program',
            'short_description' => 'Diperbarui.',
            'app_url' => 'https://example.org',
            'is_active' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('digital_services', ['id' => $service->id, 'name' => 'IHI Cloud Updated']);
        $this->delete("/admin/services/{$service->id}")->assertRedirect();
        $this->assertDatabaseMissing('digital_services', ['id' => $service->id]);

        // 2. Guide CRUD + Multi-Image Upload + Rich HTML Render
        \Illuminate\Support\Facades\Storage::fake('public');
        $img = \Illuminate\Http\UploadedFile::fake()->image('step1.png', 400, 300);
        $uploadResp = $this->post('/admin/guides/upload-image', ['image' => $img])->assertStatus(200)->json();
        $this->assertArrayHasKey('url', $uploadResp);

        $this->post('/admin/guides', [
            'category' => 'Panduan Teknis',
            'title' => 'Panduan Uji Coba',
            'format' => 'web',
            'summary' => 'Ringkasan',
            'content' => '<h2>Langkah 1</h2><p>Penjelasan</p><img src="' . $uploadResp['url'] . '">',
        ])->assertRedirect();
        $guide = \App\Models\Guide::where('title', 'Panduan Uji Coba')->firstOrFail();
        $this->get("/panduan/{$guide->slug}")->assertStatus(200)->assertSee('<h2>Langkah 1</h2>', false);
        $this->put("/admin/guides/{$guide->id}", [
            'category' => 'Panduan Teknis',
            'title' => 'Panduan Updated',
            'format' => 'web',
            'is_active' => 1,
        ])->assertRedirect();
        $this->delete("/admin/guides/{$guide->id}")->assertRedirect();
        $this->assertDatabaseMissing('guides', ['id' => $guide->id]);

        // 3. FAQ CRUD
        $this->post('/admin/faqs', [
            'category' => 'Umum',
            'question' => 'Pertanyaan uji?',
            'answer' => 'Jawaban uji.',
        ])->assertRedirect();
        $faq = \App\Models\Faq::where('question', 'Pertanyaan uji?')->firstOrFail();
        $this->put("/admin/faqs/{$faq->id}", [
            'category' => 'Umum',
            'question' => 'Pertanyaan updated?',
            'answer' => 'Jawaban updated.',
            'is_active' => 1,
        ])->assertRedirect();
        $this->delete("/admin/faqs/{$faq->id}")->assertRedirect();
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);

        // 4. Announcement CRUD
        $this->post('/admin/announcements', [
            'title' => 'Info Uji',
            'message' => 'Pesan uji.',
            'type' => 'maintenance',
        ])->assertRedirect();
        $ann = \App\Models\SystemAnnouncement::where('title', 'Info Uji')->firstOrFail();
        $this->put("/admin/announcements/{$ann->id}", [
            'title' => 'Info Updated',
            'message' => 'Pesan updated.',
            'type' => 'update',
            'is_active' => 1,
        ])->assertRedirect();
        $this->delete("/admin/announcements/{$ann->id}")->assertRedirect();
        $this->assertDatabaseMissing('system_announcements', ['id' => $ann->id]);

        // 5. Contact CRUD
        $this->post('/admin/contacts', [
            'name' => 'Kanal Uji',
            'email' => 'uji@instituthijauindonesia.or.id',
            'description' => 'Deskripsi uji',
        ])->assertRedirect();
        $contact = \App\Models\ContactChannel::where('email', 'uji@instituthijauindonesia.or.id')->firstOrFail();
        $this->put("/admin/contacts/{$contact->id}", [
            'name' => 'Kanal Updated',
            'email' => 'uji@instituthijauindonesia.or.id',
            'description' => 'Deskripsi updated',
            'is_active' => 1,
        ])->assertRedirect();
        $this->delete("/admin/contacts/{$contact->id}")->assertRedirect();
        $this->assertDatabaseMissing('contact_channels', ['id' => $contact->id]);
    }
}

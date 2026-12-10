<?php

namespace App\Http\Controllers;

use App\Models\ContactChannel;
use App\Models\DigitalService;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\SystemAnnouncement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DtiAdminController extends Controller
{
    public function index()
    {
        return view('dti.admin', [
            'services' => DigitalService::orderBy('sort_order')->get(),
            'guides' => Guide::with('service')->latest()->get(),
            'faqs' => Faq::orderBy('sort_order')->get(),
            'announcements' => SystemAnnouncement::latest()->get(),
            'contacts' => ContactChannel::orderBy('sort_order')->get(),
        ]);
    }

    // --- DIGITAL SERVICES CRUD ---
    public function storeService(Request $request)
    {
        $data = $this->validateService($request);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(3);
        $data['is_featured'] = $request->boolean('is_featured', true);
        $data['is_active'] = $request->boolean('is_active', true);

        DigitalService::create($data);

        return back()->with('success', 'Layanan digital berhasil ditambahkan.');
    }

    public function updateService(Request $request, DigitalService $service)
    {
        $data = $this->validateService($request);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        $service->update($data);

        return back()->with('success', 'Layanan digital berhasil diperbarui.');
    }

    public function destroyService(DigitalService $service)
    {
        $service->delete();

        return back()->with('success', 'Layanan digital berhasil dihapus.');
    }

    private function validateService(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'short_description' => ['required', 'string'],
            'functions' => ['nullable', 'string'],
            'target_users' => ['nullable', 'string', 'max:255'],
            'access_requirements' => ['nullable', 'string'],
            'app_url' => ['required', 'url'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    // --- GUIDES CRUD ---
    public function storeGuide(Request $request)
    {
        $data = $this->validateGuide($request);

        if ($request->hasFile('pdf_file')) {
            $data['pdf_path'] = $request->file('pdf_file')->store('dti/guides', 'public');
        }

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(4);
        $data['is_popular'] = $request->boolean('is_popular');
        $data['is_active'] = $request->boolean('is_active', true);

        Guide::create($data);

        return back()->with('success', 'Panduan berhasil dipublikasikan.');
    }

    public function updateGuide(Request $request, Guide $guide)
    {
        $data = $this->validateGuide($request);

        if ($request->hasFile('pdf_file')) {
            if ($guide->pdf_path) {
                Storage::disk('public')->delete($guide->pdf_path);
            }
            $data['pdf_path'] = $request->file('pdf_file')->store('dti/guides', 'public');
        }

        $data['is_popular'] = $request->boolean('is_popular');
        $data['is_active'] = $request->boolean('is_active', true);

        $guide->update($data);

        return back()->with('success', 'Panduan berhasil diperbarui.');
    }

    public function destroyGuide(Guide $guide)
    {
        if ($guide->pdf_path) {
            Storage::disk('public')->delete($guide->pdf_path);
        }
        $guide->delete();

        return back()->with('success', 'Panduan berhasil dihapus.');
    }

    public function uploadGuideImage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('image')->store('dti/guide-images', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }

    private function validateGuide(Request $request): array
    {
        return $request->validate([
            'digital_service_id' => ['nullable', 'exists:digital_services,id'],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:180'],
            'format' => ['required', 'in:web,pdf,video'],
            'summary' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'pdf_url' => ['nullable', 'url'],
            'video_url' => ['nullable', 'url'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);
    }

    // --- FAQS CRUD ---
    public function storeFaq(Request $request)
    {
        $data = $this->validateFaq($request);
        $data['is_active'] = $request->boolean('is_active', true);

        Faq::create($data);

        return back()->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $data = $this->validateFaq($request);
        $data['is_active'] = $request->boolean('is_active', true);

        $faq->update($data);

        return back()->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroyFaq(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    private function validateFaq(Request $request): array
    {
        return $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    // --- ANNOUNCEMENTS CRUD ---
    public function storeAnnouncement(Request $request)
    {
        $data = $this->validateAnnouncement($request);
        $data['is_active'] = $request->boolean('is_active', true);

        SystemAnnouncement::create($data);

        return back()->with('success', 'Pengumuman sistem dipublikasikan.');
    }

    public function updateAnnouncement(Request $request, SystemAnnouncement $announcement)
    {
        $data = $this->validateAnnouncement($request);
        $data['is_active'] = $request->boolean('is_active', true);

        $announcement->update($data);

        return back()->with('success', 'Pengumuman sistem diperbarui.');
    }

    public function destroyAnnouncement(SystemAnnouncement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman sistem dihapus.');
    }

    private function validateAnnouncement(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string'],
            'type' => ['required', 'in:maintenance,update,outage,access,new_service'],
        ]);
    }

    // --- CONTACT CHANNELS CRUD ---
    public function storeContact(Request $request)
    {
        $data = $this->validateContact($request);
        $data['is_active'] = $request->boolean('is_active', true);

        ContactChannel::create($data);

        return back()->with('success', 'Kanal kontak ditambahkan.');
    }

    public function updateContact(Request $request, ContactChannel $contact)
    {
        $data = $this->validateContact($request);
        $data['is_active'] = $request->boolean('is_active', true);

        $contact->update($data);

        return back()->with('success', 'Kanal kontak diperbarui.');
    }

    public function destroyContact(ContactChannel $contact)
    {
        $contact->delete();

        return back()->with('success', 'Kanal kontak dihapus.');
    }

    private function validateContact(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'description' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
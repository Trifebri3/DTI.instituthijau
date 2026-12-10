<?php

namespace App\Http\Controllers;

use App\Models\ContactChannel;
use App\Models\DigitalService;
use App\Models\Faq;
use App\Models\Guide;
use App\Models\SystemAnnouncement;
use Illuminate\Http\Request;

class DtiPublicController extends Controller
{
    public function home(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $services = DigitalService::where('is_active', true)
            ->when($q !== '', fn ($query) => $query->where(fn ($s) => $s->where('name', 'like', "%{$q}%")->orWhere('short_description', 'like', "%{$q}%")))
            ->orderBy('sort_order')
            ->get();

        $popularGuides = Guide::with('service')
            ->where('is_active', true)
            ->when($q !== '', fn ($query) => $query->where(fn ($g) => $g->where('title', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%")))
            ->orderByDesc('is_popular')
            ->latest()
            ->limit(6)
            ->get();

        $announcements = SystemAnnouncement::where('is_active', true)->latest()->limit(3)->get();
        $contacts = ContactChannel::where('is_active', true)->orderBy('sort_order')->get();

        return view('dti.home', compact('q', 'services', 'popularGuides', 'announcements', 'contacts'));
    }

    public function services(Request $request)
    {
        $category = (string) $request->query('category', '');
        $services = DigitalService::where('is_active', true)
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->get();

        return view('dti.services', compact('services', 'category'));
    }

    public function serviceDetail(DigitalService $service)
    {
        abort_unless($service->is_active, 404);
        $service->load('guides');

        return view('dti.service-detail', compact('service'));
    }

    public function guides(Request $request)
    {
        $category = (string) $request->query('category', '');
        $format = (string) $request->query('format', '');
        $q = trim((string) $request->query('q', ''));

        $guides = Guide::with('service')
            ->where('is_active', true)
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($format !== '', fn ($query) => $query->where('format', $format))
            ->when($q !== '', fn ($query) => $query->where(fn ($sub) => $sub->where('title', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%")))
            ->orderByDesc('is_popular')
            ->latest()
            ->get();

        return view('dti.guides', compact('guides', 'category', 'format', 'q'));
    }

    public function guideDetail(Guide $guide)
    {
        abort_unless($guide->is_active, 404);
        $guide->increment('views_count');
        $guide->load('service');

        return view('dti.guide-detail', compact('guide'));
    }

    public function faq(Request $request)
    {
        $category = (string) $request->query('category', '');
        $q = trim((string) $request->query('q', ''));

        $faqs = Faq::where('is_active', true)
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($q !== '', fn ($query) => $query->where(fn ($sub) => $sub->where('question', 'like', "%{$q}%")->orWhere('answer', 'like', "%{$q}%")))
            ->orderBy('sort_order')
            ->get();

        $categories = Faq::where('is_active', true)->distinct()->pluck('category');

        return view('dti.faq', compact('faqs', 'categories', 'category', 'q'));
    }

    public function contact()
    {
        $channels = ContactChannel::where('is_active', true)->orderBy('sort_order')->get();
        return view('dti.contact', compact('channels'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\WebsiteContact;
use App\Models\WebsiteContent;
use App\Models\WebsiteFaq;
use App\Models\SchoolInformation;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        return view('landing', [
            'websiteContent' => WebsiteContent::current(),
            'school' => SchoolInformation::current(),
            'faqs' => WebsiteFaq::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'contacts' => WebsiteContact::query()->with(['informationItems' => fn ($query) => $query->where('is_active', true)])
                ->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'isWebsitePreview' => $request->routeIs('website.preview'),
        ]);
    }

    public function heroImage()
    {
        $path = WebsiteContent::current()->hero_image_path;
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    public function contactIcon(WebsiteContact $contact)
    {
        abort_unless($contact->icon_path && Storage::disk('public')->exists($contact->icon_path), 404);

        return Storage::disk('public')->response($contact->icon_path);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContact;
use App\Models\WebsiteContent;
use App\Models\WebsiteFaq;
use App\Support\WebsiteRichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WebsiteCmsController extends Controller
{
    public function edit(): View
    {
        return view('users.admin.website-cms', [
            'websiteContent' => WebsiteContent::current(),
            'faqs' => WebsiteFaq::query()->orderBy('sort_order')->orderBy('id')->get(),
            'nextFaqOrder' => (int) WebsiteFaq::query()->max('sort_order') + 1,
            'contacts' => WebsiteContact::query()->with('informationItems')->orderBy('sort_order')->orderBy('id')->get(),
            'icons' => WebsiteContact::ICONS,
        ]);
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mission' => ['nullable', 'string', 'max:5000'],
            'vision' => ['nullable', 'string', 'max:5000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=5000,max_height=5000'],
            'remove_hero_image' => ['nullable', 'boolean'],
        ], [
            'hero_image.image' => 'The hero upload must be an image file.',
            'hero_image.mimes' => 'The hero image must be a JPG, PNG, or WebP file.',
            'hero_image.max' => 'The hero image must not be larger than 5 MB.',
            'hero_image.dimensions' => 'The hero image must be no wider or taller than 5,000 pixels.',
        ]);
        $newPath = $request->hasFile('hero_image') ? $request->file('hero_image')->store('website/hero', 'public') : null;
        $data['mission'] = WebsiteRichText::sanitize($data['mission'] ?? null);
        $data['vision'] = WebsiteRichText::sanitize($data['vision'] ?? null);

        try {
            $oldPath = DB::transaction(function () use ($data, $request, $newPath): ?string {
                $content = WebsiteContent::query()->firstOrCreate(['id' => 1]);
                $content = WebsiteContent::query()->lockForUpdate()->findOrFail($content->id);
                $oldPath = $content->hero_image_path;
                $content->mission = $data['mission'];
                $content->vision = $data['vision'];
                if ($newPath || $request->boolean('remove_hero_image')) {
                    $content->hero_image_path = $newPath;
                }
                $content->save();

                return $oldPath !== $content->hero_image_path ? $oldPath : null;
            });
        } catch (\Throwable $exception) {
            if ($newPath) Storage::disk('public')->delete($newPath);
            report($exception);
            return back()->withInput($request->except('hero_image'))->with('cms_tab', 'content')->with('error', 'Website content could not be saved.');
        }

        if ($oldPath) Storage::disk('public')->delete($oldPath);

        return $this->backToTab($request, 'Website content saved.');
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $data = $this->faqData($request);
        WebsiteFaq::query()->create($data);

        return $this->backToTab($request, 'FAQ added.');
    }

    public function updateFaq(Request $request, WebsiteFaq $faq): RedirectResponse
    {
        $faq->update($this->faqData($request));

        return $this->backToTab($request, 'FAQ updated.');
    }

    public function destroyFaq(Request $request, WebsiteFaq $faq): RedirectResponse
    {
        $faq->delete();

        return $this->backToTab($request, 'FAQ removed.');
    }

    public function reorderFaqs(Request $request)
    {
        $data = $request->validate([
            'faq_ids' => ['required', 'array'],
            'faq_ids.*' => ['required', 'integer', Rule::exists('website_faqs', 'id')],
        ]);
        $ids = array_map('intval', $data['faq_ids']);
        $currentIds = WebsiteFaq::query()->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
        $submittedIds = collect($ids)->unique()->sort()->values()->all();
        abort_unless($currentIds === $submittedIds, 422);

        DB::transaction(function () use ($ids): void {
            foreach ($ids as $index => $id) {
                WebsiteFaq::query()->whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'FAQ order saved.']);
        }

        return $this->backToTab($request, 'FAQ order saved.');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $this->contactData($request);
        $information = $this->contactInformation($request);
        $data['icon_path'] = $request->hasFile('icon_file') ? $request->file('icon_file')->store('website/contact-icons', 'public') : null;
        $data['contact_information'] = $information[0]['information'];
        $contact = WebsiteContact::query()->create($data);
        $this->syncContactInformation($contact, $information);

        return $this->backToTab($request, 'Contact entry added.');
    }

    public function updateContact(Request $request, WebsiteContact $contact): RedirectResponse
    {
        $data = $this->contactData($request);
        $information = $this->contactInformation($request);
        $newPath = $request->hasFile('icon_file') ? $request->file('icon_file')->store('website/contact-icons', 'public') : null;
        $oldPath = null;
        if ($newPath || $request->boolean('remove_icon')) {
            $oldPath = $contact->icon_path;
            $data['icon_path'] = $newPath;
        }
        $data['contact_information'] = $information[0]['information'];
        $contact->update($data);
        $this->syncContactInformation($contact, $information);
        if ($oldPath) Storage::disk('public')->delete($oldPath);

        return $this->backToTab($request, 'Contact entry updated.');
    }

    public function destroyContact(Request $request, WebsiteContact $contact): RedirectResponse
    {
        $path = $contact->icon_path;
        $contact->delete();
        if ($path) Storage::disk('public')->delete($path);

        return $this->backToTab($request, 'Contact entry removed.');
    }

    /** @return array<string, mixed> */
    private function faqData(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    /** @return array<string, mixed> */
    private function contactData(Request $request): array
    {
        $data = $request->validate([
            'contact_label' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', Rule::in(WebsiteContact::ICONS)],
            'icon_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_icon' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'icon_file.image' => 'The contact icon upload must be an image file.',
            'icon_file.mimes' => 'The contact icon must be a JPG, PNG, or WebP file.',
            'icon_file.max' => 'The contact icon must not be larger than 2 MB.',
        ]);
        unset($data['icon_file'], $data['remove_icon']);
        $data['contact_type'] = $data['contact_label'];
        unset($data['contact_label']);
        $data['is_active'] = true;
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    /** @return list<array{information: string, is_active: bool, sort_order: int}> */
    private function contactInformation(Request $request): array
    {
        $data = $request->validate([
            'information' => ['required', 'array', 'min:1'],
            'information.*.value' => ['required', 'string', 'max:5000'],
            'information.*.is_active' => ['nullable', 'boolean'],
        ]);

        return collect($data['information'])->values()->map(fn (array $item, int $index): array => [
            'information' => $item['value'],
            'is_active' => array_key_exists('is_active', $item) ? filter_var($item['is_active'], FILTER_VALIDATE_BOOLEAN) : true,
            'sort_order' => $index + 1,
        ])->all();
    }

    /** @param list<array{information: string, is_active: bool, sort_order: int}> $information */
    private function syncContactInformation(WebsiteContact $contact, array $information): void
    {
        $contact->informationItems()->delete();
        $contact->informationItems()->createMany($information);
    }

    private function backToTab(Request $request, string $message): RedirectResponse
    {
        $tab = in_array($request->input('_tab'), ['content', 'faqs', 'contacts'], true)
            ? $request->input('_tab')
            : 'content';

        return back()->with('success', $message)->with('cms_tab', $tab);
    }
}

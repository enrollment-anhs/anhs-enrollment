@extends(request()->routeIs('principal.*') ? 'users.principal.layout' : 'users.admin.layout')

@php($routePrefix = request()->routeIs('principal.*') ? 'principal.' : 'admin.')
@php($activeTab = session('cms_tab', old('_tab', 'content')))

@section('title', 'Website CMS')

@section('content')
<div class="mx-auto max-w-6xl space-y-7">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Website CMS</h1>
            <p class="mt-1 text-sm text-gray-600">Manage the public home page content.</p>
        </div>
        <a href="{{ route('website.preview') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#296374] px-4 py-2 text-sm font-semibold text-[#296374] hover:bg-[#296374]/5">Show preview <span aria-hidden="true">↗</span></a>
    </div>

    @if (session('success'))
        <div data-cms-toast class="fixed right-4 top-24 z-[100] flex max-w-sm items-start gap-3 rounded-lg border border-emerald-200 bg-white px-4 py-3 text-sm font-medium text-emerald-800 shadow-xl"><span>{{ session('success') }}</span><button type="button" data-dismiss-cms-toast class="text-lg leading-none text-emerald-800/70">&times;</button></div>
    @endif
    @if (session('error'))
        <div data-cms-toast class="fixed right-4 top-24 z-[100] flex max-w-sm items-start gap-3 rounded-lg border border-red-200 bg-white px-4 py-3 text-sm font-medium text-red-800 shadow-xl"><span>{{ session('error') }}</span><button type="button" data-dismiss-cms-toast class="text-lg leading-none text-red-800/70">&times;</button></div>
    @endif
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><p class="font-semibold">Please correct the following:</p><ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="flex flex-wrap gap-2 border-b border-gray-200" role="tablist" aria-label="Website CMS sections">
        <button type="button" data-cms-tab="content" class="rounded-t-lg px-4 py-2.5 text-sm font-semibold {{ $activeTab === 'content' ? 'bg-[#296374] text-white' : 'text-gray-600 hover:bg-gray-100' }}">Hero &amp; About Us</button>
        <button type="button" data-cms-tab="faqs" class="rounded-t-lg px-4 py-2.5 text-sm font-semibold {{ $activeTab === 'faqs' ? 'bg-[#296374] text-white' : 'text-gray-600 hover:bg-gray-100' }}">FAQs</button>
        <button type="button" data-cms-tab="contacts" class="rounded-t-lg px-4 py-2.5 text-sm font-semibold {{ $activeTab === 'contacts' ? 'bg-[#296374] text-white' : 'text-gray-600 hover:bg-gray-100' }}">Contact Us</button>
    </div>

    <section data-cms-panel="content" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 {{ $activeTab !== 'content' ? 'hidden' : '' }}">
        <h2 class="text-lg font-bold text-[#296374]">Hero and About Us</h2>
        <form id="website-content-form" method="POST" action="{{ route($routePrefix.'website-cms.content.update') }}" enctype="multipart/form-data" class="mt-5 grid gap-6 lg:grid-cols-2">
            @csrf @method('PUT')
            <input type="hidden" name="_tab" value="content">
            <div class="rounded-xl border border-dashed border-[#296374]/30 bg-[#296374]/[0.03] p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-[#296374]">Hero section</p>
                <label class="mt-3 block text-base font-bold text-gray-800">Upload a new hero image</label>
                <p class="mt-1 text-sm text-gray-600">Use a wide school photo for the best result on desktop and mobile.</p>
                <label class="mt-5 flex cursor-pointer items-center justify-center rounded-lg border-2 border-dashed border-[#296374]/30 bg-white px-4 py-8 text-center transition hover:border-[#296374] hover:bg-[#296374]/[0.03]">
                    <span><span class="block text-sm font-semibold text-[#296374]">Choose image</span><span class="mt-1 block text-xs text-gray-500">JPG, PNG, or WebP · up to 5 MB</span></span>
                    <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" class="sr-only" data-hero-upload data-max-bytes="5242880" data-max-width="5000" data-max-height="5000">
                </label>
                <p id="hero-upload-name" class="mt-2 min-h-5 text-xs text-gray-500">No new image selected.</p><p class="text-xs text-gray-500">Requirements: JPG, PNG, or WebP; maximum 5 MB; and no more than 5,000 × 5,000 pixels.</p><p id="hero-upload-error" class="mt-1 hidden text-xs font-medium text-red-700" role="alert"></p>
                <label class="mt-4 inline-flex items-center gap-2 text-sm text-gray-600"><input type="checkbox" name="remove_hero_image" value="1" class="rounded border-gray-300"> Remove current image</label>
            </div>
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50 p-3">
                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-gray-500">Current hero preview</p>
                <div class="relative h-52 overflow-hidden rounded-lg bg-[#0C2C55] sm:h-64"><img id="hero-image-preview" src="{{ $websiteContent->heroImageUrl() ?? asset('images/high-school-image.jpg') }}" alt="Current hero preview" class="h-full w-full object-cover"><div class="absolute inset-0 bg-gradient-to-r from-[#0C2C55]/80 to-transparent"></div><span class="absolute bottom-4 left-4 text-sm font-semibold text-white">Public home page hero</span></div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <label class="mb-3 block text-base font-bold text-[#296374]">Mission</label>
                <div class="rich-text-toolbar flex flex-wrap gap-1 rounded-t-lg border border-gray-300 bg-gray-50 p-2" data-editor="mission-editor"><button type="button" data-rich-command="bold" class="rounded px-2 py-1 text-sm font-bold hover:bg-white">B</button><button type="button" data-rich-command="italic" class="rounded px-2 py-1 text-sm italic hover:bg-white">I</button><button type="button" data-rich-command="insertUnorderedList" class="rounded px-2 py-1 text-sm hover:bg-white">• List</button><button type="button" data-rich-command="insertOrderedList" class="rounded px-2 py-1 text-sm hover:bg-white">1. List</button><select data-rich-command="formatBlock" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm"><option value="p">Paragraph</option><option value="h2">Heading</option><option value="h3">Subheading</option></select><select data-rich-command="fontSize" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm"><option value="3">Normal</option><option value="2">Small</option><option value="4">Large</option><option value="5">Extra large</option></select></div>
                <div id="mission-editor" contenteditable="true" data-rich-editor data-input="mission" class="min-h-44 rounded-b-lg border border-t-0 border-gray-300 px-3 py-3 text-sm leading-relaxed outline-none focus:border-[#296374]">{!! \App\Support\WebsiteRichText::sanitize(old('mission', $websiteContent->mission)) !!}</div>
                <textarea id="mission" name="mission" class="sr-only"></textarea>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <label class="mb-3 block text-base font-bold text-[#296374]">Vision</label>
                <div class="rich-text-toolbar flex flex-wrap gap-1 rounded-t-lg border border-gray-300 bg-gray-50 p-2" data-editor="vision-editor"><button type="button" data-rich-command="bold" class="rounded px-2 py-1 text-sm font-bold hover:bg-white">B</button><button type="button" data-rich-command="italic" class="rounded px-2 py-1 text-sm italic hover:bg-white">I</button><button type="button" data-rich-command="insertUnorderedList" class="rounded px-2 py-1 text-sm hover:bg-white">• List</button><button type="button" data-rich-command="insertOrderedList" class="rounded px-2 py-1 text-sm hover:bg-white">1. List</button><select data-rich-command="formatBlock" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm"><option value="p">Paragraph</option><option value="h2">Heading</option><option value="h3">Subheading</option></select><select data-rich-command="fontSize" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm"><option value="3">Normal</option><option value="2">Small</option><option value="4">Large</option><option value="5">Extra large</option></select></div>
                <div id="vision-editor" contenteditable="true" data-rich-editor data-input="vision" class="min-h-44 rounded-b-lg border border-t-0 border-gray-300 px-3 py-3 text-sm leading-relaxed outline-none focus:border-[#296374]">{!! \App\Support\WebsiteRichText::sanitize(old('vision', $websiteContent->vision)) !!}</div>
                <textarea id="vision" name="vision" class="sr-only"></textarea>
            </div>
            <div class="lg:col-span-2"><button class="rounded-lg bg-[#296374] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1f4c59]">Save page content</button></div>
        </form>
    </section>

    <section data-cms-panel="faqs" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 {{ $activeTab !== 'faqs' ? 'hidden' : '' }}">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div><h2 class="text-lg font-bold text-[#296374]">Frequently Asked Questions</h2><p class="mt-1 text-sm text-gray-600">Drag entries using the handle to set their display order.</p></div>
            <button type="button" data-open-faq-modal="add" class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1f4c59]">Add FAQ</button>
        </div>
        <div id="faq-list" class="mt-5 space-y-3">
            @forelse ($faqs as $faq)
                <article data-faq-id="{{ $faq->id }}" data-faq-question="{{ $faq->question }}" data-faq-answer="{{ $faq->answer }}" data-faq-order="{{ $faq->sort_order }}" data-faq-active="{{ $faq->is_active ? '1' : '0' }}" class="group flex items-center gap-3 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <button type="button" class="cursor-grab touch-none select-none text-gray-400 hover:text-[#296374] active:cursor-grabbing" data-faq-drag-handle aria-label="Drag to reorder FAQ" title="Drag to reorder">⋮⋮</button>
                    <div class="min-w-0 flex-1"><p class="font-semibold text-gray-800">{{ $faq->question }}</p><p class="mt-1 text-sm text-gray-500">Order {{ $faq->sort_order }} · {{ $faq->is_active ? 'Visible' : 'Hidden' }}</p></div>
                    <button type="button" data-open-faq-modal="edit" class="rounded-lg border border-[#296374]/30 px-3 py-2 text-sm font-semibold text-[#296374] hover:bg-[#296374]/5">Edit</button>
                    <form method="POST" action="{{ route($routePrefix.'website-cms.faqs.delete', $faq) }}">@csrf @method('DELETE')<input type="hidden" name="_tab" value="faqs"><button class="rounded-lg px-2 py-2 text-sm font-semibold text-red-700 hover:bg-red-50" onclick="return confirm('Remove this FAQ?')">Remove</button></form>
                </article>
            @empty
                <p class="text-sm text-gray-500">No FAQs have been added yet.</p>
            @endforelse
        </div>
    </section>

    <dialog id="faq-add-modal" class="fixed left-1/2 top-1/2 m-0 max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-2xl -translate-x-1/2 -translate-y-1/2 overflow-y-auto rounded-xl p-0 shadow-2xl backdrop:bg-slate-900/50">
        <form method="POST" action="{{ route($routePrefix.'website-cms.faqs.store') }}" class="p-5 sm:p-6">@csrf<input type="hidden" name="_tab" value="faqs">
            <div class="flex items-center justify-between"><h2 class="text-lg font-bold text-[#296374]">Add FAQ</h2><button type="button" data-close-faq-modal class="text-2xl text-gray-500">&times;</button></div>
            <div class="mt-5 space-y-4"><div><label class="mb-1 block text-sm font-semibold text-gray-700">Question</label><input name="question" required maxlength="500" class="w-full rounded-lg border border-gray-300 px-3 py-2"></div><div><label class="mb-1 block text-sm font-semibold text-gray-700">Answer</label><textarea name="answer" required maxlength="5000" rows="6" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea></div><div><label class="mb-1 block text-sm font-semibold text-gray-700">Order</label><input name="sort_order" type="number" value="{{ $nextFaqOrder }}" readonly class="w-32 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-600"><p class="mt-1 text-xs text-gray-500">Assigned automatically. You can reorder it afterward by dragging.</p></div></div>
            <div class="mt-6 flex justify-end gap-3"><button type="button" data-close-faq-modal class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Cancel</button><button class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-semibold text-white">Add FAQ</button></div>
        </form>
    </dialog>
    <dialog id="faq-edit-modal" class="fixed left-1/2 top-1/2 m-0 max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-2xl -translate-x-1/2 -translate-y-1/2 overflow-y-auto rounded-xl p-0 shadow-2xl backdrop:bg-slate-900/50">
        <form id="faq-edit-form" method="POST" class="p-5 sm:p-6">@csrf @method('PUT')<input type="hidden" name="_tab" value="faqs">
            <div class="flex items-center justify-between"><h2 class="text-lg font-bold text-[#296374]">Edit FAQ</h2><button type="button" data-close-faq-modal class="text-2xl text-gray-500">&times;</button></div>
            <div class="mt-5 space-y-4"><div><label class="mb-1 block text-sm font-semibold text-gray-700">Question</label><input id="faq-edit-question" name="question" required maxlength="500" class="w-full rounded-lg border border-gray-300 px-3 py-2"></div><div><label class="mb-1 block text-sm font-semibold text-gray-700">Answer</label><textarea id="faq-edit-answer" name="answer" required maxlength="5000" rows="6" class="w-full rounded-lg border border-gray-300 px-3 py-2"></textarea></div><div><label class="mb-1 block text-sm font-semibold text-gray-700">Order</label><input id="faq-edit-order" name="sort_order" type="number" readonly class="w-32 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-600"></div><label class="inline-flex items-center gap-2 text-sm text-gray-700"><input type="hidden" name="is_active" value="0"><input id="faq-edit-active" name="is_active" type="checkbox" value="1"> Visible on website</label></div>
            <div class="mt-6 flex justify-end gap-3"><button type="button" data-close-faq-modal class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Cancel</button><button class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-semibold text-white">Save changes</button></div>
        </form>
    </dialog>

    <section data-cms-panel="contacts" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 {{ $activeTab !== 'contacts' ? 'hidden' : '' }}">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><h2 class="text-lg font-bold text-[#296374]">Contact Us</h2><p class="mt-1 text-sm text-gray-600">Group multiple phone numbers, emails, or other values under one contact label.</p></div><button type="button" data-open-contact-modal="add" class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1f4c59]">Add Contact</button></div>
        <div class="mt-5 space-y-3">
            @forelse ($contacts as $contact)
                <article data-contact-id="{{ $contact->id }}" data-contact-label="{{ $contact->contact_type }}" data-contact-icon="{{ $contact->icon }}" data-contact-order="{{ $contact->sort_order }}" data-contact-uploaded="{{ $contact->icon_path ? '1' : '0' }}" data-contact-items="{{ json_encode($contact->informationItems->map(fn ($item) => ['value' => $item->information, 'is_active' => $item->is_active])->values(), JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}" class="flex items-center justify-between gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm"><div class="min-w-0"><p class="font-semibold text-gray-800">{{ $contact->contact_type }}</p><p class="mt-1 text-sm text-gray-500">{{ $contact->informationItems->count() }} {{ \Illuminate\Support\Str::plural('information entry', $contact->informationItems->count()) }} · Order {{ $contact->sort_order }}</p></div><div class="flex shrink-0 items-center gap-2"><button type="button" data-open-contact-modal="edit" class="rounded-lg border border-[#296374]/30 px-3 py-2 text-sm font-semibold text-[#296374] hover:bg-[#296374]/5">Edit</button><form method="POST" action="{{ route($routePrefix.'website-cms.contacts.delete', $contact) }}">@csrf @method('DELETE')<input type="hidden" name="_tab" value="contacts"><button class="rounded-lg px-2 py-2 text-sm font-semibold text-red-700 hover:bg-red-50" onclick="return confirm('Remove this contact entry?')">Remove</button></form></div></article>
            @empty
                <p class="text-sm text-gray-500">No contact entries have been added yet.</p>
            @endforelse
        </div>
    </section>
    <dialog id="contact-modal" class="fixed left-1/2 top-1/2 m-0 max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-2xl -translate-x-1/2 -translate-y-1/2 overflow-y-auto rounded-xl p-0 shadow-2xl backdrop:bg-slate-900/50">
        <form id="contact-form" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6">@csrf<input type="hidden" name="_tab" value="contacts"><input id="contact-method" type="hidden" name="_method" value="POST">
                <div class="flex items-center justify-between"><h2 id="contact-modal-title" class="text-lg font-bold text-[#296374]">Add Contact</h2><button type="button" data-close-contact-modal class="text-2xl text-gray-500">&times;</button></div><p class="mt-2 text-xs text-gray-500">Uploaded contact icons must be JPG, PNG, or WebP files no larger than 2 MB.</p>
            <div class="mt-5 space-y-4"><div><label class="mb-1 block text-sm font-semibold text-gray-700">Contact Label</label><input id="contact-label" name="contact_label" required maxlength="100" placeholder="e.g. Admissions Office" class="w-full rounded-lg border border-gray-300 px-3 py-2"></div><div><div class="mb-1 flex items-center justify-between"><label class="text-sm font-semibold text-gray-700">Information</label><button type="button" id="add-contact-information" class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#296374] text-lg text-white" title="Add another information field">+</button></div><div id="contact-information-fields" class="space-y-2"></div></div><div class="grid gap-4 sm:grid-cols-2"><div><label class="mb-1 block text-sm font-semibold text-gray-700">Built-in icon</label><select id="contact-icon" name="icon" class="w-full rounded-lg border border-gray-300 px-3 py-2"><option value="">None</option>@foreach ($icons as $icon)<option value="{{ $icon }}">{{ ucfirst($icon) }}</option>@endforeach</select></div><div><label class="mb-1 block text-sm font-semibold text-gray-700">Upload icon</label><input name="icon_file" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-700"><label id="remove-contact-icon" class="mt-2 hidden text-sm text-gray-600"><input type="checkbox" name="remove_icon" value="1"> Remove uploaded icon</label></div></div><div><label class="mb-1 block text-sm font-semibold text-gray-700">Order</label><input id="contact-order" name="sort_order" type="number" min="0" required class="w-32 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-600"></div></div>
            <div class="mt-6 flex justify-end gap-3"><button type="button" data-close-contact-modal class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Cancel</button><button id="contact-submit" class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-semibold text-white">Add Contact</button></div>
        </form>
    </dialog>

    @if (false)
    <section data-cms-panel="contacts" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 {{ $activeTab !== 'contacts' ? 'hidden' : '' }}">
        <h2 class="text-lg font-bold text-[#296374]">Contact Us</h2>
        <p class="mt-1 text-sm text-gray-600">Add as many entries as needed under the same contact type.</p>
        <form method="POST" action="{{ route($routePrefix.'website-cms.contacts.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-3 rounded-lg bg-gray-50 p-4 md:grid-cols-6">@csrf<input type="hidden" name="_tab" value="contacts">
            @include('users.admin.partials.website-contact-fields', ['contact' => null, 'icons' => $icons])
            <div class="md:col-span-6"><button class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-semibold text-white">Add contact entry</button></div>
        </form>
        <div class="mt-5 space-y-3">
            @forelse ($contacts as $contact)
                <details class="rounded-lg border border-gray-200 p-4">
                    <summary class="cursor-pointer font-semibold text-gray-800">{{ $contact->contact_type }} <span class="font-normal text-gray-500">— {{ \Illuminate\Support\Str::limit($contact->contact_information, 70) }}</span></summary>
                    <form method="POST" action="{{ route($routePrefix.'website-cms.contacts.update', $contact) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 md:grid-cols-6">@csrf @method('PUT')<input type="hidden" name="_tab" value="contacts">
                        @include('users.admin.partials.website-contact-fields', ['contact' => $contact, 'icons' => $icons])
                        <div class="md:col-span-6"><button class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-semibold text-white">Save contact</button></div>
                    </form>
                    <form method="POST" action="{{ route($routePrefix.'website-cms.contacts.delete', $contact) }}" class="mt-3">@csrf @method('DELETE')<input type="hidden" name="_tab" value="contacts"><button class="text-sm font-semibold text-red-700 hover:underline" onclick="return confirm('Remove this contact entry?')">Remove contact</button></form>
                </details>
            @empty
                <p class="text-sm text-gray-500">No contact entries have been added yet.</p>
            @endforelse
        </div>
    </section>
    @endif
</div>
<script>
    document.querySelectorAll('[data-cms-tab]').forEach((button) => {
        button.addEventListener('click', () => {
            const tab = button.dataset.cmsTab;
            document.querySelectorAll('[data-cms-panel]').forEach((panel) => panel.classList.toggle('hidden', panel.dataset.cmsPanel !== tab));
            document.querySelectorAll('[data-cms-tab]').forEach((item) => {
                const active = item.dataset.cmsTab === tab;
                item.classList.toggle('bg-[#296374]', active);
                item.classList.toggle('text-white', active);
                item.classList.toggle('text-gray-600', !active);
                item.classList.toggle('hover:bg-gray-100', !active);
            });
        });
    });
    document.querySelectorAll('[data-cms-toast]').forEach((toast) => {
        const dismiss = () => toast.remove();
        toast.querySelector('[data-dismiss-cms-toast]')?.addEventListener('click', dismiss);
        window.setTimeout(dismiss, 4500);
    });

    document.querySelectorAll('.rich-text-toolbar').forEach((toolbar) => {
        const editor = document.getElementById(toolbar.dataset.editor);
        let savedSelection = null;
        const saveSelection = () => {
            const selection = window.getSelection();
            if (selection?.rangeCount && editor.contains(selection.anchorNode)) {
                savedSelection = selection.getRangeAt(0).cloneRange();
            }
        };
        const restoreSelection = () => {
            if (!savedSelection) return;
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(savedSelection);
        };
        toolbar.querySelectorAll('button[data-rich-command]').forEach((button) => {
            button.addEventListener('mousedown', (event) => event.preventDefault());
            button.addEventListener('click', () => {
                editor.focus();
                document.execCommand(button.dataset.richCommand, false, null);
            });
        });
        toolbar.querySelectorAll('select[data-rich-command]').forEach((select) => {
            select.addEventListener('pointerdown', saveSelection);
            select.addEventListener('focus', saveSelection);
            select.addEventListener('change', () => {
                editor.focus();
                restoreSelection();
                const value = select.dataset.richCommand === 'formatBlock' ? `<${select.value}>` : select.value;
                document.execCommand(select.dataset.richCommand, false, value);
            });
        });
    });
    document.getElementById('website-content-form')?.addEventListener('submit', () => {
        document.querySelectorAll('[data-rich-editor]').forEach((editor) => {
            document.getElementById(editor.dataset.input).value = editor.innerHTML;
        });
    });
    document.querySelector('[data-hero-upload]')?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        if (!file) return;
        const input = event.target;
        const error = document.getElementById('hero-upload-error');
        const showError = (message) => {
            input.value = '';
            document.getElementById('hero-upload-name').textContent = 'No new image selected.';
            error.textContent = message;
            error.classList.remove('hidden');
        };
        error.classList.add('hidden');
        if (file.size > Number(input.dataset.maxBytes)) {
            showError('This image is too large. Choose an image that is 5 MB or smaller.');
            return;
        }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            showError('Unsupported image format. Choose a JPG, PNG, or WebP image.');
            return;
        }
        document.getElementById('hero-upload-name').textContent = file.name;
        const reader = new FileReader();
        reader.addEventListener('load', () => {
            const image = new Image();
            image.addEventListener('load', () => {
                if (image.naturalWidth > Number(input.dataset.maxWidth) || image.naturalHeight > Number(input.dataset.maxHeight)) {
                    showError('This image is too large in dimensions. Choose one no larger than 5,000 × 5,000 pixels.');
                    return;
                }
                document.getElementById('hero-image-preview').src = reader.result;
            });
            image.src = reader.result;
        });
        reader.readAsDataURL(file);
    });
    document.querySelector('#contact-form input[name="icon_file"]')?.addEventListener('change', (event) => {
        const input = event.target;
        const file = input.files?.[0];
        input.setCustomValidity(file && file.size > 2097152 ? 'This contact icon is too large. Choose an image that is 2 MB or smaller.' : '');
        if (input.validationMessage) input.reportValidity();
    });

    const addFaqModal = document.getElementById('faq-add-modal');
    const editFaqModal = document.getElementById('faq-edit-modal');
    const faqEditForm = document.getElementById('faq-edit-form');
    const showCmsToast = (message) => {
        const toast = document.createElement('div');
        toast.className = 'fixed right-4 top-24 z-[100] rounded-lg border border-emerald-200 bg-white px-4 py-3 text-sm font-medium text-emerald-800 shadow-xl';
        toast.textContent = message;
        document.body.append(toast);
        window.setTimeout(() => toast.remove(), 4500);
    };
    const closeFaqModals = () => { addFaqModal?.close(); editFaqModal?.close(); };
    document.querySelectorAll('[data-close-faq-modal]').forEach((button) => button.addEventListener('click', closeFaqModals));
    document.querySelector('[data-open-faq-modal="add"]')?.addEventListener('click', () => addFaqModal?.showModal());
    document.querySelectorAll('[data-open-faq-modal="edit"]').forEach((button) => {
        button.addEventListener('click', () => {
            const faq = button.closest('[data-faq-id]');
            if (!faq || !faqEditForm) return;
            faqEditForm.action = @json(route($routePrefix.'website-cms.faqs.update', '__FAQ__')).replace('__FAQ__', faq.dataset.faqId);
            document.getElementById('faq-edit-question').value = faq.dataset.faqQuestion;
            document.getElementById('faq-edit-answer').value = faq.dataset.faqAnswer;
            document.getElementById('faq-edit-order').value = faq.dataset.faqOrder;
            document.getElementById('faq-edit-active').checked = faq.dataset.faqActive === '1';
            editFaqModal?.showModal();
        });
    });

    const faqList = document.getElementById('faq-list');
    const saveFaqOrder = async () => {
        const faqIds = [...faqList.querySelectorAll('[data-faq-id]')].map((item) => item.dataset.faqId);
        if (!faqIds.length) return;
        try {
            const response = await fetch(@json(route($routePrefix.'website-cms.faqs.reorder')), {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')?.value },
                body: JSON.stringify({ faq_ids: faqIds }),
            });
            if (!response.ok) throw new Error('Could not save the FAQ order.');
            faqList.querySelectorAll('[data-faq-id]').forEach((item, index) => {
                item.dataset.faqOrder = String(index + 1);
                item.querySelector('p.mt-1').textContent = `Order ${index + 1} · ${item.dataset.faqActive === '1' ? 'Visible' : 'Hidden'}`;
            });
            showCmsToast('FAQ order saved.');
        } catch (error) {
            showCmsToast(error.message || 'Could not save the FAQ order.');
        }
    };
    let draggedFaq = null;
    let dragPointerId = null;
    faqList?.querySelectorAll('[data-faq-drag-handle]').forEach((handle) => {
        handle.addEventListener('pointerdown', (event) => {
            event.preventDefault();
            draggedFaq = handle.closest('[data-faq-id]');
            dragPointerId = event.pointerId;
            draggedFaq?.classList.add('opacity-50', 'ring-2', 'ring-[#296374]/30');
            handle.setPointerCapture?.(event.pointerId);
        });
    });
    window.addEventListener('pointermove', (event) => {
        if (!draggedFaq || event.pointerId !== dragPointerId) return;
        const target = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-faq-id]');
        if (!target || target === draggedFaq || !faqList?.contains(target)) return;
        const after = event.clientY > target.getBoundingClientRect().top + (target.offsetHeight / 2);
        faqList.insertBefore(draggedFaq, after ? target.nextSibling : target);
    });
    window.addEventListener('pointerup', (event) => {
        if (!draggedFaq || event.pointerId !== dragPointerId) return;
        draggedFaq.classList.remove('opacity-50', 'ring-2', 'ring-[#296374]/30');
        draggedFaq = null;
        dragPointerId = null;
        saveFaqOrder();
    });

    const contactModal = document.getElementById('contact-modal');
    const contactForm = document.getElementById('contact-form');
    const contactInformationFields = document.getElementById('contact-information-fields');
    let informationIndex = 0;
    let contactEditMode = false;
    const addContactInformation = (value = '', visible = true) => {
        const index = informationIndex++;
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2';
        row.innerHTML = `<input name="information[${index}][value]" required maxlength="5000" value="${String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;')}" placeholder="Phone number, email, address, or office hours" class="min-w-0 flex-1 rounded-lg border border-gray-300 px-3 py-2">${contactEditMode ? `<label class="shrink-0 text-sm text-gray-600"><input type="hidden" name="information[${index}][is_active]" value="0"><input type="checkbox" name="information[${index}][is_active]" value="1" ${visible ? 'checked' : ''}> Visible</label>` : ''}<button type="button" class="rounded p-2 text-red-700 hover:bg-red-50" data-remove-contact-information aria-label="Remove information">&times;</button>`;
        row.querySelector('[data-remove-contact-information]').addEventListener('click', () => {
            if (contactInformationFields.children.length > 1) row.remove();
        });
        contactInformationFields.append(row);
    };
    const resetContactModal = () => {
        contactForm.reset();
        contactInformationFields.replaceChildren();
        informationIndex = 0;
        contactEditMode = false;
        document.getElementById('remove-contact-icon').classList.add('hidden');
    };
    document.querySelectorAll('[data-close-contact-modal]').forEach((button) => button.addEventListener('click', () => contactModal?.close()));
    document.getElementById('add-contact-information')?.addEventListener('click', () => addContactInformation());
    document.querySelector('[data-open-contact-modal="add"]')?.addEventListener('click', () => {
        resetContactModal();
        document.getElementById('contact-modal-title').textContent = 'Add Contact';
        document.getElementById('contact-submit').textContent = 'Add Contact';
        contactForm.action = @json(route($routePrefix.'website-cms.contacts.store'));
        document.getElementById('contact-method').value = 'POST';
        document.getElementById('contact-order').value = Math.max(0, ...[...document.querySelectorAll('[data-contact-order]')].map((item) => Number(item.dataset.contactOrder))) + 1;
        addContactInformation();
        contactModal?.showModal();
    });
    document.querySelectorAll('[data-open-contact-modal="edit"]').forEach((button) => button.addEventListener('click', () => {
        const contact = button.closest('[data-contact-id]');
        if (!contact) return;
        resetContactModal();
        contactEditMode = true;
        document.getElementById('contact-modal-title').textContent = 'Edit Contact';
        document.getElementById('contact-submit').textContent = 'Save Changes';
        contactForm.action = @json(route($routePrefix.'website-cms.contacts.update', '__CONTACT__')).replace('__CONTACT__', contact.dataset.contactId);
        document.getElementById('contact-method').value = 'PUT';
        document.getElementById('contact-label').value = contact.dataset.contactLabel;
        document.getElementById('contact-icon').value = contact.dataset.contactIcon || '';
        document.getElementById('contact-order').value = contact.dataset.contactOrder;
        document.getElementById('remove-contact-icon').classList.toggle('hidden', contact.dataset.contactUploaded !== '1');
        JSON.parse(contact.dataset.contactItems || '[]').forEach((item) => addContactInformation(item.value, item.is_active));
        if (!contactInformationFields.children.length) addContactInformation();
        contactModal?.showModal();
    }));
</script>
@endsection

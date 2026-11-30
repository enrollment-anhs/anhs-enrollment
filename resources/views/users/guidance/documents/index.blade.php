@extends(\App\Support\AcademicPortal::layout('guidance'))

@section('title', 'Document Checklist')

@section('content')
@include('users.guidance.enrollments.partials.result-toasts')
@php
    $portalRoute = \App\Support\AcademicPortal::routeName('guidance.documents.index');
    $selectedYear = request('academic_year_id', $activeYear?->SY_ID);
    $selectedCompletion = request('completion', 'all');
    $requiredTotal = count($requiredTypeIds);
@endphp

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-800">Document Checklist</h1>
        <p class="mt-1 text-sm text-gray-500">Track submitted enrollment requirements and update document statuses.</p>
    </div>
</div>

<div class="mb-6 grid gap-3 sm:grid-cols-3">
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Students</p><p class="mt-1 text-2xl font-bold text-gray-800">{{ number_format($totalStudents) }}</p></div>
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Incomplete documents</p><p class="mt-1 text-2xl font-bold text-amber-800">{{ number_format($incompleteStudents) }}</p></div>
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Complete documents</p><p class="mt-1 text-2xl font-bold text-emerald-800">{{ number_format($completeStudents) }}</p></div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <form method="GET" action="{{ route($portalRoute) }}" class="flex flex-wrap items-center gap-2 border-b border-gray-100 bg-slate-50/70 p-4">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search student or LRN" class="h-10 min-w-56 flex-1 rounded-lg border border-gray-200 bg-white px-3 text-sm outline-none focus:border-[#296374] focus:ring-2 focus:ring-[#296374]/15">
        <select name="academic_year_id" class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700">
            @foreach ($academicYears as $year)<option value="{{ $year->SY_ID }}" @selected((string) $selectedYear === (string) $year->SY_ID)>{{ $year->school_year }}</option>@endforeach
        </select>
        <select name="completion" class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700">
            <option value="all" @selected($selectedCompletion === 'all')>All documents</option>
            <option value="incomplete" @selected($selectedCompletion === 'incomplete')>Incomplete only</option>
            <option value="complete" @selected($selectedCompletion === 'complete')>Complete only</option>
        </select>
        <button type="submit" class="h-10 rounded-lg bg-[#296374] px-4 text-sm font-bold text-white">Apply</button>
        @if (request()->hasAny(['search', 'academic_year_id', 'completion']))<a href="{{ route($portalRoute) }}" class="h-10 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-600">Reset</a>@endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="border-b border-gray-200 bg-gray-50 text-xs font-bold uppercase tracking-wide text-gray-500"><tr><th class="px-5 py-3">Student</th><th class="px-5 py-3">LRN</th><th class="px-5 py-3">Grade level</th><th class="px-5 py-3">Submitted requirements</th><th class="px-5 py-3">Completion</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($enrollments as $enrollment)
                    @php
                        $documents = $enrollment->student?->documents?->where('doc_type', '!=', \App\Models\DocumentType::ID_PHOTO)->sortBy(fn ($doc) => $doc->documentType?->sort_order)->values() ?? collect();
                        $submitted = $documents->where('status', 'verified')->whereIn('document_type_ID', $requiredTypeIds)->pluck('document_type_ID')->unique()->count();
                        $complete = $requiredTotal > 0 && $submitted === $requiredTotal;
                        $modalId = 'studentDocumentsModal'.$enrollment->enrollment_ID;
                        $name = trim(($enrollment->student?->last_name ?? '').', '.($enrollment->student?->first_name ?? '').' '.($enrollment->student?->middle_name ?? ''));
                    @endphp
                    <tr class="hover:bg-slate-50/70"><td class="px-5 py-4 font-semibold text-gray-800">{{ trim($name, ', ') ?: '—' }}</td><td class="px-5 py-4 font-mono text-xs text-gray-600">{{ $enrollment->student?->lrn ?? '—' }}</td><td class="px-5 py-4 text-gray-600">{{ \App\Models\GradeLevel::valueToLabel($enrollment->grade_level) ?: '—' }}</td><td class="px-5 py-4 font-semibold text-gray-700">{{ $submitted }}/{{ $requiredTotal }}</td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $complete ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $complete ? 'Complete' : 'Incomplete' }}</span></td><td class="px-5 py-4 text-right"><button type="button" data-open-documents-modal="{{ $modalId }}" class="rounded-lg border border-[#296374]/20 px-3 py-2 text-xs font-bold text-[#296374] hover:bg-[#296374]/5">Manage documents</button></td></tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-gray-500">No students match the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($enrollments->hasPages())<div class="border-t border-gray-100 bg-gray-50 p-3">{{ $enrollments->links() }}</div>@endif
</div>

@foreach ($enrollments as $enrollment)
    @php
        $documents = $enrollment->student?->documents?->where('doc_type', '!=', \App\Models\DocumentType::ID_PHOTO)->sortBy(fn ($doc) => $doc->documentType?->sort_order)->values() ?? collect();
        $modalId = 'studentDocumentsModal'.$enrollment->enrollment_ID;
        $studentName = trim(($enrollment->student?->first_name ?? '').' '.($enrollment->student?->last_name ?? ''));
    @endphp
    <div id="{{ $modalId }}" class="student-documents-modal fixed inset-0 z-[200] hidden items-center justify-center bg-slate-900/70 p-4" role="dialog" aria-modal="true" aria-label="Documents for {{ $studentName }}">
        <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-xl bg-white shadow-2xl">
            <div class="flex items-start justify-between border-b border-gray-200 px-6 py-4"><div><h2 class="text-lg font-bold text-gray-800">{{ $studentName ?: 'Student' }} — Documents</h2><p class="mt-1 text-sm text-gray-500">Select one or more documents, then choose a status.</p></div><button type="button" data-close-documents-modal="{{ $modalId }}" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100" aria-label="Close">&#10005;</button></div>
            <div class="p-6">
                <div class="mb-4 flex justify-end"><button type="button" data-student-bulk-action="{{ route(\App\Support\AcademicPortal::routeName('guidance.documents.status.bulk-update')) }}" data-enrollment-id="{{ $enrollment->enrollment_ID }}" data-modal-id="{{ $modalId }}" class="student-bulk-status rounded-lg bg-[#296374] px-3 py-2 text-xs font-bold text-white disabled:cursor-not-allowed disabled:opacity-40" disabled>Update selected</button></div>
                <div class="overflow-x-auto rounded-lg border border-gray-200"><table class="w-full min-w-[600px] text-sm"><thead class="bg-gray-50 text-left text-xs font-bold uppercase text-gray-500"><tr><th class="w-12 px-4 py-3"><input type="checkbox" class="student-select-all"></th><th class="px-4 py-3">Document</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Return reason</th><th class="px-4 py-3 text-right">Action</th></tr></thead><tbody class="divide-y divide-gray-100">@foreach ($documents as $doc)<tr><td class="px-4 py-3"><input type="checkbox" class="student-document-checkbox" value="{{ $doc->doc_ID }}"></td><td class="px-4 py-3 font-semibold text-gray-800">{{ $doc->documentType?->name ?? 'Document' }}</td><td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-bold {{ $doc->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($doc->status === 'returned' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">{{ $doc->documentStatus?->name ?? 'Pending' }}</span></td><td class="px-4 py-3 text-xs text-gray-600">{{ $doc->returnReason?->name }}{{ $doc->return_reason_detail ? ': '.$doc->return_reason_detail : '' }}</td><td class="px-4 py-3 text-right"><button type="button" class="single-document-status rounded-lg border border-[#296374]/20 px-3 py-1.5 text-xs font-bold text-[#296374]" data-status-action="{{ route(\App\Support\AcademicPortal::routeName('guidance.documents.status.update'), $doc) }}" data-document-name="{{ $doc->documentType?->name ?? 'Document' }}" data-document-status-id="{{ $doc->document_status_ID }}" data-return-reason-id="{{ $doc->return_reason_ID }}" data-return-reason-detail="{{ $doc->return_reason_detail }}">Update</button></td></tr>@endforeach</tbody></table></div>
            </div>
        </div>
    </div>
@endforeach

<div id="documentStatusModal" class="fixed inset-0 z-[210] hidden items-center justify-center bg-slate-900/70 p-4" role="dialog" aria-modal="true"><div class="w-full max-w-md rounded-xl bg-white shadow-2xl"><form id="documentStatusForm" method="POST"><div class="border-b border-gray-200 px-6 py-4"><h2 class="text-lg font-bold text-gray-800">Update document status</h2><p class="mt-1 text-sm text-gray-500">Update <span id="statusDocumentName" class="font-semibold"></span>.</p></div>@csrf<input type="hidden" name="return_to" value="documents-index"><input type="hidden" name="return_search" value="{{ request('search') }}"><input type="hidden" name="return_academic_year_id" value="{{ $selectedYear }}"><input type="hidden" name="return_completion" value="{{ $selectedCompletion }}"><input type="hidden" id="statusEnrollmentId" name="enrollment_ID" disabled><span id="statusDocumentIds"></span><div class="space-y-4 px-6 py-5"><div><label class="mb-1 block text-xs font-bold uppercase text-gray-600">Status</label><select id="statusId" name="document_status_ID" required class="h-10 w-full rounded-lg border border-gray-200 px-3 text-sm">@foreach($documentStatuses as $status)<option value="{{ $status->document_status_ID }}" data-slug="{{ $status->slug }}">{{ $status->name }}</option>@endforeach</select></div><div id="reasonField" class="hidden"><label class="mb-1 block text-xs font-bold uppercase text-gray-600">Return reason</label><select id="reasonId" name="return_reason_ID" class="h-10 w-full rounded-lg border border-gray-200 px-3 text-sm"><option value="">Select a reason</option>@foreach($documentReturnReasons as $reason)<option value="{{ $reason->reason_ID }}" data-other="{{ strcasecmp($reason->name, 'Other') === 0 ? 'true' : 'false' }}">{{ $reason->name }}</option>@endforeach</select></div><div id="reasonDetailField" class="hidden"><label class="mb-1 block text-xs font-bold uppercase text-gray-600">Specific reason</label><textarea id="reasonDetail" name="return_reason_detail" rows="3" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm"></textarea></div></div><div class="flex justify-end gap-2 border-t border-gray-200 bg-gray-50 px-6 py-4"><button type="button" id="closeStatusModal" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Cancel</button><button class="rounded-lg bg-[#296374] px-4 py-2 text-sm font-bold text-white">Save status</button></div></form></div></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.student-documents-modal, #documentStatusModal').forEach(function (modal) {
        document.body.appendChild(modal);
    });
    function toggle(id, open) { var modal = document.getElementById(id); if (modal) { modal.classList.toggle('hidden', !open); modal.classList.toggle('flex', open); } }
    document.querySelectorAll('[data-open-documents-modal]').forEach(function (button) { button.addEventListener('click', function () { toggle(button.dataset.openDocumentsModal, true); }); });
    document.querySelectorAll('[data-close-documents-modal]').forEach(function (button) { button.addEventListener('click', function () { toggle(button.dataset.closeDocumentsModal, false); }); });
    var modal = document.getElementById('documentStatusModal'), form = document.getElementById('documentStatusForm'), status = document.getElementById('statusId'), reason = document.getElementById('reasonId'), detail = document.getElementById('reasonDetail'), reasonField = document.getElementById('reasonField'), detailField = document.getElementById('reasonDetailField'), enrollmentId = document.getElementById('statusEnrollmentId'), ids = document.getElementById('statusDocumentIds');
    function syncReason() { var returned = status.options[status.selectedIndex]?.dataset.slug === 'returned'; reasonField.classList.toggle('hidden', !returned); reason.required = returned; var other = returned && reason.options[reason.selectedIndex]?.dataset.other === 'true'; detailField.classList.toggle('hidden', !other); detail.required = other; }
    function openStatus(action, name, statusId, reasonId, reasonDetail, enrollment, docIds) { form.action = action; document.getElementById('statusDocumentName').textContent = name; status.value = statusId || status.options[0].value; reason.value = reasonId || ''; detail.value = reasonDetail || ''; enrollmentId.disabled = !enrollment; if (enrollment) enrollmentId.value = enrollment; ids.innerHTML = (docIds || []).map(function (id) { return '<input type="hidden" name="document_ids[]" value="' + id + '">'; }).join(''); syncReason(); toggle('documentStatusModal', true); }
    document.querySelectorAll('.single-document-status').forEach(function (button) { button.addEventListener('click', function () { openStatus(button.dataset.statusAction, button.dataset.documentName, button.dataset.documentStatusId, button.dataset.returnReasonId, button.dataset.returnReasonDetail, null, []); }); });
    document.querySelectorAll('.student-documents-modal').forEach(function (studentModal) { var boxes = Array.prototype.slice.call(studentModal.querySelectorAll('.student-document-checkbox')), all = studentModal.querySelector('.student-select-all'), bulk = studentModal.querySelector('.student-bulk-status'); function sync() { var selected = boxes.filter(function (box) { return box.checked; }); bulk.disabled = selected.length === 0; if (all) { all.checked = selected.length === boxes.length && boxes.length > 0; all.indeterminate = selected.length > 0 && selected.length < boxes.length; } } all?.addEventListener('change', function () { boxes.forEach(function (box) { box.checked = all.checked; }); sync(); }); boxes.forEach(function (box) { box.addEventListener('change', sync); }); bulk?.addEventListener('click', function () { var selected = boxes.filter(function (box) { return box.checked; }).map(function (box) { return box.value; }); openStatus(bulk.dataset.studentBulkAction, selected.length + ' selected document(s)', null, null, null, bulk.dataset.enrollmentId, selected); }); });
    status.addEventListener('change', syncReason); reason.addEventListener('change', syncReason); document.getElementById('closeStatusModal').addEventListener('click', function () { toggle('documentStatusModal', false); }); modal.addEventListener('click', function (event) { if (event.target === modal) toggle('documentStatusModal', false); });
});
</script>
@endsection

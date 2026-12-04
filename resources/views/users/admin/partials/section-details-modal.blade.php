@if($selectedSection)
@php
    $closeUrl = route($managementRoutePrefix.'section-config.index', request()->except('section'));
    $studentGroups = $enrollments->groupBy(fn ($enrollment) => match (strtolower(trim((string) $enrollment->student?->sex))) {
        'male' => 'Male', 'female' => 'Female', default => 'Unspecified',
    });
    $studentNumber = 0;
@endphp
<div id="sectionDetailsModal" role="dialog" aria-modal="true" aria-labelledby="sectionDetailsTitle" style="z-index:10000" class="fixed inset-0 flex items-center justify-center bg-slate-900/70 p-4">
    <div class="flex w-full max-w-5xl flex-col overflow-hidden rounded-xl bg-white shadow-2xl" style="max-height:calc(100dvh - 2rem)">
        <div class="flex shrink-0 items-start justify-between gap-4 px-6 py-4 text-white" style="background:#296374">
            <div>
                <h2 id="sectionDetailsTitle" class="text-xl font-bold">{{ $selectedSection->name }} &mdash; Students</h2>
                <p class="mt-1 text-sm">{{ preg_replace('/\D+/', '', $selectedSection->grade_level) }} &middot; {{ $selectedSection->academicYear?->school_year }} &middot; {{ $enrollments->count() }} students</p>
                <p class="mt-1 text-sm">Adviser: {{ $selectedSection->adviser?->last_name ? $selectedSection->adviser->last_name.', '.$selectedSection->adviser->first_name : 'Unassigned' }}</p>
            </div>
            <a id="closeSectionDetails" href="{{ $closeUrl }}" class="rounded-lg border border-white/40 px-3 py-2 text-sm font-bold">Close</a>
        </div>
        <div class="overflow-y-auto p-4 sm:p-6">
            <div class="mb-4 flex justify-end"><a href="{{ route($managementRoutePrefix.'section-config.sf1', $selectedSection) }}" class="inline-flex items-center justify-center rounded-lg border border-[#296374] bg-white px-4 py-2 text-sm font-bold text-[#296374] transition hover:bg-[#eef5f7]">Export SF1 Excel</a></div>
            <div class="overflow-x-auto rounded-lg border border-gray-200"><table class="w-full text-left text-[13px]"><thead class="bg-gray-100 text-gray-600"><tr><th class="p-3">No.</th><th class="p-3">Student</th><th class="p-3">LRN</th><th class="p-3">Sex</th></tr></thead><tbody class="divide-y divide-gray-200">
                @foreach(['Male', 'Female', 'Unspecified'] as $group)
                    @if($studentGroups->has($group))
                        <tr style="background:#e8f1f3;color:#245566"><th scope="rowgroup" colspan="4" class="px-3 py-2 text-xs font-bold uppercase tracking-wide">{{ $group === 'Unspecified' ? 'Sex unspecified' : $group.' students' }} ({{ $studentGroups[$group]->count() }})</th></tr>
                        @foreach($studentGroups[$group] as $enrollment)
                            <tr><td class="p-3">{{ ++$studentNumber }}</td><td class="p-3 font-semibold">{{ $enrollment->student?->last_name }}, {{ $enrollment->student?->first_name }} {{ $enrollment->student?->middle_name }} {{ $enrollment->student?->suffix }}</td><td class="whitespace-nowrap p-3">{{ $enrollment->student?->lrn ?? '—' }}</td><td class="p-3">{{ ucfirst($enrollment->student?->sex ?? 'Unspecified') }}</td></tr>
                        @endforeach
                    @endif
                @endforeach
                @if($enrollments->isEmpty())<tr><td colspan="4" class="p-8 text-center text-gray-500">No students enrolled in this section yet.</td></tr>@endif
            </tbody></table></div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('sectionDetailsModal');
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';
    const close = document.getElementById('closeSectionDetails');
    close.focus();
    modal.addEventListener('click', event => { if (event.target === modal) close.click(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') close.click(); });
});
</script>
@endif

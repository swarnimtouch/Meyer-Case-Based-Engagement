@extends('layouts.admin')
@section('title', 'Users & Responses')
@section('page-title', 'Users & Responses')
@section('page-subtitle', 'Doctor details with submitted questions and responses')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div>
            <h2><i class="fa-solid fa-user-doctor" style="color:var(--brand-red);margin-right:7px"></i>Registered Doctors</h2>
            <div class="hint">One doctor per row with all submitted answers</div>
        </div>
        <div class="doctors-toolbar" style="display:flex;gap:9px;flex-wrap:wrap;align-items:center">
            <form class="search" method="GET" action="{{ route('admin.doctors.index') }}">
                <select name="case" id="doctorCaseFilter" aria-label="Filter by case" onchange="this.form.submit()">
                    <option value="">All Cases</option>
                    @foreach($cases as $case)
                        <option value="{{ $case->case_number }}" @selected(($caseFilter ?? null) === $case->case_number)>Case {{ $case->case_number }}</option>
                    @endforeach
                </select>
                @if($caseFilter ?? null)
                    <a class="button secondary" href="{{ route('admin.doctors.index') }}"><i class="fa-solid fa-rotate-left" style="margin-right:5px"></i>Reset</a>
                @endif
            </form>
            <a class="button" href="{{ route('admin.responses.export') }}"><i class="fa-solid fa-file-excel" style="margin-right:6px"></i>Export Excel</a>
        </div>
    </div>

    <div class="table-wrap">
        <table id="doctorsTable" class="display responsive" style="width:100%">
            <thead>
                <tr>
                    <th>Doctor Name</th>
                    <th>Specialty</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>State</th>
                    <th>City</th>
                    <th>Case</th>
                    <th>Responses</th>
                    <th>Registered At</th>
                    <th>Last Login At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($doctors as $doctor)
                @php($caseLabel = $doctor->caseLabel())
                <tr>
                    <td><strong>{{ $doctor->name }}</strong></td>
                    <td>{{ $doctor->degree }}</td>
                    <td>{{ $doctor->email }}</td>
                    <td>{{ $doctor->mobile_number }}</td>
                    <td>{{ $doctor->state }}</td>
                    <td>{{ $doctor->city }}</td>
                    <td style="white-space:nowrap"><span class="badge {{ $caseLabel === 'Not selected' ? 'neutral' : 'active' }}">{{ $caseLabel }}</span></td>
                    <td>
                        @if($doctor->responses_count)
                            <button type="button" class="button small secondary response-toggle" aria-expanded="false" aria-controls="responses-{{ $doctor->id }}" data-doctor-name="{{ $doctor->name }}" data-case-label="{{ $caseLabel }}" data-count="{{ $doctor->responses_count }}">
                                <i class="fa-solid fa-eye" style="margin-right:5px"></i>View Responses ({{ $doctor->responses_count }})
                            </button>
                        @else
                            <span class="muted">No responses</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap">{{ $doctor->created_at->copy()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</td>
                    <td style="white-space:nowrap">
                        @if($doctor->last_login_at)
                            {{ $doctor->last_login_at->copy()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST
                        @else
                            <span class="muted">Not logged in yet</span>
                        @endif
                    </td>
                    <td>
                        <form class="delete-form" method="POST" action="{{ route('admin.doctors.destroy', $doctor) }}" data-title="Delete {{ $doctor->name }}?" data-message="The doctor and every submitted response will be permanently deleted.">
                            @csrf @method('DELETE')
                            <button class="button small danger" type="submit"><i class="fa-solid fa-trash" style="margin-right:5px"></i>Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="dt-ssr-summary hint">Showing {{ $doctors->count() ? 1 : 0 }} to {{ $doctors->count() }} of {{ $doctors->count() }} doctors</div>
    </div>
</section>

<div id="doctorResponsesStorage" hidden>
    @foreach($doctors as $doctor)
        @if($doctor->responses_count)
            @php($caseLabel = $doctor->caseLabel())
            <div id="responses-{{ $doctor->id }}" class="responses-detail" hidden>
                <div class="response-panel">
                    <div class="response-panel-title">{{ $doctor->name }}: Questions and Answers ({{ $caseLabel }})</div>
                    <table class="response-table">
                        <thead><tr><th style="width:45px">#</th><th style="width:82px">Case</th><th>Question</th><th>Answer</th><th style="width:110px">Result</th></tr></thead>
                        <tbody>
                            @foreach($doctor->responses->sortBy(fn ($r) => $r->question?->sort_order ?? 999) as $response)
                                @php($isMcq = in_array($response->question?->answer_type, ['radio', 'checkbox'], true) || !is_null($response->is_correct))
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge neutral">Case {{ $response->case_number ?? $response->question?->case_number ?? 1 }}</span></td>
                                    <td>
                                        @if($response->question?->question_title)
                                            <div style="font-size:11px;font-weight:700;color:var(--brand-red);margin-bottom:2px">{{ $response->question->question_title }}</div>
                                        @endif
                                        {{ $response->question?->question_text ?? 'Deleted question' }}
                                    </td>
                                    <td>
                                        <div>{{ implode(', ', $response->answer) }}</div>
                                        @if($isMcq && $response->is_correct === false && !empty($response->question?->correct_answer))
                                            <div class="response-correct-hint"><strong>Correct Answer:</strong> {{ implode(', ', $response->question->correct_answer) }}</div>
                                        @endif
                                    </td>
                                    <td style="white-space:nowrap">
                                        @if($response->is_correct === true)
                                            <span class="badge correct"><i class="fa-solid fa-check" style="margin-right:4px"></i>Correct</span>
                                        @elseif($response->is_correct === false)
                                            <span class="badge incorrect"><i class="fa-solid fa-xmark" style="margin-right:4px"></i>Incorrect</span>
                                        @else
                                            <span class="badge neutral">Subjective</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endforeach
</div>

<div class="success-banner" id="doctorQaModal" role="dialog" aria-modal="true" aria-labelledby="qaModalTitle">
    <div class="qa-modal">
        <div class="qa-modal-header">
            <div class="qa-doc-meta">
                <h3 id="qaModalTitle">Doctor Responses</h3>
                <p id="qaModalSubtitle"></p>
            </div>
            <button type="button" class="qa-close-icon" id="qaModalCloseTop" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="qa-modal-body" id="qaModalBody"></div>
        <div class="qa-modal-footer">
            <button type="button" class="button secondary" id="qaModalCloseBottom">Close</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<style>
    .response-panel{padding:4px 0;overflow-x:auto}.response-panel-title{display:none}.response-table{width:100%;border-collapse:collapse}.response-table th{background:#fff2f3}.response-table td{vertical-align:top;line-height:1.5}.response-correct-hint{margin-top:6px;padding:5px 8px;border-radius:6px;background:#eefaf3;border:1px solid #bce4cb;color:#15754e;font-size:12px;line-height:1.4}@media(max-width:600px){.doctors-toolbar{width:100%}.doctors-toolbar .button{flex:0 0 auto}}
</style>
<script>
$(function () {
    $('#doctorsTable').DataTable({
        responsive: true,
        pageLength: 10,
        order: [],
        language: {
            emptyTable: 'No doctors found.',
            search: 'Search:',
            searchPlaceholder: 'Search doctors...'
        },
        columnDefs: [
            { responsivePriority: 1, targets: 0 },
            { responsivePriority: 2, targets: 6 },
            { responsivePriority: 3, targets: 7, orderable: false, searchable: false },
            { responsivePriority: 4, targets: 10, orderable: false, searchable: false },
            { responsivePriority: 5, targets: 1 },
            { responsivePriority: 6, targets: 3 },
            { responsivePriority: 7, targets: 2 },
            { responsivePriority: 8, targets: 4 },
            { responsivePriority: 9, targets: 5 },
            { responsivePriority: 10, targets: 8 },
            { responsivePriority: 11, targets: 9 }
        ]
    });

    const modal = document.getElementById('doctorQaModal');
    const modalTitle = document.getElementById('qaModalTitle');
    const modalSubtitle = document.getElementById('qaModalSubtitle');
    const modalBody = document.getElementById('qaModalBody');

    function closeQaModal() {
        modal.classList.remove('visible');
    }

    $(document).on('click', '.response-toggle', function () {
        const targetId = this.getAttribute('aria-controls');
        const source = document.getElementById(targetId);
        if (!source) return;

        modalTitle.textContent = (this.dataset.doctorName || 'Doctor') + ' — Responses';
        modalSubtitle.textContent = (this.dataset.caseLabel || '') + ' • ' + (this.dataset.count || '0') + ' response(s)';
        modalBody.innerHTML = source.innerHTML;
        modal.classList.add('visible');
    });

    document.getElementById('qaModalCloseTop').addEventListener('click', closeQaModal);
    document.getElementById('qaModalCloseBottom').addEventListener('click', closeQaModal);
    modal.addEventListener('click', event => {
        if (event.target === modal) closeQaModal();
    });
});
</script>
@endpush

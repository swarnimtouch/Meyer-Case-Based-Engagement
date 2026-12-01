@extends('layouts.admin')
@section('title', 'Questions & Answers')
@section('page-title', 'Questions & Answers')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Dynamic questions</h2>
                <div class="hint">Only active questions are shown to doctors for their selected case.</div>
            </div>
            <div style="display:flex;gap:9px;flex-wrap:wrap;align-items:center">
                <form class="search" method="GET" action="{{ route('admin.questions.index') }}">
                    <select name="case" id="questionCaseFilter" aria-label="Filter by case" onchange="this.form.submit()">
                        <option value="">All Cases</option>
                        @foreach($cases as $case)
                            <option value="{{ $case->case_number }}" @selected(($caseFilter ?? null) === $case->case_number)>Case {{ $case->case_number }}</option>
                        @endforeach
                    </select>
                </form>
                <a class="button" href="{{ route('admin.questions.create') }}">+ Add Question</a>
            </div>
        </div>
        <div class="table-wrap">
            <table id="questionsTable" class="display responsive" style="width:100%">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Case</th>
                        <th>Question</th>
                        <th>Type</th>
                        <th>Correct Answer</th>
                        <th>Responses</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($questions as $question)
                    <tr>
                        <td>{{ $question->sort_order }}</td>
                        <td style="white-space:nowrap"><span class="badge neutral">Case {{ $question->case_number ?? 1 }}</span></td>
                        <td>
                            @if($question->question_title)
                                <div style="font-size:11px;font-weight:700;color:var(--brand-red);margin-bottom:2px">{{ $question->question_title }}</div>
                            @endif
                            <strong>{{ $question->question_text }}</strong>
                            @if($question->correct_answer_description)
                                <br><span class="muted">{{ \Illuminate\Support\Str::limit($question->correct_answer_description, 80) }}</span>
                            @endif
                        </td>
                        <td>{{ ucfirst($question->answer_type) }}</td>
                        <td>{{ implode(', ', $question->correct_answer ?? []) ?: 'Not set' }}</td>
                        <td>{{ $question->responses_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.questions.toggle', $question) }}">
                                @csrf @method('PATCH')
                                <label class="status-switch" title="Toggle question status">
                                    <input type="checkbox" @checked($question->status === 'active') onchange="this.form.submit()">
                                    <span class="switch-track"></span>
                                    <span class="switch-label">{{ ucfirst($question->status) }}</span>
                                </label>
                            </form>
                        </td>
                        <td style="white-space:nowrap">
                            <a class="button small secondary" href="{{ route('admin.questions.edit', $question) }}"><i class="fa-solid fa-pen" style="margin-right:5px"></i>Edit</a>
                            <form class="delete-form" style="display:inline" method="POST" action="{{ route('admin.questions.destroy', $question) }}" data-title="Delete this question?" data-message="The question and every doctor response linked to it will be permanently deleted.">
                                @csrf @method('DELETE')
                                <button class="button small danger"><i class="fa-solid fa-trash" style="margin-right:5px"></i>Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="dt-ssr-summary hint">Showing {{ $questions->count() ? 1 : 0 }} to {{ $questions->count() }} of {{ $questions->count() }} questions</div>
        </div>
    </section>
@endsection

@push('scripts')
<style>.status-switch{display:inline-flex;align-items:center;gap:7px;cursor:pointer;user-select:none}.status-switch input{position:absolute;opacity:0;pointer-events:none}.switch-track{position:relative;width:38px;height:21px;border-radius:30px;background:#c8ced4;transition:.2s}.switch-track:after{content:"";position:absolute;top:3px;left:3px;width:15px;height:15px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:.2s}.status-switch input:checked+.switch-track{background:var(--success-color)}.status-switch input:checked+.switch-track:after{transform:translateX(17px)}.switch-label{font-size:10px;font-weight:700;color:var(--text-muted)}</style>
<script>
$(function () {
    $('#questionsTable').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[1, 'asc'], [0, 'asc']],
        language: {
            emptyTable: 'No questions yet. Create the first dynamic question.',
            search: 'Filter:',
            searchPlaceholder: 'Search questions...'
        },
        columnDefs: [
            { responsivePriority: 1, targets: 2 },
            { responsivePriority: 2, targets: 1 },
            { responsivePriority: 3, targets: 6, orderable: false },
            { responsivePriority: 4, targets: 7, orderable: false, searchable: false },
            { responsivePriority: 5, targets: 0 },
            { responsivePriority: 6, targets: 3 },
            { responsivePriority: 7, targets: 5 },
            { responsivePriority: 8, targets: 4 }
        ]
    });
});
</script>
@endpush

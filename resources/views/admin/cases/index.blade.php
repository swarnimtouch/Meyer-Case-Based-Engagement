@extends('layouts.admin')
@section('title', 'Case Studies')
@section('page-title', 'Case Studies')
@section('page-subtitle', 'Manage dynamic clinical cases, slides, instructions, and moderator briefs')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Dynamic case studies</h2>
                <div class="hint">Main Admin only: add or update Case 1, Case 2, Case 3, and beyond.</div>
            </div>
            <a class="button" href="{{ route('admin.cases.create') }}">+ Add Case</a>
        </div>
        <div class="table-wrap">
            <table id="casesTable" class="display responsive" style="width:100%">
                <thead>
                    <tr>
                        <th>Case</th>
                        <th>Title</th>
                        <th>Slides</th>
                        <th>Questions</th>
                        <th>Responses</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($cases as $case)
                    <tr>
                        <td style="white-space:nowrap"><span class="badge neutral">Case {{ $case->case_number }}</span></td>
                        <td>
                            <strong>{{ $case->title }}</strong>
                            @if($case->clinical_focus)
                                <br><span class="muted">{{ \Illuminate\Support\Str::limit($case->clinical_focus, 95) }}</span>
                            @endif
                        </td>
                        <td>{{ count($case->slides ?? []) }}</td>
                        <td>{{ $case->questions_count }}</td>
                        <td>{{ $case->responses_count }}</td>
                        <td>
                            @if($case->status === 'coming_soon')
                                <span class="badge neutral">Coming Soon</span>
                            @else
                                <form method="POST" action="{{ route('admin.cases.toggle', $case) }}">
                                    @csrf @method('PATCH')
                                    <label class="status-switch" title="Toggle case status">
                                        <input type="checkbox" @checked($case->status === 'active') onchange="this.form.submit()">
                                        <span class="switch-track"></span>
                                        <span class="switch-label">{{ ucfirst($case->status) }}</span>
                                    </label>
                                </form>
                            @endif
                        </td>
                        <td style="white-space:nowrap">
                            <a class="button small secondary" href="{{ route('admin.cases.edit', $case) }}"><i class="fa-solid fa-pen" style="margin-right:5px"></i>Edit</a>
                            <form class="delete-form" style="display:inline" method="POST" action="{{ route('admin.cases.destroy', $case) }}" data-title="Delete Case {{ $case->case_number }}?" data-message="This removes the case study from the portal.">
                                @csrf @method('DELETE')
                                <button class="button small danger"><i class="fa-solid fa-trash" style="margin-right:5px"></i>Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="dt-ssr-summary hint">Showing {{ $cases->count() ? 1 : 0 }} to {{ $cases->count() }} of {{ $cases->count() }} cases</div>
        </div>
    </section>
@endsection

@push('scripts')
<style>.status-switch{display:inline-flex;align-items:center;gap:7px;cursor:pointer;user-select:none}.status-switch input{position:absolute;opacity:0;pointer-events:none}.switch-track{position:relative;width:38px;height:21px;border-radius:30px;background:#c8ced4;transition:.2s}.switch-track:after{content:"";position:absolute;top:3px;left:3px;width:15px;height:15px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:.2s}.status-switch input:checked+.switch-track{background:var(--success-color)}.status-switch input:checked+.switch-track:after{transform:translateX(17px)}.switch-label{font-size:10px;font-weight:700;color:var(--text-muted)}</style>
<script>
$(function () {
    $('#casesTable').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[0, 'asc']],
        language: {
            emptyTable: 'No case studies yet. Click + Add Case to create one.',
            search: 'Filter:',
            searchPlaceholder: 'Search cases...'
        },
        columnDefs: [
            { responsivePriority: 1, targets: 0 },
            { responsivePriority: 2, targets: 1 },
            { responsivePriority: 3, targets: 5, orderable: false },
            { responsivePriority: 4, targets: 6, orderable: false, searchable: false },
            { responsivePriority: 5, targets: 2 },
            { responsivePriority: 6, targets: 3 },
            { responsivePriority: 7, targets: 4 }
        ]
    });
});
</script>
@endpush

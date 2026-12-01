@extends('layouts.admin')
@section('title', 'Users & Responses')
@section('page-title', 'Users & Responses')
@section('page-subtitle', 'Doctor details with submitted questions and responses')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div><h2><i class="fa-solid fa-user-doctor" style="color:var(--brand-red);margin-right:7px"></i>Registered Doctors</h2><div class="hint">One doctor per row with all submitted answers</div></div>
        <div style="display:flex;gap:9px;flex-wrap:wrap"><form class="search"><input name="search" value="{{ $search }}" placeholder="Search doctor"><button class="button" type="submit">Search</button>@if($search !== '')<a class="button secondary" href="{{ route('admin.doctors.index') }}"><i class="fa-solid fa-rotate-left" style="margin-right:5px"></i>Reset</a>@endif</form><a class="button" href="{{ route('admin.responses.export') }}"><i class="fa-solid fa-file-excel" style="margin-right:6px"></i>Export Excel</a></div>
    </div>
    <div class="table-wrap">
        <table style="min-width:1280px">
            <thead><tr><th>Doctor Name</th><th>Specialty</th><th>Email</th><th>Phone Number</th><th>State</th><th>City</th><th>Case</th><th>Responses</th><th>Registered At</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($doctors as $doctor)
                @php($caseLabel = $doctor->caseLabel())
                <tr>
                    <td><strong>{{ $doctor->name }}</strong></td>
                    <td>{{ $doctor->degree }}</td>
                    <td>{{ $doctor->email }}</td>
                    <td>{{ $doctor->mobile_number }}</td>
                    <td>{{ $doctor->state }}</td>
                    <td>{{ $doctor->city }}</td>
                    <td style="white-space:nowrap"><span class="badge {{ $caseLabel === 'Not selected' ? 'neutral' : 'active' }}">{{ $caseLabel }}</span></td>
                    <td>@if($doctor->responses_count)<button type="button" class="button small secondary response-toggle" aria-expanded="false" aria-controls="responses-{{ $doctor->id }}" data-count="{{ $doctor->responses_count }}"><i class="fa-solid fa-eye" style="margin-right:5px"></i>View Responses ({{ $doctor->responses_count }})</button>@else<span class="muted">No responses</span>@endif</td>
                    <td style="white-space:nowrap">{{ $doctor->created_at->copy()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</td>
                    <td><form class="delete-form" method="POST" action="{{ route('admin.doctors.destroy', $doctor) }}" data-title="Delete {{ $doctor->name }}?" data-message="The doctor and every submitted response will be permanently deleted.">@csrf @method('DELETE')<button class="button small danger" type="submit"><i class="fa-solid fa-trash" style="margin-right:5px"></i>Delete</button></form></td>
                </tr>
                @if($doctor->responses_count)
                    <tr id="responses-{{ $doctor->id }}" class="responses-detail" hidden>
                        <td colspan="10">
                            <div class="response-panel">
                                <div class="response-panel-title">{{ $doctor->name }}: Questions and Answers ({{ $caseLabel }})</div>
                                <table class="response-table">
                                    <thead><tr><th style="width:55px">#</th><th style="width:90px">Case</th><th>Question</th><th>Answer</th></tr></thead>
                                    <tbody>@foreach($doctor->responses as $response)<tr><td>{{ $loop->iteration }}</td><td><span class="badge neutral">Case {{ $response->case_number ?? $response->question?->case_number ?? 1 }}</span></td><td>@if($response->question?->question_title)<div style="font-size:11px;font-weight:700;color:var(--brand-red);margin-bottom:2px">{{ $response->question->question_title }}</div>@endif{{ $response->question?->question_text ?? 'Deleted question' }}</td><td>{{ implode(', ', $response->answer) }}</td></tr>@endforeach</tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                @endif
            @empty
                <tr><td colspan="10" class="muted">No doctors found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:15px">
        <div class="hint">Showing {{ $doctors->firstItem() ?? 0 }} to {{ $doctors->lastItem() ?? 0 }} of {{ $doctors->total() }} doctors</div>
        <div class="pager" style="margin-top:0">
            @if($doctors->onFirstPage())<span>Previous</span>@else<a href="{{ $doctors->previousPageUrl() }}">Previous</a>@endif
            @foreach($doctors->getUrlRange(max(1,$doctors->currentPage()-2),min($doctors->lastPage(),$doctors->currentPage()+2)) as $page => $url)<a href="{{ $url }}" class="{{ $page === $doctors->currentPage() ? 'current' : '' }}">{{ $page }}</a>@endforeach
            @if($doctors->hasMorePages())<a href="{{ $doctors->nextPageUrl() }}">Next</a>@else<span>Next</span>@endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<style>.responses-detail>td{padding:0 11px 14px;background:#fff9f9}.response-panel{padding:14px;border:1px solid #f0d3d6;border-radius:10px;background:#fff}.response-panel-title{margin-bottom:10px;font-family:'Montserrat',sans-serif;font-size:12px;font-weight:700;color:var(--brand-red)}.response-table{min-width:720px}.response-table th{background:#fff2f3}.response-table td{vertical-align:top;line-height:1.5}.pager a.current{background:var(--brand-red);border-color:var(--brand-red);color:#fff}</style>
<script>
document.querySelectorAll('.response-toggle').forEach(button=>button.addEventListener('click',()=>{
    const detail=document.getElementById(button.getAttribute('aria-controls'));
    const opening=detail.hidden;
    detail.hidden=!opening;
    button.setAttribute('aria-expanded',opening?'true':'false');
    button.innerHTML=opening?'<i class="fa-solid fa-eye-slash" style="margin-right:5px"></i>Hide Responses':'<i class="fa-solid fa-eye" style="margin-right:5px"></i>View Responses ('+button.dataset.count+')';
}));
</script>
@endpush

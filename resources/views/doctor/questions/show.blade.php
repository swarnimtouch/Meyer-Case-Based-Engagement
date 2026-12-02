@extends('layouts.doctor')
@section('title', 'Clinical Case Assessment')

@push('styles')
<style>
    #qaStageWrap {
        display: flex;
        flex-direction: column;
        flex: 1 0 auto;
        min-height: auto;
        overflow: visible;
    }
    #qaStageWrap[hidden] {
        display: none !important;
    }
</style>
@endpush

@section('content')
<div class="page-wrapper">
    <main class="register-card case-card">
        <header class="form-header">
            @if(!empty($otherCaseStudy))
                <a class="case-switch-btn case-switch-btn--top" href="{{ route('doctor.case.show', $otherCaseStudy->case_number) }}" data-case-number="{{ $otherCaseStudy->case_number }}" data-case-label="Case Study {{ $otherCaseStudy->case_number }}">
                    <span>View Case Study {{ $otherCaseStudy->case_number }}</span>
                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                </a>
            @endif
            @include('doctor.partials.top-logos')
            <div class="header-title-group"><h1>Case {{ $caseNumber ?? 1 }} &mdash; Clinical Case Study</h1><p>Share your diagnostic &amp; nutritional approach</p></div>
        </header>

        @include('doctor.partials.assessment-runner', ['hiddenInitially' => false])
    </main>
</div>

@include('doctor.partials.thank-you-modal')
@endsection

@push('scripts')
@include('doctor.partials.assessment-js')
@endpush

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

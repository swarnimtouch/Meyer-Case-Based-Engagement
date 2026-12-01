@extends('layouts.doctor')
@section('title', 'Clinical Case Assessment')

@section('content')
<div class="page-wrapper">
    <main class="register-card case-card">
        <header class="form-header">
            <div class="logo-box"><img src="{{ asset('meyer/logo.png') }}" alt="Meyer Vitabiotics" class="logo-img"></div>
            <div class="header-title-group"><h1>Clinical Case Study</h1><p>Share your diagnostic &amp; nutritional approach</p></div>
        </header>

        @if($question)
            @php($number = $answered + 1)
            <form id="caseStudyForm" method="POST" action="{{ route('doctor.questions.store', $question) }}" novalidate>
                @csrf
                <div class="case-body">
                    <div class="case-progress-wrap">
                        <div class="case-progress-meta"><span class="question-badge">Question {{ $number }} of {{ $total }}</span><span class="question-step-hint">Step {{ $number }}/{{ $total }}</span></div>
                        <div class="progress-track"><div class="progress-fill" style="width:{{ $total ? ($number / $total) * 100 : 100 }}%"></div></div>
                    </div>
                    <div class="question-box"><p class="question-text">{{ $question->question_text }}</p></div>
                    <div class="form-group case-answer-group">
                        <label>Your Clinical Response <span class="req">*</span></label>
                        @if($question->answer_type === 'text')
                            <input class="form-control case-answer-control" name="answer" value="{{ old('answer') }}" placeholder="Type your response here..." autofocus>
                        @elseif($question->answer_type === 'textarea')
                            <textarea class="form-control case-textarea" name="answer" placeholder="Write your clinical observation, diagnosis, or management plan here..." autofocus>{{ old('answer') }}</textarea>
                        @elseif($question->answer_type === 'radio')
                            <div class="answer-options">@foreach($question->options as $option)<label class="answer-option"><input type="radio" name="answer" value="{{ $option }}" @checked(old('answer') === $option)><span>{{ $option }}</span></label>@endforeach</div>
                        @else
                            <div class="answer-options">@foreach($question->options as $option)<label class="answer-option"><input type="checkbox" name="answer[]" value="{{ $option }}" @checked(in_array($option, old('answer', [])))><span>{{ $option }}</span></label>@endforeach</div>
                        @endif
                        @error('answer')<div class="assessment-error">{{ $message }}</div>@enderror
                        @error('answer.*')<div class="assessment-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-footer">
                    <button type="submit" class="btn-submit"><span>Submit Answer</span><i class="fa-solid fa-arrow-right"></i></button>
                    <div class="footer-note"><i class="fa-solid fa-shield-heart"></i> Responses are reviewed by the Meyer Vitabiotics Medical Board.</div>
                </div>
            </form>
        @else
            <div class="empty-state"><p>Your assessment has been submitted.</p></div>
        @endif
    </main>
</div>

@if($isComplete)
    <div class="success-banner visible" role="dialog" aria-modal="true" aria-labelledby="complete-title">
        <div class="success-modal"><div class="success-icon"><i class="fa-solid fa-check"></i></div><h3 id="complete-title">Assessment Complete!</h3><p>Thank you, <strong>{{ $doctor->name }}</strong>. Your profile and all assessment responses have been submitted successfully.</p><a class="btn-close-modal" href="{{ route('doctors.create') }}">OK</a></div>
    </div>
@endif
@endsection

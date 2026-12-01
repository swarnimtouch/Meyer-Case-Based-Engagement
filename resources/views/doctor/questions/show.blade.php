@extends('layouts.doctor')
@section('title', 'Clinical Case Assessment')

@push('styles')
<style>
    .question-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(12.5px, 1.65dvh, 14.5px);
        color: var(--brand-red);
        margin-bottom: 4px;
        line-height: 1.3;
    }
    .moderator-brief-shell {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1;
        min-height: 0;
        padding-top: clamp(8px, 1.4dvh, 14px);
        overflow: hidden;
    }
    .moderator-brief-body {
        display: flex;
        flex-direction: column;
        gap: clamp(8px, 1.3dvh, 14px);
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 8px;
    }
    .moderator-brief-head {
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex-shrink: 0;
    }
    .moderator-brief-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(13.5px, 1.85dvh, 16px);
        color: var(--brand-black);
        line-height: 1.3;
    }
    .moderator-brief-card {
        background: #fafbfc;
        border: 1px solid var(--border-color);
        border-left: 3.5px solid var(--brand-red);
        border-radius: 10px;
        padding: clamp(10px, 1.5dvh, 14px) clamp(12px, 1.8vw, 16px);
        font-size: clamp(11.5px, 1.5dvh, 13px);
        line-height: 1.5;
        color: #242933;
    }
    @media (min-width: 1200px) {
        .question-title {
            font-size: 16.5px;
            margin-bottom: 6px;
        }
        .moderator-brief-title {
            font-size: 18.5px;
        }
        .moderator-brief-card {
            padding: 15px 18px;
            font-size: 14.5px;
            line-height: 1.58;
        }
    }
    @media (min-width: 1600px) {
        .question-title {
            font-size: 18px;
        }
        .moderator-brief-title {
            font-size: 20px;
        }
        .moderator-brief-card {
            padding: 17px 20px;
            font-size: 15.5px;
            line-height: 1.62;
        }
    }
    @media (max-height: 760px) and (min-width: 601px) {
        .moderator-brief-card {
            padding: 9px 13px;
            font-size: 12px;
            line-height: 1.42;
        }
    }
    @media (max-width: 600px) {
        .moderator-brief-card {
            padding: 8px 10px;
            font-size: 11px;
            line-height: 1.36;
        }
        .moderator-brief-title {
            font-size: 13px;
        }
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

        @if($question)
            @php($number = $answered + 1)
            <form id="caseStudyForm" method="POST" action="{{ route('doctor.questions.store', $question) }}" novalidate>
                @csrf
                <div class="case-body">
                    <div class="case-progress-wrap">
                        <div class="case-progress-meta"><span class="question-badge">Question {{ $number }} of {{ $total }}</span><span class="question-step-hint">Step {{ $number }}/{{ $total }}</span></div>
                        <div class="progress-track"><div class="progress-fill" style="width:{{ $total ? ($number / $total) * 100 : 100 }}%"></div></div>
                    </div>
                    <div class="question-box">
                        @if($question->question_title)
                            <div class="question-title">{{ $question->question_title }}</div>
                        @endif
                        <p class="question-text">{{ $question->question_text }}</p>
                    </div>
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
                    @include('doctor.partials.bottom-logo')
                </div>
            </form>
        @elseif($isComplete && !empty($caseStudy?->moderator_brief))
            @php($briefParagraphs = collect(preg_split('/\r\n|\r|\n/', (string) $caseStudy->moderator_brief))->map(fn ($line) => trim($line))->filter())
            <div class="moderator-brief-shell">
                <div class="moderator-brief-body">
                    <div class="moderator-brief-head">
                        <div><span class="question-badge">MODERATOR BRIEF</span></div>
                        <h2 class="moderator-brief-title">CASE {{ $caseStudy->case_number }}: {{ $caseStudy->title }}</h2>
                    </div>
                    @foreach($briefParagraphs as $briefParagraph)
                        <div class="moderator-brief-card">{{ $briefParagraph }}</div>
                    @endforeach
                </div>
                <div class="form-footer">
                    <button type="button" class="btn-submit" id="openThankYouBtn"><span>Complete Assessment</span><i class="fa-solid fa-check"></i></button>
                    @include('doctor.partials.bottom-logo')
                </div>
            </div>
        @elseif($isComplete)
            <div class="empty-state"><p>Your assessment has been submitted.</p></div>
            @include('doctor.partials.bottom-logo')
        @elseif($total === 0)
            <div class="empty-state">
                <div>
                    <p style="margin-bottom:14px">No active questions are available for Case {{ $caseNumber ?? 1 }} yet.</p>
                    <a class="btn-close-modal" href="{{ route('doctor.cases') }}">Back to Cases</a>
                </div>
            </div>
            @include('doctor.partials.bottom-logo')
        @else
            <div class="empty-state"><p>Your assessment has been submitted.</p></div>
            @include('doctor.partials.bottom-logo')
        @endif
    </main>
</div>

@if($isComplete)
    @php($displayDoctorName = str_starts_with(strtolower(trim($doctor->name)), 'dr.') ? trim($doctor->name) : 'Dr. ' . trim($doctor->name))
    <div class="success-banner {{ empty($caseStudy?->moderator_brief) ? 'visible' : '' }}" id="thankYouBanner" role="dialog" aria-modal="true" aria-labelledby="complete-title">
        <div class="success-modal">
            <div class="success-icon"><i class="fa-solid fa-check"></i></div>
            <h3 id="complete-title">Thank You, {{ $displayDoctorName }}</h3>
            <p style="margin-bottom:10px">Thank you for completing the case-based questions and submitting your responses.</p>
            <p style="margin-bottom:10px">Your participation and valuable insights contribute to meaningful clinical learning and knowledge sharing.</p>
            <p>We appreciate your time and commitment.</p>
            <a class="btn-close-modal" href="{{ route('doctors.create') }}">OK</a>
        </div>
    </div>
@endif
@endsection

@if($isComplete)
@push('scripts')
<script>
document.getElementById('openThankYouBtn')?.addEventListener('click', function () {
    document.getElementById('thankYouBanner')?.classList.add('visible');
});
</script>
@endpush
@endif

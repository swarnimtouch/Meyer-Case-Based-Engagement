@extends('layouts.doctor')
@section('title', 'Case ' . $caseStudy->case_number . ': Clinical Case Study')

@push('styles')
<style>
    .register-card.case-card.case-brief-card {
        width: 100%;
        max-width: min(1060px, 92vw);
        min-height: min(760px, 92dvh);
        height: auto;
        max-height: none;
        padding: clamp(10px, 1.8dvh, 22px) clamp(16px, 3.2vw, 38px);
        overflow: visible;
    }
    .case-brief-card .form-header {
        gap: clamp(3px, 0.5dvh, 6px);
        padding-bottom: clamp(6px, 1dvh, 10px);
    }
    .case-brief-card .logo-img {
        height: clamp(34px, 4.8dvh, 48px);
    }
    .case-brief-card .header-title-group h1 {
        font-size: clamp(13.5px, 1.95dvh, 17.5px);
        line-height: 1.25;
    }
    .case-brief-shell {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1 0 auto;
        min-height: auto;
        padding-top: clamp(6px, 1.1dvh, 12px);
        overflow: visible;
    }
    .case-brief-card .case-brief-shell .case-body {
        display: flex;
        flex-direction: column;
        flex: 0 0 auto;
        min-height: auto;
        overflow: visible;
        padding-right: 0;
        gap: clamp(6px, 1.1dvh, 10px);
    }
    .case-slides-viewport {
        flex: 0 0 auto;
        min-height: auto;
        display: flex;
        flex-direction: column;
        overflow: visible;
    }
    .case-slide {
        display: none;
        flex-direction: column;
        gap: clamp(6px, 1.1dvh, 10px);
        flex: 0 0 auto;
        min-height: auto;
        overflow: visible;
        padding-right: 0;
    }
    .case-slide.is-active {
        display: flex;
    }
    .case-section-heading {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(13px, 1.75dvh, 15.5px);
        color: var(--brand-black);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .case-section-heading i {
        color: var(--brand-red);
        font-size: clamp(12.5px, 1.65dvh, 14.5px);
    }
    .case-section-woman-icon {
        width: clamp(15px, 2dvh, 18px);
        height: clamp(15px, 2dvh, 18px);
        color: var(--brand-red);
        flex: 0 0 auto;
        display: block;
    }
    .clinical-focus-box {
        background: #fdf6f6;
        border-left: 3.5px solid var(--brand-red);
        border-top: 1px solid rgba(200, 30, 43, 0.14);
        border-right: 1px solid rgba(200, 30, 43, 0.14);
        border-bottom: 1px solid rgba(200, 30, 43, 0.14);
        border-radius: 9px;
        padding: clamp(7px, 1.1dvh, 11px) clamp(10px, 1.6vw, 14px);
        flex-shrink: 0;
    }
    .clinical-focus-box p {
        font-size: clamp(11.5px, 1.5dvh, 13px);
        line-height: 1.42;
        color: var(--brand-black);
    }
    .narrative-stack {
        display: flex;
        flex-direction: column;
        gap: clamp(6px, 1dvh, 10px);
    }
    .case-subheading {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: clamp(12.5px, 1.65dvh, 14.5px);
        color: var(--brand-black);
        margin-top: 2px;
    }
    @media (min-width: 769px) {
        .case-subheading {
            font-size: 15.5px;
        }
    }
    .narrative-card {
        background: #fafbfc;
        border: 1px solid var(--border-color);
        border-radius: 9px;
        padding: clamp(8px, 1.2dvh, 12px) clamp(10px, 1.6vw, 14px);
        font-size: clamp(11.5px, 1.52dvh, 13.2px);
        line-height: 1.48;
        color: #242933;
    }
    .clinical-table-wrap {
        border: 1px solid #d8e0ea;
        border-radius: 10px;
        overflow-x: auto;
        overflow-y: hidden;
        background: #fff;
        box-shadow: 0 1px 3px rgba(26, 26, 26, 0.03);
        flex-shrink: 0;
    }
    .clinical-table {
        width: 100%;
        border-collapse: collapse;
        font-size: clamp(11px, 1.42dvh, 12.8px);
    }
    .clinical-table thead th {
        background: #f5f7fa;
        color: var(--brand-black);
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: clamp(10px, 1.3dvh, 11.5px);
        text-transform: uppercase;
        letter-spacing: 0.4px;
        text-align: left;
        padding: clamp(6px, 0.95dvh, 9px) clamp(12px, 1.6vw, 16px);
        border-bottom: 1.5px solid #dbe2ec;
    }
    .clinical-table thead th:not(:last-child),
    .clinical-table tbody td:not(:last-child) {
        border-right: 1px solid #e2e7ef;
    }
    .clinical-table tbody td {
        text-align: left;
        padding: clamp(5.5px, 0.85dvh, 8.5px) clamp(12px, 1.6vw, 16px);
        border-bottom: 1px solid #e9edf3;
        color: #262b35;
        line-height: 1.35;
    }
    .clinical-table tbody tr:last-child td {
        border-bottom: none;
    }
    .clinical-table tbody tr:nth-child(even) {
        background: #fafbfd;
    }
    .clinical-table tbody td.val-cell {
        font-weight: 700;
        color: var(--brand-black);
        white-space: nowrap;
    }
    .clinical-table--multi tbody td.val-cell {
        white-space: normal;
        font-weight: 600;
    }
    .clinical-note-pill {
        background: #f6f8fb;
        border: 1px solid #e1e6ee;
        border-left: 3px solid var(--brand-red);
        border-radius: 8px;
        padding: clamp(7px, 1dvh, 10px) clamp(10px, 1.5vw, 13px);
        font-size: clamp(11.5px, 1.48dvh, 12.8px);
        line-height: 1.42;
        color: #2b313d;
        flex-shrink: 0;
    }
    .cycle-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: clamp(6px, 1dvh, 10px);
    }
    .cycle-info-item {
        background: #fafbfc;
        border: 1px solid var(--border-color);
        border-radius: 9px;
        padding: clamp(8px, 1.2dvh, 12px) clamp(10px, 1.4vw, 14px);
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: clamp(11.5px, 1.48dvh, 12.8px);
        line-height: 1.42;
        color: #232832;
    }
    .cycle-info-item i {
        color: var(--brand-red);
        font-size: 11px;
        margin-top: 4px;
        flex-shrink: 0;
    }
    .case-brief-card .form-footer {
        margin-top: clamp(4px, 0.8dvh, 8px);
        padding-top: clamp(6px, 0.9dvh, 8px);
        border-top: 1px solid #f0f2f5;
    }
    .case-brief-card .btn-action-row .btn-submit {
        flex: 1;
    }
    .case-brief-card .btn-submit {
        text-decoration: none;
    }
    .case-brief-card .btn-prev {
        text-decoration: none;
    }
    .case-brief-card .btn-prev[hidden] {
        display: none !important;
    }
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

    /* Participant Instructions Modal Popup */
    .instructions-modal {
        background: var(--white);
        max-width: 540px;
        width: 100%;
        border-radius: 16px;
        padding: clamp(18px, 3dvh, 26px) clamp(18px, 3vw, 28px);
        border-top: 5px solid var(--brand-red);
        box-shadow: 0 24px 54px rgba(0, 0, 0, 0.24);
        animation: popIn 0.22s ease-out;
        text-align: left;
    }
    .instructions-modal-head {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1.5px solid #f0f2f5;
    }
    .instructions-modal-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--brand-red-light);
        color: var(--brand-red);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .instructions-modal-head h3 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(16px, 2.2dvh, 18.5px);
        color: var(--brand-black);
        margin: 0;
    }
    .instructions-modal-body {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }
    .instructions-modal-body p {
        font-size: clamp(12.5px, 1.6dvh, 13.5px);
        line-height: 1.55;
        color: #262b35;
        margin: 0;
        text-align: left;
    }
    .instructions-modal-disclaimer {
        background: #f8f9fb;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: clamp(11px, 1.4dvh, 12px) !important;
        color: var(--text-muted) !important;
        font-style: italic;
        line-height: 1.45 !important;
    }
    .instructions-modal-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }
    .instructions-modal-actions form {
        flex: 1 1 100%;
        width: 100%;
        min-width: 0;
        margin: 0;
    }
    .instructions-modal-actions .btn-submit {
        flex: 1;
        width: 100%;
        min-width: 0;
        text-decoration: none;
        white-space: nowrap;
    }

    @media (min-width: 769px) {
        .register-card.case-card.case-brief-card {
            width: min(1080px, 92vw);
            max-width: min(1080px, 92vw);
            min-height: min(800px, 93dvh);
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 22px 38px;
        }
        .case-brief-card .logo-img {
            height: 52px;
        }
        .case-brief-card .header-title-group h1 {
            font-size: 19.5px;
        }
        .case-section-heading {
            font-size: 17px;
        }
        .case-section-heading i {
            font-size: 16px;
        }
        .clinical-focus-box {
            padding: 11px 16px;
        }
        .clinical-focus-box p {
            font-size: 14.5px;
            line-height: 1.48;
        }
        .narrative-card {
            padding: 12px 16px;
            font-size: 14.5px;
            line-height: 1.52;
        }
        .clinical-table {
            font-size: 14.5px;
        }
        .clinical-table thead th {
            font-size: 13px;
            padding: 8px 16px;
        }
        .clinical-table tbody td {
            padding: 6.5px 16px;
            line-height: 1.36;
        }
        .clinical-note-pill {
            padding: 10px 16px;
            font-size: 14.2px;
            line-height: 1.48;
        }
        .cycle-info-item {
            padding: 12px 16px;
            font-size: 14.5px;
            line-height: 1.48;
        }
        .cycle-info-item i {
            font-size: 13px;
            margin-top: 4px;
        }
        .instructions-modal {
            max-width: 640px;
            padding: 28px 32px;
        }
        .instructions-modal-head h3 {
            font-size: 21px;
        }
        .instructions-modal-body p {
            font-size: 15px;
            line-height: 1.6;
        }
        .instructions-modal-disclaimer {
            font-size: 13.5px !important;
        }
    }

    @media (min-width: 1600px) and (min-height: 900px) {
        .register-card.case-card.case-brief-card {
            width: min(1160px, 86vw);
            max-width: min(1160px, 86vw);
            min-height: min(860px, 91dvh);
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 26px 46px;
        }
        .case-brief-card .header-title-group h1 {
            font-size: 22px;
        }
        .case-section-heading {
            font-size: 19px;
        }
        .clinical-focus-box p,
        .narrative-card,
        .clinical-table,
        .clinical-note-pill,
        .cycle-info-item {
            font-size: 15.5px;
        }
        .clinical-table thead th {
            font-size: 14px;
        }
        .instructions-modal {
            max-width: 680px;
        }
        .instructions-modal-head h3 {
            font-size: 22.5px;
        }
        .instructions-modal-body p {
            font-size: 16px;
        }
        .instructions-modal-disclaimer {
            font-size: 14px !important;
        }
    }

    @media (max-height: 760px) and (min-width: 769px) {
        .register-card.case-card.case-brief-card {
            width: min(1080px, 92vw);
            max-width: min(1080px, 92vw);
            min-height: min(760px, 94dvh);
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 18px 34px;
        }
        .clinical-table tbody td {
            padding: 5.5px 14px;
        }
        .narrative-card {
            padding: 10px 14px;
            line-height: 1.46;
        }
    }

    @media (max-width: 600px) {
        .register-card.case-card.case-brief-card {
            width: 100%;
            min-height: 92dvh;
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 12px 13px;
        }
        .case-brief-card .logo-img {
            height: 32px;
        }
        .case-brief-card .header-title-group h1 {
            font-size: 13px;
        }
        .cycle-info-grid {
            grid-template-columns: 1fr;
            gap: 6px;
        }
        .cycle-info-item {
            padding: 7px 10px;
            font-size: 11px;
            line-height: 1.32;
        }
        .narrative-card {
            padding: 7px 10px;
            font-size: 11px;
            line-height: 1.36;
        }
        .clinical-table {
            font-size: 11px;
        }
        .clinical-table thead th {
            padding: 5px 9px;
            font-size: 10px;
        }
        .clinical-table tbody td {
            padding: 4px 9px;
            line-height: 1.22;
        }
        .case-brief-card .btn-action-row {
            flex-wrap: wrap;
        }
        .case-brief-card .btn-prev,
        .case-brief-card .btn-submit {
            height: 36px;
            font-size: 12px;
        }
        .case-brief-card .btn-action-row .btn-submit {
            min-width: 145px;
        }
    }
</style>
@endpush

@section('content')
@php($totalSlides = count($slides))
<div class="page-wrapper">
    <main class="register-card case-card case-brief-card">
        <header class="form-header" id="caseHeaderBox">
            @include('doctor.partials.top-logos')
            <div class="header-title-group">
                <h1 id="caseMainTitle">CASE {{ $caseStudy->case_number }}: {{ $caseStudy->title }}</h1>
                <p id="caseMainSubtitle" hidden>Share your diagnostic &amp; nutritional approach</p>
            </div>
        </header>

        <div class="case-brief-shell" id="caseSlidesStage">
            <div class="case-body">
                <div class="case-progress-wrap">
                    <div class="case-progress-meta">
                        <span class="question-badge" id="caseStepBadge">Case Review &bull; Part 1 of {{ $totalSlides }}</span>
                        <span class="question-step-hint" id="caseStepLabel">{{ $slides[0]['label'] ?? '' }}</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" id="caseProgressFill" style="width:{{ $totalSlides ? (1 / $totalSlides) * 100 : 100 }}%"></div>
                    </div>
                </div>

                <div class="case-slides-viewport">
                    @foreach($slides as $index => $slide)
                        <section class="case-slide {{ $index === 0 ? 'is-active' : '' }}" data-step="{{ $index + 1 }}" data-label="{{ $slide['label'] ?? '' }}">
                            @if(!empty($slide['focus_text']))
                                <div class="clinical-focus-box">
                                    <p><strong>Clinical focus:</strong> {{ $slide['focus_text'] }}</p>
                                </div>
                            @endif

                            @if(!empty($slide['heading']))
                                <h2 class="case-section-heading">
                                    @if(strtolower(trim($slide['heading'])) === 'patient profile')
                                        <svg class="case-section-woman-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                            <circle cx="12" cy="4.25" r="2.35" fill="currentColor"/>
                                            <path d="M9.25 7.25h5.5c.72 0 1.35.47 1.56 1.16l1.65 5.34a1.15 1.15 0 0 1-2.2.68l-1.16-3.76-.42 3.08 1.58 4.15h-2.43v3.7a1.13 1.13 0 0 1-2.26 0v-3.7H8.64l1.58-4.15-.42-3.08-1.16 3.76a1.15 1.15 0 0 1-2.2-.68l1.65-5.34c.21-.69.84-1.16 1.56-1.16Z" fill="currentColor"/>
                                        </svg>
                                    @else
                                        <i class="{{ $slide['icon'] ?? 'fa-solid fa-notes-medical' }}"></i>
                                    @endif
                                    <span>{{ $slide['heading'] }}</span>
                                </h2>
                            @endif

                            @if(!empty($slide['intro_text']))
                                <div class="clinical-note-pill">{{ $slide['intro_text'] }}</div>
                            @endif

                            @if(!empty($slide['table_rows']))
                                @php($headers = array_values($slide['table_headers'] ?? []))
                                @php($maxCols = max(count($headers), collect($slide['table_rows'])->map(fn ($r) => is_array($r) ? count($r) : 0)->max() ?? 0, 2))
                                @php($headers = $headers ?: ['Investigation', 'Result'])
                                <div class="clinical-table-wrap">
                                    <table class="clinical-table {{ $maxCols > 2 ? 'clinical-table--multi' : '' }}">
                                        <thead>
                                            <tr>
                                                @for($c = 0; $c < $maxCols; $c++)
                                                    <th>{{ $headers[$c] ?? '' }}</th>
                                                @endfor
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($slide['table_rows'] as $row)
                                                <tr>
                                                    @for($c = 0; $c < $maxCols; $c++)
                                                        <td class="{{ $c > 0 ? 'val-cell' : '' }}">{{ $row[$c] ?? '' }}</td>
                                                    @endfor
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if(!empty($slide['paragraphs']))
                                <div class="narrative-stack">
                                    @foreach($slide['paragraphs'] as $paragraph)
                                        @if(str_ends_with(trim($paragraph), ':') && mb_strlen(trim($paragraph)) <= 60)
                                            <h3 class="case-subheading">{{ $paragraph }}</h3>
                                        @else
                                            <div class="narrative-card">{{ $paragraph }}</div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            @if(!empty($slide['points']))
                                <div class="cycle-info-grid">
                                    @foreach($slide['points'] as $point)
                                        <div class="cycle-info-item">
                                            <i class="fa-solid fa-circle-check"></i>
                                            @if(str_contains($point, ':'))
                                                @php([$prefix, $rest] = explode(':', $point, 2))
                                                <span><strong>{{ $prefix }}:</strong>{{ $rest }}</span>
                                            @else
                                                <span>{{ $point }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if(!empty($slide['note_text']))
                                <div class="clinical-note-pill">{{ $slide['note_text'] }}</div>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>

            <div class="form-footer">
                <div class="btn-action-row">
                    <a href="{{ route('doctor.case.show', $caseStudy->case_number) }}" class="btn-prev btn-case-view" id="backToCasesBtn" hidden style="display:none">
                        <span>View Case {{ $caseStudy->case_number }}</span>
                    </a>
                    <button type="button" class="btn-prev" id="casePrevBtn" hidden style="display:none">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Previous</span>
                    </button>
                    <button type="button" class="btn-submit" id="caseNextBtn" @if($totalSlides <= 1) style="display:none !important" @endif>
                        <span>Next</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                    <button type="button" class="btn-submit" id="caseOpenInstructionsBtn" @if($totalSlides > 1) style="display:none !important" @endif>
                        <span>Proceed to Instructions</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
                @include('doctor.partials.bottom-logo', ['showCaseSwitch' => true])
            </div>
        </div>

        @include('doctor.partials.assessment-runner', ['hiddenInitially' => true, 'isComplete' => false])
    </main>
</div>

<div class="success-banner" id="instructionsPopup" role="dialog" aria-modal="true" aria-labelledby="instructions-title">
    <div class="instructions-modal">
        <div class="instructions-modal-head">
            <span class="instructions-modal-icon"><i class="fa-solid fa-clipboard-list"></i></span>
            <h3 id="instructions-title">Participant instructions</h3>
        </div>
        <div class="instructions-modal-body">
            @php($instructionParagraphs = collect(preg_split('/\r\n|\r|\n/', (string) ($caseStudy->participant_instructions ?: 'Review the complete case and answer all questions.')))->map(fn ($line) => trim($line))->filter())
            @foreach($instructionParagraphs as $para)
                <p>{{ $para }}</p>
            @endforeach
            @if($caseStudy->participant_disclaimer)
                <p class="instructions-modal-disclaimer">{{ $caseStudy->participant_disclaimer }}</p>
            @endif
        </div>
        <div class="instructions-modal-actions">
            @if(!empty($isCaseComplete))
                <form method="POST" action="{{ route('doctor.case.retake', $caseStudy->case_number) }}">
                    @csrf
                    <button type="submit" class="btn-submit" id="retakeAssessmentBtn">
                        <span>Retake Assessment</span>
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('doctor.questions') }}" class="btn-submit" id="startQuestionsBtn">
                    <span>Start Question</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            @endif
        </div>
    </div>
</div>

@include('doctor.partials.thank-you-modal', ['isComplete' => false])
@endsection

@push('scripts')
<script>
(() => {
    const slides = Array.from(document.querySelectorAll('.case-slide'));
    const totalSlides = slides.length;
    const badge = document.getElementById('caseStepBadge');
    const stepLabel = document.getElementById('caseStepLabel');
    const progressFill = document.getElementById('caseProgressFill');
    const prevBtn = document.getElementById('casePrevBtn');
    const backToCaseBtn = document.getElementById('backToCasesBtn');
    const qaBackToCaseBtn = document.getElementById('qaBackToCasesBtn');
    const nextBtn = document.getElementById('caseNextBtn');
    const openInstructionsBtn = document.getElementById('caseOpenInstructionsBtn');
    const instructionsPopup = document.getElementById('instructionsPopup');
    const startQuestionsBtn = document.getElementById('startQuestionsBtn');
    const caseSlidesStage = document.getElementById('caseSlidesStage');
    const qaStageWrap = document.getElementById('qaStageWrap');
    const caseMainTitle = document.getElementById('caseMainTitle');
    const caseMainSubtitle = document.getElementById('caseMainSubtitle');
    const initialCaseHeading = @json('CASE ' . $caseStudy->case_number . ': ' . $caseStudy->title);
    let currentIndex = 0;

    function renderSlide(index) {
        currentIndex = Math.max(0, Math.min(index, totalSlides - 1));
        const activeSlide = slides[currentIndex];
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === currentIndex));

        const stepNumber = currentIndex + 1;
        badge.innerHTML = `Case Review &bull; Part ${stepNumber} of ${totalSlides}`;
        stepLabel.textContent = activeSlide?.dataset.label || '';
        progressFill.style.width = `${totalSlides ? (stepNumber / totalSlides) * 100 : 100}%`;

        const isFirst = currentIndex === 0;
        const showPrev = currentIndex >= 2;
        const isLast = currentIndex === totalSlides - 1;

        if (backToCaseBtn) {
            backToCaseBtn.hidden = isFirst;
            backToCaseBtn.style.setProperty('display', isFirst ? 'none' : 'inline-flex', 'important');
        }
        prevBtn.hidden = !showPrev;
        prevBtn.style.setProperty('display', showPrev ? 'inline-flex' : 'none', 'important');
        nextBtn.style.setProperty('display', isLast ? 'none' : 'flex', 'important');
        openInstructionsBtn.style.setProperty('display', isLast ? 'flex' : 'none', 'important');
    }

    if (backToCaseBtn) {
        backToCaseBtn.addEventListener('click', event => {
            event.preventDefault();
            renderSlide(0);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
    if (qaBackToCaseBtn && caseSlidesStage) {
        qaBackToCaseBtn.addEventListener('click', event => {
            event.preventDefault();
            if (qaStageWrap) {
                qaStageWrap.hidden = true;
                qaStageWrap.style.display = 'none';
            }
            if (caseMainTitle) {
                caseMainTitle.textContent = initialCaseHeading;
            }
            if (caseMainSubtitle) {
                caseMainSubtitle.hidden = true;
            }
            caseSlidesStage.hidden = false;
            caseSlidesStage.style.display = 'flex';
            renderSlide(0);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
    prevBtn.addEventListener('click', () => {
        renderSlide(currentIndex - 1);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    nextBtn.addEventListener('click', () => {
        renderSlide(currentIndex + 1);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    openInstructionsBtn.addEventListener('click', () => {
        instructionsPopup.classList.add('visible');
    });

    if (startQuestionsBtn) {
        startQuestionsBtn.addEventListener('click', event => {
            event.preventDefault();
            instructionsPopup.classList.remove('visible');
            if (caseSlidesStage) {
                caseSlidesStage.hidden = true;
                caseSlidesStage.style.display = 'none';
            }
            if (caseMainTitle) {
                caseMainTitle.innerHTML = 'Case {{ $caseStudy->case_number }} &mdash; Clinical Case Study';
            }
            if (caseMainSubtitle) {
                caseMainSubtitle.hidden = false;
            }
            if (qaStageWrap) {
                qaStageWrap.hidden = false;
                qaStageWrap.style.display = 'flex';
            }
            window.scrollTo(0, 0);
            const firstInput = qaStageWrap?.querySelector('input, textarea');
            if (firstInput) firstInput.focus({ preventScroll: true });
        });
    }

    renderSlide(0);
})();
</script>
@include('doctor.partials.assessment-js')
@endpush

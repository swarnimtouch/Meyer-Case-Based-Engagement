@extends('layouts.doctor')
@section('title', 'Select Clinical Case')

@push('styles')
<style>
    .register-card.case-card.case-select-card {
        width: 100%;
        max-width: {{ $cases->count() >= 3 ? '980px' : '820px' }};
        min-height: min(640px, 90dvh);
        height: auto;
        max-height: none;
        overflow: visible;
    }
    .case-select-card .logo-img {
        height: clamp(44px, 6.2dvh, 58px);
    }
    .case-select-body {
        display: flex;
        flex-direction: column;
        gap: clamp(10px, 1.8dvh, 16px);
        flex: 1 0 auto;
        min-height: auto;
        padding-top: clamp(12px, 2dvh, 18px);
        padding-right: 0;
        overflow: visible;
    }
    .case-select-body .card-bottom-brand {
        margin-top: auto;
    }
    .case-grid {
        display: grid;
        grid-template-columns: {{ $cases->count() >= 3 ? 'repeat(auto-fit, minmax(240px, 1fr))' : 'repeat(2, minmax(0, 1fr))' }};
        gap: clamp(10px, 1.8vw, 18px);
    }
    .case-choice-card {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: clamp(8px, 1.4dvh, 12px);
        padding: clamp(14px, 2.2dvh, 22px) clamp(14px, 2vw, 20px);
        border-radius: 14px;
        border: 1.5px solid var(--border-color);
        background: #fafbfc;
        transition: transform 0.18s ease, border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }
    .case-choice-card.is-active {
        background: #fff;
        border-color: rgba(200, 30, 43, 0.35);
        box-shadow: 0 8px 22px rgba(200, 30, 43, 0.08);
    }
    .case-choice-card.is-active:has(a.case-card-link:hover) {
        border-color: var(--brand-red);
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(200, 30, 43, 0.14);
    }
    .case-choice-card.is-active:has(a.case-card-link:focus-visible) {
        outline: 2px solid var(--brand-red);
        outline-offset: 2px;
    }
    .case-choice-card.is-disabled {
        background: #f4f6f8;
        border-style: dashed;
        opacity: 0.82;
    }
    .case-choice-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .case-num-pill {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(10.5px, 1.35dvh, 11.5px);
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 50px;
        background: var(--brand-red-light);
        color: var(--brand-red);
        text-transform: uppercase;
    }
    .case-choice-card.is-disabled .case-num-pill {
        background: #e5e8ed;
        color: #5a6270;
    }
    .case-status-pill {
        font-size: clamp(10px, 1.25dvh, 11px);
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 50px;
        background: #e7f7ee;
        color: var(--success-color);
    }
    .case-choice-card.is-disabled .case-status-pill {
        background: #e9ecf1;
        color: var(--text-muted);
    }
    .case-choice-card h3 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: clamp(13.5px, 1.85dvh, 16px);
        line-height: 1.35;
        color: var(--brand-black);
    }
    .case-choice-card p {
        font-size: clamp(11.5px, 1.45dvh, 12.5px);
        line-height: 1.45;
        color: var(--text-muted);
    }
    .case-choice-footer {
        padding-top: clamp(6px, 1dvh, 10px);
        border-top: 1px solid #eef0f3;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .case-card-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: clamp(12px, 1.5dvh, 13px);
        color: var(--brand-red);
        text-decoration: none;
    }
    .case-card-link:focus-visible {
        outline: none;
    }
    .case-card-link::after {
        content: "";
        position: absolute;
        inset: 0;
    }
    .case-coming-soon {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: clamp(11.5px, 1.45dvh, 12.5px);
        color: var(--text-muted);
    }
    .case-select-notice {
        padding: 8px 12px;
        border-radius: 8px;
        background: var(--brand-red-light);
        color: var(--brand-red-dark);
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }
    @media (min-width: 769px) {
        .register-card.case-card.case-select-card {
            width: {{ $cases->count() >= 3 ? 'min(1160px, 92vw)' : 'min(1040px, 92vw)' }};
            max-width: {{ $cases->count() >= 3 ? 'min(1160px, 92vw)' : 'min(1040px, 92vw)' }};
            min-height: min(680px, 90dvh);
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 24px 38px;
        }
        .case-select-card .logo-img {
            height: 62px;
        }
        .case-num-pill,
        .case-status-pill {
            font-size: 12.5px;
            padding: 4px 12px;
        }
        .case-choice-card {
            padding: 22px 24px;
            gap: 13px;
        }
        .case-choice-card h3 {
            font-size: 18px;
            line-height: 1.4;
        }
        .case-choice-card p {
            font-size: 14.5px;
            line-height: 1.55;
        }
        .case-card-link,
        .case-coming-soon {
            font-size: 14.5px;
        }
    }
    @media (min-width: 1600px) and (min-height: 900px) {
        .register-card.case-card.case-select-card {
            width: {{ $cases->count() >= 3 ? '1240px' : '1060px' }};
            max-width: {{ $cases->count() >= 3 ? '1240px' : '1060px' }};
            min-height: min(740px, 88dvh);
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 32px 46px;
        }
        .case-choice-card h3 {
            font-size: 19.5px;
        }
        .case-choice-card p {
            font-size: 15.5px;
        }
        .case-card-link,
        .case-coming-soon {
            font-size: 15.5px;
        }
    }
    @media (max-width: 640px) {
        .register-card.case-card.case-select-card {
            width: 100%;
            min-height: 88dvh;
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 12px 14px;
        }
        .case-select-card .logo-img {
            height: 38px;
        }
        .case-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .case-choice-card {
            padding: 12px 14px;
            gap: 6px;
        }
        .case-choice-card h3 {
            font-size: 13.5px;
        }
        .case-choice-card p {
            font-size: 11.5px;
            line-height: 1.35;
        }
    }
</style>
@endpush

@section('content')
@php($displayDoctorName = str_starts_with(strtolower(trim($doctor->name)), 'dr.') ? trim($doctor->name) : 'Dr. ' . trim($doctor->name))
<div class="page-wrapper">
    <main class="register-card case-card case-select-card">
        <header class="form-header">
            @include('doctor.partials.top-logos')
            <div class="header-title-group">
                <h1>Select Clinical Case</h1>
                <p>Welcome, <strong>{{ $displayDoctorName }}</strong> &mdash; choose a case study to begin</p>
            </div>
        </header>

        <div class="case-select-body">
            @if(session('message'))
                <div class="case-select-notice">{{ session('message') }}</div>
            @endif

            @if($cases->isEmpty())
                <div class="empty-state" style="padding:24px 0">
                    <p>No clinical case studies are available right now.</p>
                </div>
            @else
                <div class="case-grid">
                    @foreach($cases as $case)
                        @if($case->status === 'active')
                            <article class="case-choice-card is-active">
                                <div class="case-choice-top">
                                    <span class="case-num-pill">Case {{ $case->case_number }}</span>
                                    <span class="case-status-pill">Available</span>
                                </div>
                                <h3>{{ $case->title }}</h3>
                                @if($case->clinical_focus)
                                    <p>{{ $case->clinical_focus }}</p>
                                @endif
                                <footer class="case-choice-footer">
                                    <a href="{{ route('doctor.case.show', $case->case_number) }}" class="case-card-link" @if(!empty($doctor->selected_case) && (int) $doctor->selected_case !== (int) $case->case_number) data-case-switch-confirm="true" data-case-number="{{ $case->case_number }}" data-case-label="Case Study {{ $case->case_number }}" @endif>
                                        <span>Open Case {{ $case->case_number }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </footer>
                            </article>
                        @else
                            <article class="case-choice-card is-disabled" aria-disabled="true">
                                <div class="case-choice-top">
                                    <span class="case-num-pill">Case {{ $case->case_number }}</span>
                                    <span class="case-status-pill">Coming Soon</span>
                                </div>
                                <h3>{{ $case->title }}</h3>
                                @if($case->clinical_focus)
                                    <p>{{ $case->clinical_focus }}</p>
                                @endif
                                <footer class="case-choice-footer">
                                    <span class="case-coming-soon">
                                        <i class="fa-regular fa-clock"></i>
                                        <span>Coming Soon</span>
                                    </span>
                                </footer>
                            </article>
                        @endif
                    @endforeach
                </div>

                <div class="footer-note">
                    <i class="fa-solid fa-notes-medical"></i> Select an available case to review the clinical brief and proceed to the assessment questions.
                </div>
            @endif
            @include('doctor.partials.bottom-logo')
        </div>
    </main>
</div>
@endsection

@php($hasCaseSwitch = !empty($showCaseSwitch) && !empty($otherCaseStudy))
<div class="card-bottom-brand {{ $hasCaseSwitch ? 'card-bottom-brand--with-switch' : '' }}">
    @if($hasCaseSwitch)
        <span class="bottom-brand-spacer" aria-hidden="true"></span>
    @endif
    <img src="{{ asset('meyer/logo.png') }}" alt="Meyer Vitabiotics" class="bottom-logo-img">
    @if($hasCaseSwitch)
        <div class="bottom-brand-action">
            <a class="case-switch-btn" href="{{ route('doctor.case.show', $otherCaseStudy->case_number) }}" data-case-number="{{ $otherCaseStudy->case_number }}" data-case-label="Case Study {{ $otherCaseStudy->case_number }}">
                <span>View Case Study {{ $otherCaseStudy->case_number }}</span>
            </a>
        </div>
    @endif
</div>

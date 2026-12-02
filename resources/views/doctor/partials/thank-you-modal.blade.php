@php($displayDoctorName = str_starts_with(strtolower(trim($doctor->name)), 'dr.') ? trim($doctor->name) : 'Dr. ' . trim($doctor->name))
@php($hasModeratorBrief = !empty($caseStudy?->moderator_brief))

<div class="success-banner {{ (!empty($isComplete) && !$hasModeratorBrief) ? 'visible' : '' }}" id="thankYouBanner" role="dialog" aria-modal="true" aria-labelledby="complete-title">
    <div class="success-modal">
        <div class="success-icon"><i class="fa-solid fa-check"></i></div>
        <h3 id="complete-title">Thank You, {{ $displayDoctorName }}</h3>
        <div id="complete-message">
            @if(!empty($nextCaseStudy))
                <p>Thank you for submitting your response. Please proceed to the next case study.</p>
            @else
                <p style="margin-bottom:10px">Thank you for completing the case-based questions and submitting your responses.</p>
                <p style="margin-bottom:10px">Your participation and valuable insights contribute to meaningful clinical learning and knowledge sharing.</p>
                <p>We appreciate your time and commitment.</p>
            @endif
        </div>
        <a class="btn-close-modal" id="thankYouOkBtn" href="{{ !empty($nextCaseStudy) ? route('doctor.case.show', $nextCaseStudy->case_number) : route('doctors.create') }}">{{ !empty($nextCaseStudy) ? 'Next Case' : 'OK' }}</a>
        @if(!empty($isComplete) && !empty($caseStudy))
            <form class="retake-form" method="POST" action="{{ route('doctor.case.retake', $caseStudy->case_number) }}">
                @csrf
                <button type="submit" class="retake-link">Retake This Assessment</button>
            </form>
        @endif
    </div>
</div>

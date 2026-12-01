@php($displayDoctorName = str_starts_with(strtolower(trim($doctor->name)), 'dr.') ? trim($doctor->name) : 'Dr. ' . trim($doctor->name))
@php($hasModeratorBrief = !empty($caseStudy?->moderator_brief))

<div class="success-banner {{ (!empty($isComplete) && !$hasModeratorBrief) ? 'visible' : '' }}" id="thankYouBanner" role="dialog" aria-modal="true" aria-labelledby="complete-title">
    <div class="success-modal">
        <div class="success-icon"><i class="fa-solid fa-check"></i></div>
        <h3 id="complete-title">Thank You, {{ $displayDoctorName }}</h3>
        <p style="margin-bottom:10px">Thank you for completing the case-based questions and submitting your responses.</p>
        <p style="margin-bottom:10px">Your participation and valuable insights contribute to meaningful clinical learning and knowledge sharing.</p>
        <p>We appreciate your time and commitment.</p>
        <a class="btn-close-modal" id="thankYouOkBtn" href="{{ route('doctors.create') }}">OK</a>
    </div>
</div>

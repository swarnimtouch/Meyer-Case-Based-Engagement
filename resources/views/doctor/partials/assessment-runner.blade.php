@php($displayDoctorName = str_starts_with(strtolower(trim($doctor->name)), 'dr.') ? trim($doctor->name) : 'Dr. ' . trim($doctor->name))
@php($hasModeratorBrief = !empty($caseStudy?->moderator_brief))

<div id="qaStageWrap" class="{{ !empty($hiddenInitially) ? 'is-hidden-stage' : '' }}" @if(!empty($hiddenInitially)) hidden style="display:none" @endif>
    @if($question)
        @php($number = $answered + 1)
        <form id="caseStudyForm" method="POST" action="{{ route('doctor.questions.store', $question) }}" novalidate>
            @csrf
            <div class="case-body">
                <div class="case-progress-wrap">
                    <div class="case-progress-meta">
                        <span class="question-badge" id="qaQuestionBadge">Question {{ $number }} of {{ $total }}</span>
                        <span class="question-step-hint" id="qaStepHint">Step {{ $number }}/{{ $total }}</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" id="qaProgressFill" style="width:{{ $total ? ($number / $total) * 100 : 100 }}%"></div>
                    </div>
                </div>
                <div class="question-box">
                    <div class="question-title" id="qaQuestionTitle" @if(!$question->question_title) hidden @endif>{{ $question->question_title }}</div>
                    <p class="question-text" id="qaQuestionText">{{ $question->question_text }}</p>
                </div>
                <div class="form-group case-answer-group">
                    <label>Your Clinical Response <span class="req">*</span></label>
                    <div id="qaAnswerContainer">
                        @if($question->answer_type === 'text')
                            <input class="form-control case-answer-control" name="answer" value="{{ old('answer') }}" placeholder="Type your response here..." autofocus>
                        @elseif($question->answer_type === 'textarea')
                            <textarea class="form-control case-textarea" name="answer" placeholder="Write your clinical observation, diagnosis, or management plan here..." autofocus>{{ old('answer') }}</textarea>
                        @elseif($question->answer_type === 'radio')
                            <div class="answer-options">@foreach($question->options as $option)<label class="answer-option"><input type="radio" name="answer" value="{{ $option }}" @checked(old('answer') === $option)><span>{{ $option }}</span></label>@endforeach</div>
                        @else
                            <div class="answer-options">@foreach($question->options as $option)<label class="answer-option"><input type="checkbox" name="answer[]" value="{{ $option }}" @checked(in_array($option, old('answer', [])))><span>{{ $option }}</span></label>@endforeach</div>
                        @endif
                    </div>
                    <div class="assessment-error" id="qaErrorSlot">@error('answer'){{ $message }}@enderror @error('answer.*'){{ $message }}@enderror</div>
                </div>
            </div>
            <div class="form-footer">
                <div class="btn-action-row">
                    <a href="{{ route('doctor.cases') }}" class="btn-prev btn-case-view" id="qaBackToCasesBtn">
                        <span>View Case {{ $caseStudy->case_number ?? $caseNumber ?? 1 }}</span>
                    </a>
                    <button type="submit" class="btn-submit" id="qaSubmitBtn"><span id="qaSubmitLabel">{{ $number < $total ? 'Next' : 'Submit Answer' }}</span><i class="fa-solid fa-arrow-right"></i></button>
                </div>
                @if(!empty($otherCaseStudy))
                    <div class="case-switch-row">
                        <a class="case-switch-btn" href="{{ route('doctor.case.show', $otherCaseStudy->case_number) }}" data-case-number="{{ $otherCaseStudy->case_number }}" data-case-label="Case Study {{ $otherCaseStudy->case_number }}">
                            <span>View Case Study {{ $otherCaseStudy->case_number }}</span>
                        </a>
                    </div>
                @endif
                <div class="footer-note"><i class="fa-solid fa-shield-heart"></i> Responses are reviewed by the Meyer Vitabiotics Medical Board.</div>
                @include('doctor.partials.bottom-logo')
            </div>
        </form>
    @elseif(!empty($isComplete) && $hasModeratorBrief)
        {{-- Handled below by #moderatorBriefStage --}}
    @elseif(!empty($isComplete))
        <div class="empty-state"><p>Your assessment has been submitted.</p></div>
        @include('doctor.partials.bottom-logo')
    @elseif($total === 0)
        <div class="empty-state">
            <div>
                <p style="margin-bottom:14px">No active questions are available for Case {{ $caseNumber ?? 1 }} yet.</p>
                @include('doctor.partials.bottom-logo')
            </div>
        </div>
    @else
        <div class="empty-state"><p>Your assessment has been submitted.</p></div>
        @include('doctor.partials.bottom-logo')
    @endif
</div>

@if($hasModeratorBrief)
    @php($briefParagraphs = collect(preg_split('/\r\n|\r|\n/', (string) $caseStudy->moderator_brief))->map(fn ($line) => trim($line))->filter())
    <div id="moderatorBriefStage" class="moderator-brief-shell" @if(empty($isComplete)) hidden style="display:none" @endif>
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
@endif

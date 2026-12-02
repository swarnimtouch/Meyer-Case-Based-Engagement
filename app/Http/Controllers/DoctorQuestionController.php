<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\DoctorResponse;
use App\Models\Question;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorQuestionController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $doctor = $request->attributes->get('assessment_doctor');
        $caseNumber = (int) ($request->session()->get('assessment_case_number') ?: $doctor->selected_case ?: 0);

        $caseStudy = $caseNumber > 0
            ? CaseStudy::where('case_number', $caseNumber)->where('status', 'active')->first()
            : null;

        if (! $caseStudy) {
            return to_route('doctor.cases');
        }

        $request->session()->put('assessment_case_number', $caseNumber);

        $questions = Question::query()
            ->where('case_number', $caseNumber)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $responses = $doctor->responses()
            ->whereIn('question_id', $questions->pluck('id'))
            ->get()
            ->keyBy('question_id');
        $currentQuestionIndex = $questions->search(fn (Question $item): bool => ! $responses->has($item->id));
        $question = $currentQuestionIndex === false ? null : $questions->get($currentQuestionIndex);
        $total = $questions->count();
        $answered = $responses->count();
        $questionNumber = $question ? $currentQuestionIndex + 1 : $total;
        $questionHistory = $question
            ? $questions->take($questionNumber)
                ->map(fn (Question $item): array => $this->questionPayload($item, $responses->get($item->id)))
                ->values()
                ->all()
            : [];

        $isComplete = $total > 0 && ! $question;

        $otherCaseStudy = $this->otherActiveCase($caseNumber);
        $nextCaseStudy = $isComplete ? $this->nextIncompleteCase($doctor, $caseNumber) : $otherCaseStudy;

        return view('doctor.questions.show', compact('doctor', 'caseStudy', 'caseNumber', 'question', 'total', 'answered', 'questionNumber', 'questionHistory', 'isComplete', 'otherCaseStudy', 'nextCaseStudy') + $this->branding());
    }

    public function store(Request $request, Question $question): RedirectResponse|JsonResponse
    {
        abort_unless($question->status === 'active', 404);

        $doctor = $request->attributes->get('assessment_doctor');
        $caseNumber = (int) ($request->session()->get('assessment_case_number') ?: $doctor->selected_case ?: $question->case_number);

        if ($question->case_number !== $caseNumber) {
            return $request->expectsJson()
                ? response()->json(['redirect' => route('doctor.questions')], 409)
                : to_route('doctor.questions');
        }

        if ($doctor->selected_case !== $caseNumber) {
            $doctor->update(['selected_case' => $caseNumber]);
        }

        $rules = match ($question->answer_type) {
            'radio' => ['required', Rule::in($question->options ?? [])],
            'checkbox' => ['required', 'array', 'min:1'],
            default => ['required', 'string', 'max:5000'],
        };

        $validated = $request->validate(['answer' => $rules]);

        if ($question->answer_type === 'checkbox') {
            validator($validated, [
                'answer.*' => ['string', Rule::in($question->options ?? [])],
            ])->validate();
        }

        $answer = is_array($validated['answer']) ? array_values($validated['answer']) : [$validated['answer']];
        $isCorrect = $this->checkAnswer($answer, $question->correct_answer);

        DoctorResponse::updateOrCreate(
            [
                'doctor_id' => $doctor->id,
                'question_id' => $question->id,
            ],
            [
                'case_number' => $question->case_number,
                'answer' => $answer,
                'is_correct' => $isCorrect,
                'answered_at' => now(),
            ]
        );

        if ($request->expectsJson()) {
            return $this->jsonProgressResponse($request, $doctor, $caseNumber);
        }

        return to_route('doctor.questions');
    }

    private function jsonProgressResponse(Request $request, mixed $doctor, int $caseNumber): JsonResponse
    {
        $answeredIds = $doctor->responses()->pluck('question_id');
        $nextQuestion = Question::query()
            ->where('case_number', $caseNumber)
            ->where('status', 'active')
            ->whereNotIn('id', $answeredIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        $total = Question::where('case_number', $caseNumber)->where('status', 'active')->count();
        $answered = $doctor->responses()
            ->whereHas('question', fn ($query) => $query->where('case_number', $caseNumber)->where('status', 'active'))
            ->count();
        $isComplete = $total > 0 && ! $nextQuestion;
        $nextCaseStudy = $isComplete ? $this->nextIncompleteCase($doctor, $caseNumber) : null;

        return response()->json([
            'answered' => $answered,
            'total' => $total,
            'is_complete' => $isComplete,
            'next_case' => $nextCaseStudy ? [
                'number' => $nextCaseStudy->case_number,
                'url' => route('doctor.case.show', $nextCaseStudy->case_number),
            ] : null,
            'next_question' => $nextQuestion ? $this->questionPayload($nextQuestion) : null,
        ]);
    }

    private function questionPayload(Question $question, ?DoctorResponse $response = null): array
    {
        return [
            'id' => $question->id,
            'question_title' => $question->question_title,
            'question_text' => $question->question_text,
            'answer_type' => $question->answer_type,
            'options' => $question->options ?? [],
            'answer' => $response?->answer ?? [],
            'submit_url' => route('doctor.questions.store', $question),
        ];
    }

    private function otherActiveCase(int $caseNumber): ?CaseStudy
    {
        return CaseStudy::where('status', 'active')
            ->where('case_number', '!=', $caseNumber)
            ->orderByRaw('CASE WHEN case_number = ? THEN 0 ELSE 1 END', [$caseNumber === 1 ? 2 : 1])
            ->orderBy('case_number')
            ->first();
    }

    private function nextIncompleteCase(mixed $doctor, int $caseNumber): ?CaseStudy
    {
        return CaseStudy::where('status', 'active')
            ->where('case_number', '!=', $caseNumber)
            ->orderByRaw('CASE WHEN case_number = ? THEN 0 ELSE 1 END', [$caseNumber === 1 ? 2 : 1])
            ->orderBy('case_number')
            ->get()
            ->first(function (CaseStudy $caseStudy) use ($doctor): bool {
                $questionIds = Question::where('case_number', $caseStudy->case_number)
                    ->where('status', 'active')
                    ->pluck('id');

                return $questionIds->isNotEmpty()
                    && $doctor->responses()->whereIn('question_id', $questionIds)->count() < $questionIds->count();
            });
    }

    private function checkAnswer(array $answer, ?array $correct): ?bool
    {
        if (! $correct) {
            return null;
        }

        $normalize = fn (array $values) => collect($values)
            ->map(fn ($value) => mb_strtolower(trim((string) $value)))
            ->sort()->values()->all();

        return $normalize($answer) === $normalize($correct);
    }

    private function branding(): array
    {
        return [
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
        ];
    }
}

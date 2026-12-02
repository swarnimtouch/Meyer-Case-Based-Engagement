<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\DoctorResponse;
use App\Models\Question;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorCaseController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = $request->attributes->get('assessment_doctor');
        $cases = CaseStudy::whereIn('status', ['active', 'coming_soon'])
            ->orderBy('case_number')
            ->get();

        return view('doctor.cases.index', compact('doctor', 'cases') + $this->branding());
    }

    public function show(Request $request, int $caseNumber): View|RedirectResponse
    {
        $caseStudy = CaseStudy::where('case_number', $caseNumber)
            ->whereIn('status', ['active', 'coming_soon'])
            ->firstOrFail();

        if ($caseStudy->status !== 'active') {
            return to_route('doctor.cases')->with('message', "Case {$caseNumber} will be available soon.");
        }

        $doctor = $request->attributes->get('assessment_doctor');
        if ($doctor->selected_case !== $caseNumber) {
            $doctor->update(['selected_case' => $caseNumber]);
        }

        $request->session()->put('assessment_case_number', $caseNumber);

        $slides = $caseStudy->slides ?? [];
        if (empty($slides)) {
            return to_route('doctor.questions');
        }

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
        $isCaseComplete = $total > 0 && $answered >= $total;

        $otherCaseStudy = CaseStudy::where('status', 'active')
            ->where('case_number', '!=', $caseNumber)
            ->orderByRaw('CASE WHEN case_number = ? THEN 0 ELSE 1 END', [$caseNumber === 1 ? 2 : 1])
            ->orderBy('case_number')
            ->first();

        return view('doctor.cases.show', compact('doctor', 'caseStudy', 'slides', 'caseNumber', 'question', 'total', 'answered', 'questionNumber', 'questionHistory', 'isCaseComplete', 'otherCaseStudy') + $this->branding());
    }

    public function retake(Request $request, int $caseNumber): RedirectResponse
    {
        CaseStudy::where('case_number', $caseNumber)
            ->where('status', 'active')
            ->firstOrFail();

        $doctor = $request->attributes->get('assessment_doctor');
        $questionIds = Question::where('case_number', $caseNumber)->pluck('id');

        $doctor->responses()
            ->where(function ($query) use ($caseNumber, $questionIds): void {
                $query->where('case_number', $caseNumber)
                    ->orWhereIn('question_id', $questionIds);
            })
            ->delete();

        if ($doctor->selected_case !== $caseNumber) {
            $doctor->update(['selected_case' => $caseNumber]);
        }

        $request->session()->put('assessment_case_number', $caseNumber);

        return to_route('doctor.questions')->with('message', "Case {$caseNumber} assessment is ready to retake.");
    }

    private function branding(): array
    {
        return [
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
        ];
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
}

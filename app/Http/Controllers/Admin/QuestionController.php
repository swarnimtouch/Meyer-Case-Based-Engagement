<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(): View
    {
        $questions = Question::withCount('responses')->orderBy('sort_order')->orderBy('id')->paginate(10);

        return view('admin.questions.index', compact('questions'));
    }

    public function create(): View
    {
        return view('admin.questions.form', ['question' => new Question]);
    }

    public function store(Request $request): RedirectResponse
    {
        Question::create($this->validatedData($request));

        return to_route('admin.questions.index')->with('success', 'Question created successfully.');
    }

    public function edit(Question $question): View
    {
        return view('admin.questions.form', compact('question'));
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $question->update($this->validatedData($request));

        return to_route('admin.questions.index')->with('success', 'Question updated successfully.');
    }

    public function toggle(Question $question): RedirectResponse
    {
        $question->update([
            'status' => $question->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', 'Question status updated.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('swal_success', 'Question and all associated responses were deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'question_text' => ['required', 'string', 'max:2000'],
            'answer_type' => ['required', Rule::in(['text', 'textarea', 'radio', 'checkbox'])],
            'options_text' => ['nullable', 'string', 'max:5000'],
            'correct_answer_text' => ['nullable', 'string', 'max:5000'],
            'correct_answer_description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:99999'],
        ]);

        $options = $this->lines($data['options_text'] ?? null);
        $correct = $this->lines($data['correct_answer_text'] ?? null);

        if (in_array($data['answer_type'], ['radio', 'checkbox'], true) && count($options) < 2) {
            throw ValidationException::withMessages([
                'options_text' => 'Radio and checkbox questions need at least two options.',
            ]);
        }

        if ($correct && array_diff($correct, $options) && in_array($data['answer_type'], ['radio', 'checkbox'], true)) {
            throw ValidationException::withMessages([
                'correct_answer_text' => 'Every correct answer must exactly match one of the options.',
            ]);
        }

        return [
            'question_text' => $data['question_text'],
            'answer_type' => $data['answer_type'],
            'options' => in_array($data['answer_type'], ['radio', 'checkbox'], true) ? $options : null,
            'correct_answer' => $correct ?: null,
            'correct_answer_description' => $data['correct_answer_description'] ?? null,
            'status' => $data['status'],
            'sort_order' => $data['sort_order'],
        ];
    }

    private function lines(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn ($line) => trim($line))->filter()->unique()->values()->all();
    }
}

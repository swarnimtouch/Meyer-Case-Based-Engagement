<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\Doctor;
use App\Models\DoctorResponse;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CaseController extends Controller
{
    public function index(): View
    {
        $cases = CaseStudy::withCount(['questions', 'responses'])
            ->orderBy('case_number')
            ->get();

        return view('admin.cases.index', compact('cases'));
    }

    public function create(): View
    {
        $nextNumber = (int) (CaseStudy::max('case_number') ?? 0) + 1;
        $caseStudy = new CaseStudy([
            'case_number' => $nextNumber,
            'status' => 'active',
            'slides' => [
                [
                    'label' => 'Clinical Case',
                    'icon' => 'fa-solid fa-user-injured',
                    'heading' => 'Clinical case',
                    'focus_text' => '',
                    'intro_text' => '',
                    'paragraphs' => [],
                    'table_headers' => [],
                    'table_rows' => [],
                    'points' => [],
                    'note_text' => '',
                ],
            ],
            'participant_instructions' => 'Review the complete case and answer all questions. Support your recommendations with relevant clinical evidence and guidelines.',
            'participant_disclaimer' => 'This is a synthetic educational case. All patient details, investigations and treatment outcomes are illustrative and do not represent an actual patient or a published clinical trial participant.',
        ]);

        return view('admin.cases.form', compact('caseStudy'));
    }

    public function store(Request $request): RedirectResponse
    {
        CaseStudy::create($this->validatedData($request));

        return to_route('admin.cases.index')->with('success', 'Case study created successfully.');
    }

    public function edit(CaseStudy $case): View
    {
        return view('admin.cases.form', ['caseStudy' => $case]);
    }

    public function update(Request $request, CaseStudy $case): RedirectResponse
    {
        $oldCaseNumber = $case->case_number;
        $data = $this->validatedData($request, $case);
        $case->update($data);

        if ($oldCaseNumber !== $case->case_number) {
            Question::where('case_number', $oldCaseNumber)->update(['case_number' => $case->case_number]);
            Doctor::where('selected_case', $oldCaseNumber)->update(['selected_case' => $case->case_number]);
            DoctorResponse::where('case_number', $oldCaseNumber)->update(['case_number' => $case->case_number]);
        }

        return to_route('admin.cases.index')->with('success', 'Case study updated successfully.');
    }

    public function toggle(CaseStudy $case): RedirectResponse
    {
        $case->update([
            'status' => $case->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', 'Case status updated.');
    }

    public function destroy(CaseStudy $case): RedirectResponse
    {
        $case->delete();

        return back()->with('swal_success', 'Case study deleted successfully.');
    }

    private function validatedData(Request $request, ?CaseStudy $existing = null): array
    {
        $data = $request->validate([
            'case_number' => [
                'required',
                'integer',
                'min:1',
                'max:999',
                Rule::unique('case_studies', 'case_number')->ignore($existing?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'clinical_focus' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'coming_soon', 'inactive'])],
            'participant_instructions' => ['nullable', 'string', 'max:5000'],
            'participant_disclaimer' => ['nullable', 'string', 'max:2000'],
            'moderator_brief' => ['nullable', 'string', 'max:10000'],
            'slides' => ['nullable', 'array'],
            'slides.*.label' => ['nullable', 'string', 'max:100'],
            'slides.*.icon' => ['nullable', 'string', 'max:100'],
            'slides.*.heading' => ['nullable', 'string', 'max:150'],
            'slides.*.focus_text' => ['nullable', 'string', 'max:2000'],
            'slides.*.intro_text' => ['nullable', 'string', 'max:2000'],
            'slides.*.paragraphs_text' => ['nullable', 'string', 'max:8000'],
            'slides.*.points_text' => ['nullable', 'string', 'max:8000'],
            'slides.*.table_headers_text' => ['nullable', 'string', 'max:400'],
            'slides.*.table_col_1' => ['nullable', 'string', 'max:100'],
            'slides.*.table_col_2' => ['nullable', 'string', 'max:100'],
            'slides.*.table_rows_text' => ['nullable', 'string', 'max:8000'],
            'slides.*.note_text' => ['nullable', 'string', 'max:2000'],
        ]);

        $slides = collect($data['slides'] ?? [])
            ->map(function (array $slide, int $index): ?array {
                $heading = trim((string) ($slide['heading'] ?? ''));
                $label = trim((string) ($slide['label'] ?? ''));
                $focusText = trim((string) ($slide['focus_text'] ?? ''));
                $introText = trim((string) ($slide['intro_text'] ?? ''));
                $noteText = trim((string) ($slide['note_text'] ?? ''));
                $paragraphs = $this->lines($slide['paragraphs_text'] ?? null);
                $points = $this->lines($slide['points_text'] ?? null);
                $tableRows = collect($this->lines($slide['table_rows_text'] ?? null))
                    ->map(fn (string $line): array => collect(explode('|', $line))->map(fn ($cell) => trim($cell))->all())
                    ->filter(fn (array $row) => collect($row)->contains(fn ($cell) => $cell !== ''))
                    ->values()
                    ->all();

                $hasContent = $heading !== '' || $focusText !== '' || $introText !== '' || $paragraphs || $points || $tableRows || $noteText !== '';
                if (! $hasContent) {
                    return null;
                }

                $headersText = trim((string) ($slide['table_headers_text'] ?? ''));
                if ($headersText !== '') {
                    $tableHeaders = collect(explode('|', $headersText))
                        ->map(fn ($col) => trim($col))
                        ->all();
                } else {
                    $col1 = trim((string) ($slide['table_col_1'] ?? '')) ?: 'Investigation';
                    $col2 = trim((string) ($slide['table_col_2'] ?? '')) ?: 'Result';
                    $tableHeaders = [$col1, $col2];
                }

                return [
                    'label' => $label ?: ($heading ?: 'Part '.($index + 1)),
                    'icon' => trim((string) ($slide['icon'] ?? '')) ?: 'fa-solid fa-notes-medical',
                    'heading' => $heading ?: ($label ?: 'Case Details'),
                    'focus_text' => $focusText,
                    'intro_text' => $introText,
                    'paragraphs' => $paragraphs,
                    'table_headers' => $tableRows ? $tableHeaders : [],
                    'table_rows' => $tableRows,
                    'points' => $points,
                    'note_text' => $noteText,
                ];
            })
            ->filter()
            ->values()
            ->all();

        if ($data['status'] === 'active' && empty($slides)) {
            throw ValidationException::withMessages([
                'slides' => 'An active case study must have at least one content slide.',
            ]);
        }

        return [
            'case_number' => (int) $data['case_number'],
            'title' => trim($data['title']),
            'clinical_focus' => isset($data['clinical_focus']) ? (trim($data['clinical_focus']) ?: null) : null,
            'slides' => $slides,
            'participant_instructions' => isset($data['participant_instructions']) ? (trim($data['participant_instructions']) ?: null) : null,
            'participant_disclaimer' => isset($data['participant_disclaimer']) ? (trim($data['participant_disclaimer']) ?: null) : null,
            'moderator_brief' => isset($data['moderator_brief']) ? (trim($data['moderator_brief']) ?: null) : null,
            'status' => $data['status'],
        ];
    }

    private function lines(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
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

        return view('doctor.cases.show', compact('doctor', 'caseStudy', 'slides', 'caseNumber') + $this->branding());
    }

    private function branding(): array
    {
        return [
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorCaseController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = $request->attributes->get('assessment_doctor');

        return view('doctor.cases.index', [
            'doctor' => $doctor,
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
        ]);
    }

    public function show(Request $request, int $caseNumber): View|RedirectResponse
    {
        if ($caseNumber !== 1) {
            return to_route('doctor.cases')->with('message', 'Case 2 will be available soon.');
        }

        $doctor = $request->attributes->get('assessment_doctor');
        if ($doctor->selected_case !== $caseNumber) {
            $doctor->update(['selected_case' => $caseNumber]);
        }

        $request->session()->put('assessment_case_number', $caseNumber);

        return view('doctor.cases.case1', [
            'doctor' => $doctor,
            'caseNumber' => $caseNumber,
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
        ]);
    }
}

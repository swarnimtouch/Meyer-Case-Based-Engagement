<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Models\Doctor;
use App\Models\SiteSetting;
use App\Support\IndiaLocations;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function create(): View
    {
        return view('doctors.create', [
            'states' => IndiaLocations::states(),
            'cities' => IndiaLocations::all(),
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
        ]);
    }

    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        $doctor = Doctor::create($request->validated());

        $request->session()->put('assessment_doctor_id', $doctor->id);
        $request->session()->forget('assessment_case_number');

        return to_route('doctor.cases');
    }
}

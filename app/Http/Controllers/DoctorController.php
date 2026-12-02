<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Models\Doctor;
use App\Models\SiteSetting;
use App\Support\IndiaLocations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function create(): View
    {
        return view('doctors.create', [
            'states' => IndiaLocations::states(),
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

    public function login(): View
    {
        return view('doctors.login', [
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
        ]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));
        $doctor = Doctor::whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $doctor) {
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['email' => 'This email ID is not registered. Please register first.']);
        }

        if (! $doctor->is_active) {
            return back()
                ->withInput(['email' => $email])
                ->withErrors(['email' => 'This doctor account is inactive. Please contact the administrator.']);
        }

        $doctor->forceFill(['last_login_at' => now()])->save();

        $request->session()->regenerate();
        $request->session()->put('assessment_doctor_id', $doctor->id);
        $request->session()->forget('assessment_case_number');

        return to_route('doctor.cases');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['assessment_doctor_id', 'assessment_case_number']);
        $request->session()->regenerateToken();

        return to_route('doctor.login');
    }
}

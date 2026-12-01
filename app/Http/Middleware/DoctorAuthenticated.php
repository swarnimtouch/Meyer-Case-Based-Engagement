<?php

namespace App\Http\Middleware;

use App\Models\Doctor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DoctorAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $doctor = Doctor::find($request->session()->get('assessment_doctor_id'));

        if (! $doctor || ! $doctor->is_active) {
            $request->session()->forget(['assessment_doctor_id', 'assessment_case_number']);

            return redirect()->route('doctors.create');
        }

        $request->attributes->set('assessment_doctor', $doctor);

        return $next($request);
    }
}

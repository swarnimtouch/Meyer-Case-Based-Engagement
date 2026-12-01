<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorResponse;
use App\Models\Question;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'activeDoctorCount' => Doctor::where('is_active', true)->count(),
            'activeQuestionCount' => Question::where('status', 'active')->count(),
            'correctCount' => DoctorResponse::where('is_correct', true)->count(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'activeDoctorCount' => Doctor::where('is_active', true)->count(),
            'totalResponseUsersCount' => Doctor::whereHas('responses')->count(),
        ]);
    }
}

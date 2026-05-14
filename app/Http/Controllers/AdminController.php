<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Mentor;
use App\Models\User;

class AdminController extends Controller
{

    public function dashboard()
    {

        $course = Course::count();

        $mentor = Mentor::count();

        $student = User::where('role', 'anggota')->count();

        $courses = Course::with('mentor')->latest()->get();

        return view('admin.dashboard', compact(
            'course',
            'mentor',
            'student',
            'courses'
        ));

    }

    public function anggota()
    {
        return "Dashboard Anggota";
    }

}
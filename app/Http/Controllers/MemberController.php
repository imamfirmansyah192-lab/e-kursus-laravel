<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Mentor;

class MemberController extends Controller
{

    public function dashboard()
    {

        $course = Course::with('mentor')->get();

        $mentor = Mentor::count();

        $totalCourse = Course::count();

        return view('anggota.dashboard', compact(
            'course',
            'mentor',
            'totalCourse'
        ));

    }

}
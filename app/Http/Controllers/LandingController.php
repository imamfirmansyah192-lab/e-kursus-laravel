<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Mentor;

class LandingController extends Controller
{

    public function index()
    {

        $anggota = User::where('role', 'anggota')->count();

        $course = Course::count();

        $mentor = Mentor::count();

        $popularCourse = Course::latest()->take(3)->get();

        $professionalMentor = Mentor::latest()->take(3)->get();

        return view('landing', compact(
            'anggota',
            'course',
            'mentor',
            'popularCourse',
            'professionalMentor'
        ));

    }

}
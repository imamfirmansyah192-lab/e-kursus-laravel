<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Mentor;

class CourseController extends Controller
{

    public function index()
    {

        $course = Course::with('mentor')->get();

        $mentor = Mentor::all();

        return view('admin.course', compact(
            'course',
            'mentor'
        ));

    }

public function store(Request $request)
{

    Course::create([

        'mentor_id'   => $request->mentor_id,
        'title'       => $request->title,
        'description' => $request->description,
        'day'         => $request->day,
        'start_time'  => $request->start_time,
        'end_time'    => $request->end_time

    ]);

    return redirect('/course');

}

    public function delete($id)
    {

        Course::find($id)->delete();

        return redirect('/course');

    }

}
<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\MemberCourse;
use Illuminate\Http\Request;

class MemberCourseController extends Controller
{

public function index(Request $request)
{

    $search = $request->search;

    $course = Course::with('mentor')
                ->when($search, function($query) use ($search){

                    $query->where('title', 'like', '%'.$search.'%');

                })
                ->get();

    return view('anggota.course', compact(
        'course',
        'search'
    ));

}

public function store($id)
{

    $cek = MemberCourse::where('user_id', session('id'))
            ->where('course_id', $id)
            ->exists();

    if($cek)
    {
        return redirect('/member/course')
                ->with('error', 'Anda sudah mengambil kursus ini.');
    }

    MemberCourse::create([

        'user_id' => session('id'),
        'course_id' => $id

    ]);

    return redirect('/member/mycourse')
            ->with('success', 'Berhasil mengambil kursus.');

}

    public function myCourse()
    {

        $course = MemberCourse::where('user_id', session('id'))
                    ->with('course.mentor')
                    ->get();

        return view('anggota.mycourse', compact('course'));

    }

    public function delete($id)
{

    MemberCourse::find($id)->delete();

    return redirect('/member/mycourse')
            ->with('success','Berhasil berhenti mengambil kursus.');

}

}


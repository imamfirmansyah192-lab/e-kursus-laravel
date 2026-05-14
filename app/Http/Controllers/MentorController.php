<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mentor;

class MentorController extends Controller
{

    public function index()
    {

        $mentor = Mentor::all();

        return view('admin.mentor', compact('mentor'));

    }

    public function store(Request $request)
    {

        Mentor::create([
            'name' => $request->name,
            'job' => $request->job
        ]);

        return redirect('/mentor');

    }

    public function edit($id)
{

    $mentor = Mentor::find($id);

    return view('admin.edit-mentor', compact('mentor'));

}

public function update(Request $request, $id)
{

    Mentor::find($id)->update([
        'name' => $request->name,
        'job' => $request->job
    ]);

    return redirect('/mentor');

}

public function delete($id)
{

    Mentor::find($id)->delete();

    return redirect('/mentor');

}

}
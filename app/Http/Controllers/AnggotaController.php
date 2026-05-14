<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{

    public function index()
    {

        $anggota = User::where('role', 'anggota')->get();

        return view('admin.anggota', compact('anggota'));

    }

    public function store(Request $request)
    {

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'anggota'
        ]);

        return redirect('/anggota');

    }

    public function edit($id)
    {

        $anggota = User::find($id);

        return view('admin.edit-anggota', compact('anggota'));

    }

    public function update(Request $request, $id)
    {

        User::find($id)->update([
            'name' => $request->name,
            'username' => $request->username
        ]);

        return redirect('/anggota');

    }

    public function delete($id)
    {

        User::find($id)->delete();

        return redirect('/anggota');

    }

}
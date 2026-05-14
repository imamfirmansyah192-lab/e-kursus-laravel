<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registerProses(Request $request)
    {

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'anggota'
        ]);

        return redirect('/login');

    }

    public function loginProses(Request $request)
    {

        $user = User::where('username', $request->username)->first();

        if($user && Hash::check($request->password, $user->password))
        {

            session([
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'login' => true
            ]);

            if($user->role == 'admin')
            {
                return redirect('/admin');
            }

            return redirect('/member');

        }

        return redirect('/login')
            ->with('error', 'Username atau Password salah');

    }

        public function logout()
        {

            session()->flush();

            return redirect('/');

    }
}
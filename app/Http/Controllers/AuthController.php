<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register()
    {
        return view('register');
    }

    public function registerUser(Request $request)
    {
        User::create([
            'name' => $request->username,
            'email' => $request->username . '@todo.com',
            'password' => Hash::make($request->password)
        ]);

        return redirect('/login');
    }

    public function login()
    {
        return view('login');
    }

    public function loginUser(Request $request)
    {
        $user = User::where('name', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'user_id' => $user->id
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid login');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}
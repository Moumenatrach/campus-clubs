<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function registerPage()
    {
        return view('auth.register');
    }


    public function registerAction(Request $request)
    {
        $fields = $request->validate([
            'name'     => 'required|string|min:3|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|max:64',
        ]);

        $user = User::create($fields);
        Auth::login($user);

        return redirect('/')->with('success', 'Registration successful!');
    }


    public function loginPage()
    {
        return view('auth.login');
    }


    public function loginAction(Request $request)
    {
        $fields = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($fields)) {
            return redirect('/');
        }

        return back()->with('error', 'Wrong email or password.');
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('login.page');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ToDo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    // login
    public function login()
    {
        return view('auth.login');
    }

    // loginUser
    public function loginUser(Request $request)
    {
        $data = request()->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        if (Auth::attempt($data)) {
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('login');
        }
    }


    // register
    public function register()
    {
        return view('auth.register');
    }

    // registerUser
    public function registerUser(Request $request)
    {
        $data = request()->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);
        User::create($data);
        return redirect()->route('login');
    }


    // dashboard
    public function dashboard()
    {
        // if (Auth::check()) {

            // Only show logged-in todos
            $todos = Todo::where('user_id', Auth::id())
                ->latest()
                ->get();

            return view('dashboard', compact('todos'));
        // } else {
        //     return redirect()->route('login');
        // }
    }

    // logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}

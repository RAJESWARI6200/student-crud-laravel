<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        if (
            $request->email === 'admin@gmail.com' &&
            $request->password === 'admin123'
        ) {
            session(['admin' => true]);
            return redirect('/students');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/login');
    }
}
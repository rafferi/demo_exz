<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view('auth.register');
    }


    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'user';

        User::create($data);

        return redirect()->route('login')->with('success', 'Регистрация успешна! Войдите в систему.');
    }



    public function showLogin()
    {
        return view('auth.login');
    }


    public function login(LoginRequest $request)
    {
        if (Auth::attempt($request->validated())) {
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'login' => 'Неверный логин или пароль',
        ]);
    }


    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}

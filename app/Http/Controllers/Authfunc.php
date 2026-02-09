<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Authfunc extends Controller
{
    public function Register(Request $r)
    {
        if ($r->mode === 'login') {

            if (Auth::attempt($r->only(['email', 'password']))) {
                $r->session()->regenerate();
                return redirect('/work');
            }

            return back()
                ->withErrors(['auth' => 'Неверная почта или пароль'])
                ->withInput()
                ->with('mode', 'login');
        }

        if (User::where('email', $r->email)->exists()) {
            return back()
                ->withErrors(['auth' => 'Пользователь с такой почтой уже существует'])
                ->withInput()
                ->with('mode', 'register');
        }

        $user = User::create($r->all());
        Auth::login($user);

        return redirect('/work');
    }
}

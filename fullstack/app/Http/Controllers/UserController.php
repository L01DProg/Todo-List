<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function register(Request $request, User $user)
    {
        $field = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $field['password'] = bcrypt($field['password']);

        $user->create($field);

        return redirect()->route('pages.register')
            ->with('success', 'Register Successfully');
    }

    public function registerPage() {
        return view('pages.register');
    }

    public function loginPage() {

        return view('pages.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required',]
        ]);

        if(Auth::guard('user')->attempt($credentials)) {
            
            $request->session()->regenerate();

            return redirect()->route('tasks.index');
        }


        return back()->withErrors([
            'email' => 'Incorrect email or Password'
        ])->onlyInput('email');
    }

    public function logout(Request $request) {
        
        Auth::guard('user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('views.welcome');
    }
}

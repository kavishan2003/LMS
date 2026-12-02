<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // if (Auth::attempt($credentials)) {
        //     $request->session()->regenerate();

        //     return view('pages.dashboard')->with('success', 'logged in successfully!');
        // }

        // Pass true as the second argument if 'remember' checkbox is checked
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

           return view('pages.dashboard')->with('success', 'logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'digits:10'],
            'gender' => ['required', 'in:male,female'],
            'role' => ['required', 'in:Teacher,Student'],
            'dob' => ['required', 'date', 'before:today'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'role' => $request->role,
            'dob' => $request->dob,
            'password' => Hash::make($request->password),
        ]);
        $user->save();

        Auth::login($user);

        if ($user->role === 'teacher') {
            return redirect()->route('teacher.create')
                ->with('success', 'Account created! Please complete your teacher profile.');
        }

        return redirect()->route('prequestions')
            ->with('success', 'Account created successfully!');

    }

    
}

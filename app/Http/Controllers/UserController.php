<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function registerForm()
    {
        return view('register');
    }
    public function register(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string|unique:users|max:10',
            'email' => 'required|email|unique:users',
            'mot_de_passe' => 'required|min:8',
            'confirmer_mot_de_passe' => 'required|same:mot_de_passe',
        ]);

        $user = User::create([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'telephone' => $data['telephone'],
            'email' => $data['email'],
            'password' => Hash::make($data['mot_de_passe']),
            'role' => 'user',
        ]);

        return redirect('/login');
    }

    public function loginForm()
    {
        return view('login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required',
        ]);

        $authCredentials = [
            'email' => $credentials['email'],
            'password' => $credentials['mot_de_passe']
        ];

        if (Auth::attempt($authCredentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role == 'secretaire') {
                return redirect('/secretariat');
            } else {
                return redirect('/dashboard');
            }
        }

        return back()->with('error', 'Email ou mot de passe incorrect');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

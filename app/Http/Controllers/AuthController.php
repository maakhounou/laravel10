<?php

namespace App\Http\Controllers;
use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 


class AuthController extends Controller
{

public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed', 
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Compte créé avec succès, vous pouvez vous connecter.');
}

    public function login()
    {
        return view('auth.login');
    }
    
    public function handlelogin(AuthRequest $request)
    {
        $credentials =$request->only(['email', 'password']);
        if(Auth::attempt($credentials)){
            return redirect()->route('dashboard');
        }else{
            return redirect()->back()->with('error_mgs', 'Parametre de connexion non reconnu');
        }
    }
}

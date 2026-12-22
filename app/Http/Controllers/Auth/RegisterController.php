<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>'required|string|max:50',
            'email'=>'required|email|max:200|unique:users,email',
             'password' => [
            'required',
            'confirmed',
            Password::min(8)                       
                ->numbers()          
                ->symbols()          
                ->uncompromised(),   
        ],
        ]);
            $user = User::create($data);


    return redirect()->route('login')->with('success', 'Welcome, ' . $user->name . '!');
    }
}

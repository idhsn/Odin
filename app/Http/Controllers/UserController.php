<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function create_account(Request $request){
        $incomingFields = $request->validate([
            'name' => ['required', Rule::unique('users', 'name')],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'min:7']
        ]);
        // Password is automatically hashed by the User model cast
        // $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);
        auth()->login($user);
        return redirect('/');
    }
    public function logout(){
        auth()->logout();
        return redirect('/login');
    }
    public function login(Request $request){
        $incomingFields = $request->validate([
            'email' => 'required',
            'password'=> 'required'
        ]);

        if(auth()->attempt(['email' => $incomingFields['email'], 'password' => $incomingFields['password']])){
            $request->session()->regenerate();
            return redirect('/');
        }
        else{
            return redirect('/login')->with('failed', 'Login Failed Check Name or password');
        }
    }
}

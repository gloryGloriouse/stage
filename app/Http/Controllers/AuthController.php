<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{   
    public function register_form(){
        return view('register_form');
    }

    public function login_form(){
        return view('login_form');
    }
    public function register(Request $request)
    {
        $user = new User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password); 
        $user->save();

        return 'User is registered';
    }

    public function login(Request $request)
    {
        $credentials = request(['email','password']);
        if(Auth::guard('web')->attempt($credentials)){
            return 'Login successfully';
        }else{
            return 'Error Login';
        }
    }
}

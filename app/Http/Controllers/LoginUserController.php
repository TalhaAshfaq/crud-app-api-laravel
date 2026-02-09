<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class LoginUserController extends Controller
{

    function user_register(Request $request){

        return view('user_register');
    }

    function login_store(Request $request){
        $validateRegisterData = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:login_users,email',
            'password' => 'required',
        ]);

        $registerUser = new LoginUser;
        $registerUser->name = $request->name;
        $registerUser->email = $request->email;
        $registerUser->password = Hash::make($request->password);
        $registerUser->save();

        session()->flash('success','User Registered successfully.');
        return redirect()->route('user_login');


    }

    function login(Request $request){
        
        return view('login');
    }

    function user_login(Request $request){
        //$loginData = LoginUser::all();
        return view('user_login');
        
        
    }

    function user_login_check(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = loginUser::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)){
            session(['user_id' => $user->id]);
            session(['user_name' => $user->name]);
            session(['user_email' => $user->email]);

            session()->flash('success', 'Login Successful! Welcome ' . $user->name);
            return redirect()->route('index');
        } else {
            session()->flash('error', 'Invalid email or password');
            return redirect()->back()->withInput($request->only('email'));
        }
    }

    function logout(Request $request){
        session()->forget(['user_id', 'user_name', 'user_email']);
        session()->flash('success', 'Logged Out Successfully');
        return redirect()->route('user_login');
    }

    
}

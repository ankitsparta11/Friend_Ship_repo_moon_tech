<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator->errors())->withInput();
        } else{
             $credentials = $request->only('email', 'password');

            if (auth()->attempt($credentials)) {

                return redirect()->route('dashboard');
            }
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('login');
    }
}

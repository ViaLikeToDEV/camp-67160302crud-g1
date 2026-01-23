<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    function login(Request $req){
        $email = $req->input('email');
        $password = $req->input('password');
        $checkauthen = Auth::attempt(['email' => $email, 'password' => $password]);
        if ($checkauthen){
            $req->session()->regenerate();
        } else {
            $req->session()->flush();
        }

        return redirect('/user');
    }

    function logout(Request $req){
        $req->session()->flush();
        return redirect('/user');
    }

    function register(Request $req){
        $reg = new User;
        $reg->name = $req->input('name');
        $reg->email = $req->input('email');
        $reg->password = $req->input('password');
        $reg->save();
        return redirect('/user');
    }

    function getusers(Request $req){
        $data['users'] = User::all();
        return redirect('view');
    }

    function rtlogin(){
        return view('login');
    }
}


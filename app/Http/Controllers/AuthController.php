<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    function login(Request $req){
        dd($req->all());
        exit();
    }

    function logout(Request $req){

    }

    function register(Request $req){

    }

    function rtview(){
        return view('login');
    }
}


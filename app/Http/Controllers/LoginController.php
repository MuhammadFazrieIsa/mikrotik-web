<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    function form (){
        $title= 'Form Login';
        return view('login', compact('title'));
    }

    function hasilget (Request $request){
        $username=$request->username;
        $password=$request->password;
        return view('hasil', compact(['username', 'password']));
    }
}

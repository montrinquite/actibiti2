<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActController extends Controller
{
    public function contact() {
        return view('contact');
    }
    
    public function login() {
        return view('login');
    }

    public function home() {
        return view('home');
    }

    public function about() {
        return view('about');
    }

    
}


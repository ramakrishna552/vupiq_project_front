<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Home Page
    public function home() {
        return view('home');
    }

    // About Page
    public function payment() {
        return view('payment');
    }

    // Courses Page
    public function courses() {
        return view('user_pricing');
    }

    // Results Page
    public function history() {
        return view('history');
    }

 
    public function supportTicket() {
        return view('support_ticket');
    }

    // Demo Registration Page
    // public function demo() {
    //     return view('demo_form');
    // }

    // Login Page
    // public function login() {
    //     return view('user.auth.login');
    // }

    // // Signup Page
    // public function signup() {
    //     return view('user.auth.signup');
    // }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Home Page
    public function home()
    {
        return view('home');
    }

    // About Page
    public function about()
    {
        return view('faqs');
    }

    // Courses Page
    public function courses()
    {
        return view('pricing');
    }

    // Results Page
    public function results()
    {
        return view('blog');
    }

    // Contact Page
    public function contact()
    {
        return view('contact');
    }


    // Login Page
    public function login()
    {
        return view('login');
    }

    // Signup Page
    public function signup()
    {
        return view('signup');
    }
}

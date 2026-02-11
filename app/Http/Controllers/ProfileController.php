<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
 public function profileSetting() {
        return view('profile-setting');
    }

    // About Page
    public function changePassword() {
        return view('change-password');
    }


}
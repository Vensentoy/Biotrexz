<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function create()
    {
        return view('register'); // adjust to your Blade filename
    }

    public function store(Request $request)
    {
        // handle registration form here
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('welcome');  // Ubah dari 'home' ke 'welcome'
    }

    public function explore()
    {
        return view('pages.explore');
    }
    
    public function loan()
    {
        return view('pages.loan');
    }
}
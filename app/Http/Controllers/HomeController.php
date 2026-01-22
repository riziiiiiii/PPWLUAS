<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with(['tools' => function($query) {
            $query->where('is_active', true)
                  ->where('status', 'available')
                  ->take(2);
        }])->where('is_active', true)->get();

        $totalTools = Tool::where('is_active', true)->count();
        $availableTools = Tool::where('is_active', true)
                             ->where('status', 'available')
                             ->count();

        return view('welcome', compact('categories', 'totalTools', 'availableTools'));
    }
}
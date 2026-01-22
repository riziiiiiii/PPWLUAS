<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use App\Models\Laboratory;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index(Request $request)
{
    // Get all categories and laboratories for filters
    $categories = Category::where('is_active', true)->get();
    $laboratories = Laboratory::where('is_active', true)->get();

    // Build query
    $query = Tool::with(['category', 'laboratory'])
                ->where('is_active', true);

    // Apply filters
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->filled('laboratory')) {
        $query->where('laboratory_id', $request->laboratory);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%");
        });
    }

    // Apply sorting
    $sort = $request->get('sort', 'latest');
    switch ($sort) {
        case 'popular':
            $query->orderBy('total_loans', 'desc');
            break;
        case 'name_asc':
            $query->orderBy('name', 'asc');
            break;
        case 'name_desc':
            $query->orderBy('name', 'desc');
            break;
        case 'latest':
        default:
            $query->orderBy('created_at', 'desc');
            break;
    }

    // Paginate results
    $tools = $query->paginate(12)->withQueryString();
    $totalResults = $tools->total();

    // Get available filters count
    $availableCount = Tool::where('is_active', true)
                        ->where('status', 'available')
                        ->count();

    $borrowedCount = Tool::where('is_active', true)
                       ->where('status', 'borrowed')
                       ->count();

    return view('pages.explore', compact(
        'tools',
        'categories',
        'laboratories',
        'totalResults',
        'availableCount',
        'borrowedCount'
    ));
}

    public function show($slug)
    {
        $tool = Tool::with(['category', 'laboratory'])
                   ->where('slug', $slug)
                   ->where('is_active', true)
                   ->firstOrFail();

        // Get related tools
        $relatedTools = Tool::where('category_id', $tool->category_id)
                           ->where('id', '!=', $tool->id)
                           ->where('is_active', true)
                           ->where('status', 'available')
                           ->limit(4)
                           ->get();

        // Increment view count (optional)
        $tool->increment('total_loans'); // atau buat field 'view_count'

        return view('pages.tool-detail', compact('tool', 'relatedTools'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function home()
    {
        $featuredWorkshops = Workshop::latest()->take(3)->get();

        return view('home', compact('featuredWorkshops'));
    }

    public function index(Request $request)
    {
        $selectedCategory = $request->query('category');
        $categories = Workshop::distinct()->orderBy('category')->pluck('category');

        $stats = [
            'total' => Workshop::count(),
            'seats' => Workshop::sum('seats'),
            'full' => Workshop::where('seats', 0)->count(),
            'categories' => $categories->count(),
        ];

        $workshops = Workshop::when($selectedCategory, fn ($query, $category) => $query->where('category', $category))
            ->orderBy('date')
            ->get();

        return view('workshops.index', compact('workshops', 'stats', 'categories', 'selectedCategory'));
    }

    public function show(Workshop $workshop)
    {
        return view('workshops.show', compact('workshop'));
    }

    public function about()
    {
        return view('about');
    }
}

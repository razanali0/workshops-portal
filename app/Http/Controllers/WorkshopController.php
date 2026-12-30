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
 
     
    public function create(): View
    {
        return view('workshops.create', [
            'categories' => Workshop::CATEGORIES,
            'locations' => Workshop::locations(),
        ]);
    }
   
    public function store(Request $request): RedirectResponse
    {
        // Labs allow up to 25 seats, halls up to 50
        $maxSeats = Workshop::maxSeatsFor($request->input('location'));

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'category' => ['required', Rule::in(Workshop::CATEGORIES)],
            'trainer' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'location' => ['required', Rule::in(array_keys(Workshop::locations()))],
            'seats' => ['required', 'integer', 'min:0', "max:{$maxSeats}"],
            'description' => ['required', 'string', 'min:20'],
        ], [
            'seats.max' => 'The selected location allows a maximum of :max seats.',
        ]);

        $workshop = Workshop::create($validated);

        return redirect()
            ->route('workshops.show', $workshop)
            ->with('success', 'Workshop "'.$workshop->title.'" was created successfully.');
    }

    public function show(Workshop $workshop)
    {
        return view('workshops.show', compact('workshop'));
    }

    public function about()
    {
        return view('about');
    }
    
public function edit($id)
{
    $workshop = Workshop::findOrFail($id);

    return view('workshops.edit', compact('workshop'));
}

public function update(Request $request, $id)
{
    $workshop = Workshop::findOrFail($id);

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'date' => 'required|date',
        'location' => 'required|string|max:255',
        'capacity' => 'required|integer|min:1',
    ]);

    $workshop->update($validated);

    return redirect()
        ->route('workshops.index')
        ->with('success', 'Workshop updated successfully!');
}

public function destroy($id)
{
    $workshop = Workshop::findOrFail($id);

    $workshop->delete();

    return redirect()
        ->route('workshops.index')
        ->with('success', 'Workshop deleted successfully!');
}

}

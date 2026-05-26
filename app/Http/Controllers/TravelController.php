<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TravelController extends Controller
{
    public function index()
    {
        $travels = Travel::where('user_id', Auth::id())->latest()->paginate(10);
        return view('travel.index', compact('travels'));
    }

    public function create()
    {
        return view('travel.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cost' => 'nullable|numeric',
            'cultural_places' => 'nullable|string',
            'visit_places' => 'nullable|string',
            'mobility_rating' => 'nullable|integer|min:1|max:5',
            'safety_rating' => 'nullable|integer|min:1|max:5',
            'population_rating' => 'nullable|integer|min:1|max:5',
            'vegetation_rating' => 'nullable|integer|min:1|max:5',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('travels', 'public');
        }

        Travel::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'image_path' => $imagePath,
            'cost' => $validated['cost'] ?? null,
            'cultural_places' => isset($validated['cultural_places']) ? explode(',', $validated['cultural_places']) : null,
            'visit_places' => $validated['visit_places'] ?? null,
            'mobility_rating' => $validated['mobility_rating'] ?? null,
            'safety_rating' => $validated['safety_rating'] ?? null,
            'population_rating' => $validated['population_rating'] ?? null,
            'vegetation_rating' => $validated['vegetation_rating'] ?? null,
        ]);

        return redirect()->route('travels.index')->with('success', 'Путешествие добавлено!');
    }

    public function show(Travel $travel)
    {
        // Проверяем, что путешествие принадлежит текущему пользователю
        if ($travel->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию.');
        }

        return view('travel.show', compact('travel'));
    }

    public function edit(Travel $travel)
    {
        // Проверяем, что путешествие принадлежит текущему пользователю
        if ($travel->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию.');
        }

        return view('travel.edit', compact('travel'));
    }

    public function update(Request $request, Travel $travel)
    {
        // Проверяем, что путешествие принадлежит текущему пользователю
        if ($travel->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cost' => 'nullable|numeric',
            'cultural_places' => 'nullable|string',
            'visit_places' => 'nullable|string',
            'mobility_rating' => 'nullable|integer|min:1|max:5',
            'safety_rating' => 'nullable|integer|min:1|max:5',
            'population_rating' => 'nullable|integer|min:1|max:5',
            'vegetation_rating' => 'nullable|integer|min:1|max:5',
        ]);

        if ($request->hasFile('image')) {
            if ($travel->image_path) {
                Storage::disk('public')->delete($travel->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('travels', 'public');
        }

        $travel->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'cost' => $validated['cost'] ?? null,
            'cultural_places' => isset($validated['cultural_places']) ? explode(',', $validated['cultural_places']) : null,
            'visit_places' => $validated['visit_places'] ?? null,
            'mobility_rating' => $validated['mobility_rating'] ?? null,
            'safety_rating' => $validated['safety_rating'] ?? null,
            'population_rating' => $validated['population_rating'] ?? null,
            'vegetation_rating' => $validated['vegetation_rating'] ?? null,
        ]);

        if (isset($validated['image_path'])) {
            $travel->update(['image_path' => $validated['image_path']]);
        }

        return redirect()->route('travels.index')->with('success', 'Путешествие обновлено!');
    }

    public function destroy(Travel $travel)
    {
        // Проверяем, что путешествие принадлежит текущему пользователю
        if ($travel->user_id !== Auth::id()) {
            abort(403, 'У вас нет доступа к этому путешествию.');
        }

        if ($travel->image_path) {
            Storage::disk('public')->delete($travel->image_path);
        }

        $travel->delete();

        return redirect()->route('travels.index')->with('success', 'Путешествие удалено!');
    }
}

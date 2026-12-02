<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index() {
        $animals = Animal::all();
        return view('animals.index', compact('animals'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'name' => 'required|string|max:255',
            'photo_path' => 'nullable|string|max:255',
            'number' => 'required|integer',
            'description' => 'required|string',
            'mother_id' => 'nullable|exists:animal,id',
            'end_date' => 'nullable|date',
        ]);
    }

    public function destroy(Animal $animal) {
        $animal->delete();
        return redirect()->route('animals.index');
    }
}

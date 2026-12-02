<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Groups;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    public function index() {
        $groups = Groups::all();
        return view('groups.index', compact('groups'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo_path' => 'nullable|string|max:255',
            'intro' => 'required|string|max:255',
            'food' => 'required|string|max:255',
            'origin' => 'required|string|max:255',
            'litter_size' => 'required|integer',
            'child_friendly' => 'required|integer',
            'endangered' => 'required|integer',
            'adult_from' => 'required|integer',
            'life_expectancy' => 'required|integer',
            'feeding' => 'required|boolean',
            'entrance' => 'required|boolean',
            'petting' => 'required|boolean',
        ]);
        $group = Groups::create($validated);
        return redirect()->route('groups.index');
    }

    public function destroy(Groups $group) {
        $group->delete();
        return redirect()->route('groups.index');
    }
}

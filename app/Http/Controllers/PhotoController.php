<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index() {
        $photos = Photo::all();
        return view('photos.index', compact('photos'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'animal_id' => 'nullable|exists:animal,id',
            'group_id' => 'nullable|exists:groups,id',
            'photo_path' => 'required|string|max:255',
        ]);
        $photo = Photo::create($validated);
        return redirect()->route('photos.index');
    }

    public function destroy(Photo $photo) {
        $photo->delete();
        return redirect()->route('photos.index');
    }
}

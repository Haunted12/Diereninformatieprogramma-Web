<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageviewController extends Controller
{
    public function index() {
        $pageviews = Pageview::all();
        return view('pageviews.index', compact('pageviews'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'page' => 'required|string|max:255',
        ]);
        $pageview = Pageview::create($validated);
        return redirect()->route('pageviews.index');
    }

    public function destroy(Pageview $pageview) {
        $pageview->delete();
        return redirect()->route('pageviews.index');
    }
}

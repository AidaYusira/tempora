<?php

namespace App\Http\Controllers;

use App\Models\Culture;
use Illuminate\Http\Request;

class CultureController extends Controller
{
    public function index()
    {
        $cultures = Culture::all();
        $categories = Culture::select('type')->distinct()->pluck('type');

        return view('cultures.index', compact('cultures', 'categories'));
    }

    // Fungsi baru untuk halaman detail
    public function show($id)
    {
        $culture = Culture::findOrFail($id);
        return view('cultures.show', compact('culture'));
    }
}
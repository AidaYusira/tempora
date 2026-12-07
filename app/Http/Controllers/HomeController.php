<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Figure;
use App\Models\Culture;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $figures = [];
        $cultures = [];

        // Jika ada kata kunci pencarian
        if ($query) {
            $figures = Figure::where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->take(5)->get();

            $cultures = Culture::where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->take(5)->get();
        }

        return view('home', compact('figures', 'cultures', 'query'));
    }
}
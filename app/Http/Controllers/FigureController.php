<?php

namespace App\Http\Controllers;

use App\Models\Figure;
use Illuminate\Http\Request;

class FigureController extends Controller
{
    public function index()
    {
        $figures = Figure::all();
        return view('figures.index', compact('figures'));
    }

    public function show($id)
    {
        $figure = Figure::findOrFail($id);
        return view('figures.show', compact('figure'));
    }
}
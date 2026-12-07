<?php

namespace App\Http\Controllers;

use App\Models\Era;
use Illuminate\Http\Request;

class TimelineController extends Controller
{
    public function index()
    {
        // Ambil semua era beserta event-eventnya
        $eras = Era::with('events')->orderBy('start_year', 'asc')->get();
        return view('timeline.index', compact('eras'));
    }
}
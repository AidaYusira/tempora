<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Figure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FigureController extends Controller
{
    public function index()
    {
        $figures = Figure::latest()->get();
        return view('admin.figures.index', compact('figures'));
    }

    public function create()
    {
        return view('admin.figures.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = strtolower(str_replace([' ', '.'], '-', $request->name)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/figures'), $filename);
            $data['image_url'] = $filename;
        }

        Figure::create($data);
        return redirect()->route('admin.figures.index')->with('success', 'Tokoh berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $figure = Figure::findOrFail($id);
        return view('admin.figures.edit', compact('figure'));
    }

    public function update(Request $request, $id)
    {
        $figure = Figure::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = strtolower(str_replace([' ', '.'], '-', $request->name)) . '.' . $file->getClientOriginalExtension();
            
            if ($figure->image_url && File::exists(public_path('images/figures/' . $figure->image_url))) {
                File::delete(public_path('images/figures/' . $figure->image_url));
            }

            $file->move(public_path('images/figures'), $filename);
            $data['image_url'] = $filename;
        }

        $figure->update($data);
        return redirect()->route('admin.figures.index')->with('success', 'Data Tokoh berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $figure = Figure::findOrFail($id);
        
        if ($figure->image_url && File::exists(public_path('images/figures/' . $figure->image_url))) {
            File::delete(public_path('images/figures/' . $figure->image_url));
        }

        $figure->delete();
        return redirect()->route('admin.figures.index')->with('success', 'Tokoh berhasil dihapus!');
    }
}
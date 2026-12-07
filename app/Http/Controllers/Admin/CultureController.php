<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Culture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CultureController extends Controller
{
    public function index()
    {
        $cultures = Culture::latest()->get();
        return view('admin.cultures.index', compact('cultures'));
    }

    public function create()
    {
        return view('admin.cultures.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = strtolower(str_replace([' ', '.'], '-', $request->name)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/cultures'), $filename);
            $data['image_url'] = $filename;
        }

        Culture::create($data);
        return redirect()->route('admin.cultures.index')->with('success', 'Budaya berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $culture = Culture::findOrFail($id);
        return view('admin.cultures.edit', compact('culture'));
    }

    public function update(Request $request, $id)
    {
        $culture = Culture::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = strtolower(str_replace([' ', '.'], '-', $request->name)) . '.' . $file->getClientOriginalExtension();
            
            if ($culture->image_url && File::exists(public_path('images/cultures/' . $culture->image_url))) {
                File::delete(public_path('images/cultures/' . $culture->image_url));
            }

            $file->move(public_path('images/cultures'), $filename);
            $data['image_url'] = $filename;
        }

        $culture->update($data);
        return redirect()->route('admin.cultures.index')->with('success', 'Data Budaya berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $culture = Culture::findOrFail($id);
        
        if ($culture->image_url && File::exists(public_path('images/cultures/' . $culture->image_url))) {
            File::delete(public_path('images/cultures/' . $culture->image_url));
        }

        $culture->delete();
        return redirect()->route('admin.cultures.index')->with('success', 'Budaya berhasil dihapus!');
    }
}
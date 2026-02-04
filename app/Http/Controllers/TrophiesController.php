<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trophies;
use Illuminate\Support\Facades\Storage;

class TrophiesController extends Controller
{
    public function create()
    {
        return view('admin.trophies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads/trophies/image', $filename, 'public');

        $data = new Trophies();
        $data->image = $path;
        $data->save();

        return redirect()->route('trophies.index')->with('message', 'Trophy Image Inserted Successfully!');
    }

    public function index()
    {
        $data = Trophies::all();
        return view('admin.trophies.index', compact('data'));
    }

    public function delete($id)
    {
        $data = Trophies::findOrFail($id);
        
        if ($data->image_path && Storage::exists('public/' . $data->image_path)) {
            Storage::delete('public/' . $data->image_path);
        }

        $data->delete();

        return redirect()->route('trophies.index')->with('message', 'Trophy Image deleted successfully!');
    }
}
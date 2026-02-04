<?php

namespace App\Http\Controllers;

use App\Models\WorkFun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class WorkFunController extends Controller
{
    public function create() {
        return view('admin.work_fun.create');
    }

    public function table() {
        $work_fun_data = WorkFun::getAllWorkfun();
        return view('admin.work_fun.table', compact('work_fun_data'));
    }

    public function store(Request $req) {
        $validated = $req->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'position' => 'required|in:1,2,3,4,5,6',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $work_fun = new WorkFun();
        $work_fun->title = $req->title;
        $work_fun->description = $req->description;
        $work_fun->position = $req->position;

        if ($req->hasFile('image') && $req->file('image')->isValid()) {
            $image = $req->file('image');
    
            $dir = 'uploads/work_fun/';
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
    
            $imageNewName = date('ymdHis') . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
            $image->move($dir, $imageNewName);
    
            $work_fun->image_name = $image->getClientOriginalName();
            $work_fun->image = $dir . $imageNewName;
        }

        if ($work_fun->save()) {
            return redirect()->route('work_fun.table')->with('success', 'Work Fun added successfully!');
        } else {
            return redirect()->route('work_fun.create')->with('error', 'Something went wrong, please try again!');
        }
    }

    public function edit($id) {
        $work_fun_data = WorkFun::find($id);
        return view('admin.work_fun.edit', compact('work_fun_data'));
    }

    public function update(Request $req, $id) {
        $validated = $req->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'position' => 'required|in:1,2,3,4,5,6',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $work_fun = WorkFun::findOrFail($id);
        $work_fun->title = $req->title;
        $work_fun->description = $req->description;
        $work_fun->position = $req->position;

        if ($req->hasFile('image') && $req->file('image')->isValid()) {
            $featured_image = $req->file('image');
    
            $dir = 'uploads/work_fun/';
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
    
            if ($work_fun->image && File::exists($work_fun->image)) {
                File::delete($work_fun->image);
            }
    
            $image_name = date('ymdHis') . '_' . $featured_image->getClientOriginalName();
            $featured_image->move($dir, $image_name);
            $work_fun->image = $dir . $image_name;
            $work_fun->image_name = $featured_image->getClientOriginalName();
        }

        if ($work_fun->save()) {
            return redirect()->route('work_fun.table')->with('success', 'Work Fun updated successfully!');
        } else {
            return redirect()->route('work_fun.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }

    public function delete($id) {
        $work_fun = WorkFun::find($id);
        if ($work_fun->delete()) {
            return redirect()->route('work_fun.table')->with('success', 'WorkFun deleted successfully!');
        } else {
            return redirect()->route('work_fun.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }
}

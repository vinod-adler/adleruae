<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AchieverController extends Controller
{
    public function create() {
        return view('admin.achiever.create');
    }

    public function table() {
        $achiever_data = Achiever::getAllAchiever();
        return view('admin.achiever.table', compact('achiever_data'));
    }
    
    public function updateSortOrder(Request $request)
    {
        foreach ($request->order as $item) {
            Achiever::where('id', $item['id'])->update([
                'sort_order' => $item['sort_order']
            ]);
        }
    
        return response()->json(['status' => true, 'message' => 'Order updated']);
    }    
    
    public function store(Request $req) {
        $validated = $req->validate([
            'name' => 'required|string',
            'position' => 'required|string',
            'category' => 'required|string',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'linkedin' => 'nullable|string',
            'place' => 'required|in:1,2,3',
            'show_rewards' => 'required|in:0,1',
        ]);

        $achiever = new Achiever();
        $achiever->name = $req->name;
        $achiever->position = $req->position;
        $achiever->category = $req->category;
        $achiever->bio = $req->bio;
        $achiever->linkedin = $req->linkedin;
        $achiever->show_rewards = $req->input('show_rewards', 0);
        $achiever->place = $req->input('place');

        $image = $req->file('image');
        if (isset($image) && $image->isValid()) {
            $imageName = $image->getClientOriginalName();
            $extension = File::extension($imageName);
            $imageNameArray = explode('.', $imageName);

            $dir = 'uploads/achievers/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $temp_file_name = trim($imageNameArray[0]);
            $newImageName = date('ymd') . $temp_file_name . '.' . $extension;
            $image->move($dir, $newImageName);
            $newImagePath = 'uploads/achievers/' . $newImageName;

            $achiever->image = $newImagePath;
        }

        if ($achiever->save()) {
            return redirect()->route('achiever.table')->with('success', 'Achiever added successfully!');
        } else {
            return redirect()->route('achiever.create')->with('error', 'Something went wrong, please try again!');
        }
    }

    public function edit($id) {
        $achiever_data = Achiever::find($id);
        return view('admin.achiever.edit', compact('achiever_data'));
    }

    public function update(Request $req, $id) {
        $validated = $req->validate([
            'name' => 'required|string',
            'position' => 'required|string',
            'category' => 'required|string',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'linkedin' => 'nullable|string',
            'place' => 'required|in:1,2,3',
            'show_rewards' => 'required|in:0,1',
        ]);

        $achiever = Achiever::find($id);
        $achiever->name = $req->name;
        $achiever->position = $req->position;
        $achiever->category = $req->category;
        $achiever->bio = $req->bio;
        $achiever->linkedin = $req->linkedin;
        $achiever->show_rewards = $req->input('show_rewards', 0);
        $achiever->place = $req->input('place');

        $image = $req->file('image');
        if (isset($image) && $image->isValid()) {
            $imageName = $image->getClientOriginalName();
            $extension = File::extension($imageName);
            $imageNameArray = explode('.', $imageName);

            $dir = 'uploads/achievers/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $temp_file_name = trim($imageNameArray[0]);
            $newImageName = date('ymd') . $temp_file_name . '.' . $extension;
            $image->move($dir, $newImageName);
            $newImagePath = 'uploads/achievers/' . $newImageName;

            $achiever->image = $newImagePath;
        }

        if ($achiever->save()) {
            return redirect()->route('achiever.table')->with('success', 'Achiever updated successfully!');
        } else {
            return redirect()->route('achiever.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }

    public function delete($id) {
        $achiever = Achiever::find($id);
        if ($achiever->delete()) {
            return redirect()->route('achiever.table')->with('success', 'Achiever deleted successfully!');
        } else {
            return redirect()->route('achiever.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }
}

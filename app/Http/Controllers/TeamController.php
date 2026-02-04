<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TeamController extends Controller
{
    public function create() {
        return view('admin.team.create');
    }

    public function table() {
        $teams_data = Team::getAllTeams();
        return view('admin.team.table', compact('teams_data'));
    }
    
    public function updateSortOrder(Request $request)
    {
        if (!is_array($request->order)) {
            return response()->json(['status' => false, 'message' => 'Invalid format']);
        }
    
        foreach ($request->order as $item) {
            if (isset($item['id'], $item['order_index'])) {
                Team::where('id', $item['id'])->update([
                    'order_index' => $item['order_index']
                ]);
            }
        }
    
        return response()->json(['status' => true, 'message' => 'Order updated']);
    }
    
    public function store(Request $req) {
        $validated = $req->validate([
            'name' => 'required|string',
            'position' => 'required|string',
            'bio' => 'nullable|string',
            'department' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'linkedin' => 'nullable|string',
        ]);

        $team = new Team();
        $team->name = $req->name;
        $team->position = $req->position;
        $team->department = $req->department;
        $team->bio = $req->bio;
        $team->linkedin = $req->linkedin;

        $image = $req->file('image');
        if (isset($image) && $image->isValid()) {
            $imageName = $image->getClientOriginalName();
            $extension = File::extension($imageName);
            $imageNameArray = explode('.', $imageName);

            $dir = 'uploads/teams/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $temp_file_name = trim($imageNameArray[0]);
            $newImageName = date('ymd') . $temp_file_name . '.' . $extension;
            $image->move($dir, $newImageName);
            $newImagePath = 'uploads/teams/' . $newImageName;

            $team->image = $newImagePath;
        }

        if ($team->save()) {
            return redirect()->route('team.table')->with('success', 'Team member added successfully!');
        } else {
            return redirect()->route('team.create')->with('error', 'Something went wrong, please try again!');
        }
    }

    public function edit($id) {
        $team_data = Team::find($id);
        return view('admin.team.edit', compact('team_data'));
    }

    public function update(Request $req, $id) {
        $validated = $req->validate([
            'name' => 'required|string',
            'position' => 'required|string',
            'department' => 'required|string',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'linkedin' => 'nullable|string',
        ]);

        $team = Team::find($id);
        $team->name = $req->name;
        $team->department = $req->department;
        $team->position = $req->position;
        $team->bio = $req->bio;
        $team->linkedin = $req->linkedin;

        $image = $req->file('image');
        if (isset($image) && $image->isValid()) {
            $imageName = $image->getClientOriginalName();
            $extension = File::extension($imageName);
            $imageNameArray = explode('.', $imageName);

            $dir = 'uploads/teams/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $temp_file_name = trim($imageNameArray[0]);
            $newImageName = date('ymd') . $temp_file_name . '.' . $extension;
            $image->move($dir, $newImageName);
            $newImagePath = 'uploads/teams/' . $newImageName;

            $team->image = $newImagePath;
        }

        if ($team->save()) {
            return redirect()->route('team.table')->with('success', 'Team member updated successfully!');
        } else {
            return redirect()->route('team.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }

    public function delete($id) {
        $team = Team::find($id);
        if ($team->delete()) {
            return redirect()->route('team.table')->with('success', 'Team member deleted successfully!');
        } else {
            return redirect()->route('team.edit', $id)->with('error', 'Something went wrong, please try again!');
        }
    }
}

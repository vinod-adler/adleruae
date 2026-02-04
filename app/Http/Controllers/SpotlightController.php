<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Spotlight;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class SpotlightController extends Controller
{
    public function create() {
    
        return view('admin.spotlight.create');
    }

    public function table() {

        $spotlight_data = Spotlight::getAllSpotlight();
        
        return view('admin.spotlight.table', compact('spotlight_data'));
    }

    public function store(Request $req) {

        $validated = $req->validate([
            'title'=>'required|string',
            'content' => 'nullable|string',
            'image' => 'required',
        ]);

        $spotlight = new Spotlight();
        $spotlight->title = $req->title;
        $spotlight->content = $req->content; 

        $featured_image = $req->file('image');
        if(isset($featured_image) && $featured_image->isValid()) {
            $featured_imageName = $featured_image->getClientOriginalName();
            $featured_imageExtention = $featured_image->getClientOriginalExtension();
            $featured_imageRealPath = $featured_image->getRealPath();
            $featured_imageSize = $featured_image->getSize();
            $featured_imageMimeType = $featured_image->getMimeType();

            $extention = File::extension($featured_imageName);

            $featured_imageNameArray = explode('.',$featured_imageName);

            $dir = 'uploads/spotlights/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $temp_file_name = trim($featured_imageNameArray[0]);
            $featured_imageNewName = date('ymd').$temp_file_name.'.'.$extention;
            $featured_image->move($dir,$featured_imageNewName);
            $featured_imageNewPath = 'uploads/spotlights/'.$featured_imageNewName;

            $spotlight->image = $featured_imageNewPath;
            $spotlight->image_name = $featured_imageName;
        }
        $spotlightAdd = $spotlight->save();

        if ($spotlightAdd) {
            return redirect()->route('spotlight.table')->with('success','Spotlight Created Successfully!');
        } else {
            return redirect()->route('spotlight.create')->with('error','Something went wrong, please try again!');
        }
    }

    public function edit($id) {

        $spotlight_data = spotlight::find($id);

        return view('admin.spotlight.edit', compact('spotlight_data'));
    }
    
    public function update(Request $req, $id) {

        $validated = $req->validate([
            'title'=>'required|string',
            'content' => 'nullable|string',
            'image' => 'required',
        ]);

        $spotlight = spotlight::find($id);
        $spotlight->title = $req->title;
        $spotlight->content = $req->content; 

        $featured_image = $req->file('image');
        if(isset($featured_image) && $featured_image->isValid()) {
            $featured_imageName = $featured_image->getClientOriginalName();
            $featured_imageExtention = $featured_image->getClientOriginalExtension();
            $featured_imageRealPath = $featured_image->getRealPath();
            $featured_imageSize = $featured_image->getSize();
            $featured_imageMimeType = $featured_image->getMimeType();

            $extention = File::extension($featured_imageName);

            $featured_imageNameArray = explode('.',$featured_imageName);

            $dir = 'uploads/spotlights/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $temp_file_name = trim($featured_imageNameArray[0]);
            $featured_imageNewName = date('ymd').$temp_file_name.'.'.$extention;
            $featured_image->move($dir,$featured_imageNewName);
            $featured_imageNewPath = 'uploads/spotlights/'.$featured_imageNewName;

            $spotlight->image = $featured_imageNewPath;
            $spotlight->image_name = $featured_imageName;
        }
        $spotlightUpdate = $spotlight->save();
        if ($spotlightUpdate) {
            return redirect()->route('spotlight.table')->with('success','Spotlight updated successfully!');
        } else {
            return redirect()->route('spotlight.edit', $id)->with('error','Something went wrong, please try again!');
        }
    }    

    public function delete($id){

        $spotlight = spotlight::find($id);

        $spotlightDelete = $spotlight->delete();
        
        if ($spotlightDelete) {
            return redirect()->route('spotlight.table')->with('success','Spotlight deleted Successfully!');
        } else {
            return redirect()->route('spotlight.edit', $id)->with('error','Something went wrong, please try again!');
        }
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blogs;

class BlogController extends Controller
{
    public function create(){
    
        return view('admin.blog.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'title'=>'required|string',
            'link' => 'required|string',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'image' => 'required',
        ]);

        $data=new Blogs();
        $data->title = $request->title;
        $data->link = $request->link;
        $data->description = $request->description; 
        $data->keywords = $request->keywords;
        if($request->hasFile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            $file->move(public_path('uploads/blogs'), $filename);

            $data->image = 'uploads/blogs/' . $filename;
        }
        $data->save();

        return redirect()->route('blog.table')->with('message','Data Inserted Successfully...!');
    }

    public function table(){
        $data=Blogs::paginate(20);
        return view('admin.blog.table',compact('data'));
    }

    public function edit($id){
        $data=Blogs::find($id);
        return view('admin.blog.edit',compact('data'));
    }

    public function update(Request $request,$id){
        $data = Blogs::find($id);
        $data->title = $request->title;
        $data->link = $request->link;
        $data->description = $request->description;
        $data->keywords = $request->keywords;

        if($request->hasFile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            $file->move(public_path('uploads/blogs'), $filename);
            $data->image = 'uploads/blogs/' . $filename;
       }
       $data->save();

        return redirect()->route('blog.table')->with('message','Data Updated Successfully ...!');
    } 

    public function delete($id){

       $data=Blogs::find($id);
       $data->delete();
    
      return redirect()->route('blog.table')->with('message','Data deleted Successfully..!');
     }

}

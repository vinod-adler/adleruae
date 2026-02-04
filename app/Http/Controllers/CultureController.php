<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CultureImage;
use App\Models\CultureVideos;
use Illuminate\Support\Facades\Storage;

class CultureController extends Controller
{
    // Culture Images
    public function create(){
    
        return view('admin.culture.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'attachment' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048'
        ]);
      
        $file = $request->file('attachment');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads/culture/image', $filename, 'public');

        $data = new CultureImage();
        $data->attachment = $path;
        $data->save();

        return redirect()->route('culture.index')->with('message','Image Inserted Successfully...!');
    }

    public function FetchCultureData(){

        $data=CultureImage::all();

        return view('admin.culture.index',compact('data'));
    }

    public function delete($id){

       $data=CultureImage::find($id);
        if ($data->attachment) {
            Storage::delete('public/' . $data->attachment);
        }
       $data->delete();
    
      return redirect()->route('culture.index')->with('message','Image deleted Successfully..!');
     }

     public function updateSortOrder(Request $request)
     {
         if (!is_array($request->order)) {
             return response()->json(['status' => false, 'message' => 'Invalid format']);
         }
     
         foreach ($request->order as $item) {
             if (isset($item['id'], $item['order_index'])) {
                CultureImage::where('id', $item['id'])->update([
                     'order_index' => $item['order_index']
                 ]);
             }
         }
     
         return response()->json(['status' => true, 'message' => 'Order updated']);
     }     
     // Culture Videos
     public function create_vid(){
    
        return view('admin.culture_vid.create');
    }

    public function store_vid(Request $request)
    {
        $request->validate([
            'attachment' => 'required|mimes:mp4,mov,avi,wmv|max:102400' // 100MB max
        ]);
      
        $file = $request->file('attachment');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads/culture/video', $filename, 'public');

        $data = new CultureVideos();
        $data->attachment = $path;
        $data->save();

        return redirect()->route('culture_vid.index')->with('message','Video Inserted Successfully...!');
    }

    public function FetchCultureVidData(){

        $data=CultureVideos::all();

        return view('admin.culture_vid.index',compact('data'));
    }
    
    public function delete_vid($id){

       $data=CultureVideos::find($id);
        if ($data->attachment) {
            Storage::delete('public/' . $data->attachment);
        }
       $data->delete();
    
      return redirect()->route('culture_vid.index')->with('message','Video deleted Successfully..!');
     }

}

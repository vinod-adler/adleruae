<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Models\BlogPost;
use App\Models\BlogCategory;

class BlogPostController extends Controller
{
    public function create() {
    
        $blog_category = BlogCategory::get();

        return view('admin.blog.create', compact('blog_category'));
    }

    public function table() {

        $blogs_data = BlogPost::getAllBlogs();
        
        return view('admin.blog.table', compact('blogs_data'));
    }

    public function store(Request $req) {

        $validated = $req->validate([
            'title'=>'required|string',
            'slug'=>'required|string',
            'content' => 'nullable|string',
            'category_id' => 'required|integer',
            'excerpt' => 'required|string',
            'is_published' => 'required',
            'featured_image' => 'required',
        ]);

        $loggedin_user_id = \Auth::user()->id;

        $blog = new BlogPost();
        $blog->title = $req->title;
        $blog->slug = $req->slug;
        $blog->content = $req->content; 
        $blog->category_id = $req->category_id;
        $blog->excerpt = $req->excerpt;
        $blog->meta_title = $req->meta_title;
        $blog->meta_description = $req->meta_description;
        $blog->is_published = $req->is_published;
        $blog->published_at = ($req->published_at != '') ? $req->published_at : NULL;
        $blog->added_by = $loggedin_user_id;

        $featured_image = $req->file('featured_image');
        if(isset($featured_image) && $featured_image->isValid()) {
            $featured_imageName = $featured_image->getClientOriginalName();
            $featured_imageExtention = $featured_image->getClientOriginalExtension();
            $featured_imageRealPath = $featured_image->getRealPath();
            $featured_imageSize = $featured_image->getSize();
            $featured_imageMimeType = $featured_image->getMimeType();

            $extention = File::extension($featured_imageName);

            $featured_imageNameArray = explode('.',$featured_imageName);

            $dir = 'uploads/blogs/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $temp_file_name = trim($featured_imageNameArray[0]);
            $featured_imageNewName = date('ymd').$temp_file_name.'.'.$extention;
            $featured_image->move($dir,$featured_imageNewName);
            $featured_imageNewPath = 'uploads/blogs/'.$featured_imageNewName;

            $blog->featured_image_name = $featured_imageName;
            $blog->featured_image_path = $featured_imageNewPath;
        }
        $blogAdd = $blog->save();

        if ($blogAdd) {
            return redirect()->route('blog.table')->with('success','Blog Created Successfully!');
        } else {
            return redirect()->route('blog.create')->with('error','Something went wrong, please try again!');
        }
    }

    public function edit($id) {

        $blog_category = BlogCategory::get();

        $blog_data = BlogPost::find($id);

        return view('admin.blog.edit', compact('blog_category', 'blog_data'));
    }
    
    public function update(Request $req, $id) {

        $validated = $req->validate([
            'title'=>'required|string',
            'slug'=>'required|string',
            'content' => 'nullable|string',
            'category_id' => 'required|integer',
            'excerpt' => 'required|string',
            'is_published' => 'required',
        ]);

        $blog = BlogPost::find($id);
        $blog->title = $req->title;
        $blog->slug = $req->slug;
        $blog->content = $req->content; 
        $blog->category_id = $req->category_id;
        $blog->excerpt = $req->excerpt;
        $blog->meta_title = $req->meta_title;
        $blog->meta_description = $req->meta_description;
        $blog->is_published = $req->is_published;
        $blog->published_at = $req->published_at;

        $featured_image = $req->file('featured_image');
        if(isset($featured_image) && $featured_image->isValid()) {
            $featured_imageName = $featured_image->getClientOriginalName();
            $featured_imageExtention = $featured_image->getClientOriginalExtension();
            $featured_imageRealPath = $featured_image->getRealPath();
            $featured_imageSize = $featured_image->getSize();
            $featured_imageMimeType = $featured_image->getMimeType();

            $extention = File::extension($featured_imageName);

            $featured_imageNameArray = explode('.',$featured_imageName);

            $dir = 'uploads/blogs/';
            if (!file_exists($dir) && !is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $temp_file_name = trim($featured_imageNameArray[0]);
            $featured_imageNewName = date('ymd').$temp_file_name.'.'.$extention;
            $featured_image->move($dir,$featured_imageNewName);
            $featured_imageNewPath = 'uploads/blogs/'.$featured_imageNewName;

            $blog->featured_image_name = $featured_imageName;
            $blog->featured_image_path = $featured_imageNewPath;
        }
        $blogUpdate = $blog->save();
        if ($blogUpdate) {
            return redirect()->route('blog.table')->with('success','Blog updated successfully!');
        } else {
            return redirect()->route('blog.edit', $id)->with('error','Something went wrong, please try again!');
        }
    }    

    public function delete($id){

        $blog = BlogPost::find($id);
        $blogDelete = $blog->delete();
        if ($blogDelete) {
            return redirect()->route('blog.table')->with('success','Blog deleted Successfully!');
        } else {
            return redirect()->route('blog.edit', $id)->with('error','Something went wrong, please try again!');
        }
    }

    // Blog Category
    public function tableBlogCategory() {

        $blogs_data = BlogCategory::getAllBlogCategory();
        
        return view('admin.blog.category', compact('blogs_data'));
    }

    public function storeBlogCategory(Request $req)
    {
        $req->validate([
            'name' => 'required'
        ]);

        BlogCategory::create([
            'name' => $req->name
        ]);

        return redirect()->back()->with('success', 'Blog Category Created Successfully!');
    }

    public function editBlogCategory($id) {

        $edit_data = BlogCategory::findOrFail($id);

        $blogs_data = BlogCategory::getAllBlogCategory();
        
        return view('admin.blog.category', compact('blogs_data','edit_data'));
    }

    public function updateBlogCategory(Request $req, $id)
    {
        $req->validate([
            'name' => 'required'
        ]);

        $category = BlogCategory::findOrFail($id);
        $category->update([
            'name' => $req->name
        ]);

        return redirect()->route('blog.category')->with('success', 'Blog Category Updated Successfully!');
    }
}


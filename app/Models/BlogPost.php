<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BlogPost extends Model
{
    use HasFactory;

    protected $table = 'blog_posts';

    public static function getAllBlogs() {
        
        $query = BlogPost::query();
        $query = $query->leftjoin('blog_category', 'blog_posts.category_id', '=', 'blog_category.id');
        $query = $query->select('blog_posts.*', 'blog_category.name as category_name');
        $res = $query->get();

        $blogs = array(); $b = 0;
        if (isset($res) && sizeof($res) > 0) {
            foreach ($res as $key => $value) {
                $blogs[$b]['id'] = $value->id;
                $blogs[$b]['title'] = $value->title;
                $blogs[$b]['slug'] = $value->slug;
                $blogs[$b]['content'] = $value->content;
                $blogs[$b]['category_id'] = $value->category_id;
                $blogs[$b]['category_name'] = $value->category_name;
                $blogs[$b]['excerpt'] = $value->excerpt;
                $blogs[$b]['meta_title'] = $value->meta_title;
                $blogs[$b]['meta_description'] = $value->meta_description;
                $blogs[$b]['featured_image_name'] = $value->featured_image_name;
                $blogs[$b]['featured_image_path'] = $value->featured_image_path;
                $blogs[$b]['is_published'] = ($value->is_published == 1) ? 'Yes' : 'No';
                $blogs[$b]['published_at'] = ($value->published_at != '') ? date('d-m-Y', strtotime($value->published_at)) : '';
                $blogs[$b]['added_by'] = $value->added_by;
                $blogs[$b]['created_at'] = date('d-m-Y h:i A', strtotime($value->created_at));
                $b++;
            }
        }

        return $blogs;
    }
    
    public static function getAllPublishedBlogs($category_id = null)
    {
        $query = BlogPost::query();
        $query = $query->leftJoin('blog_category', 'blog_posts.category_id', '=', 'blog_category.id');
        $query = $query->select('blog_posts.*', 'blog_category.name as category_name');
        $query = $query->where('blog_posts.is_published', 1);
        $query = $query->whereDate('blog_posts.published_at', '<=', now());
        if (!is_null($category_id)) {
            $query->where('blog_posts.category_id', $category_id);
        }
    
        $query = $query->orderBy('blog_posts.published_at', 'desc');
    
        return $query->paginate(3); 
    }
    
    public static function getBlogDetailsById($slug)
    {
        $query = BlogPost::query();
        $query = $query->leftJoin('blog_category', 'blog_posts.category_id', '=', 'blog_category.id');
        $query = $query->select('blog_posts.*', 'blog_category.name as category_name');
        $query = $query->where('blog_posts.slug', $slug);

        return $query->firstOrFail();
    }
    
    public static function getRelatedBlogs($category_id, $current_blog_id, $limit = 2)
    {
        $query = BlogPost::query();
        $query = $query->leftJoin('blog_category', 'blog_posts.category_id', '=', 'blog_category.id');
        $query = $query->select('blog_posts.*', 'blog_category.name as category_name');
        $query = $query->where('blog_posts.is_published', 1);
        $query = $query->whereDate('blog_posts.published_at', '<=', now());
        $query = $query->where('blog_posts.category_id', $category_id);
        $query = $query->where('blog_posts.id', '!=', $current_blog_id);
        $query = $query->inRandomOrder();
        $query = $query->limit($limit);
    
        return $query->get();
    }
    
    public static function getLatestBlogs($limit = 4)
    {
        $query = BlogPost::query();
        $query = $query->leftJoin('blog_category', 'blog_posts.category_id', '=', 'blog_category.id');
        $query = $query->select('blog_posts.*', 'blog_category.name as category_name');
        $query = $query->where('blog_posts.is_published', 1);
        $query = $query->whereDate('blog_posts.published_at', '<=', now()); 
        $query = $query->orderBy('blog_posts.published_at', 'desc');
        $query = $query->limit($limit);
    
        return $query->get();
    }
}

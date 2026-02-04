<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spotlight extends Model
{
    protected $table = 'spotlight';

    protected $fillable = [
        'title',
        'image',
        'image_name',
        'content',
    ];

    public static function getAllSpotlight() {
        
        $query = Spotlight::query();
        $query = $query->select('spotlight.*');
        $res = $query->get();

        $blogs = array(); $b = 0;
        if (isset($res) && sizeof($res) > 0) {
            foreach ($res as $key => $value) {
                $blogs[$b]['id'] = $value->id;
                $blogs[$b]['title'] = $value->title;
                $blogs[$b]['content'] = $value->content;
                $blogs[$b]['image'] = $value->image;
                $blogs[$b]['image_name'] = $value->image_name;
                $b++;
            }
        }

        return $blogs;
    }
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achiever extends Model
{
    protected $table = 'achiever'; 

    protected $fillable = [
        'name',
        'position',
        'category',
        'image',
        'linkedin',
        'bio',
        'place',
        'show_rewards',
        'sort_order',
    ];

    public static function getAllAchiever() {

        $res = Achiever::select('achiever.*')->orderBy('sort_order')->get();

        $achiever = array(); 
        $t = 0;
        if (isset($res) && sizeof($res) > 0) {
            foreach ($res as $key => $value) {
                $achiever[$t]['id'] = $value->id;
                $achiever[$t]['name'] = $value->name;
                $achiever[$t]['category'] = $value->category;
                $achiever[$t]['position'] = $value->position;
                $achiever[$t]['image'] = $value->image;
                $achiever[$t]['featured_image_name'] = basename($value->image);
                $achiever[$t]['linkedin'] = $value->linkedin;
                $achiever[$t]['bio'] = $value->bio;
                $achiever[$t]['show_rewards'] = $value->show_rewards;
                $achiever[$t]['created_at'] = ($value->created_at != '') ? date('d-m-Y h:i A', strtotime($value->created_at)) : '';
                $achiever[$t]['updated_at'] = ($value->updated_at != '') ? date('d-m-Y h:i A', strtotime($value->updated_at)) : '';
                $t++;
            }
        }

        return $achiever;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkFun extends Model
{
    public $table = "work_fun";

    protected $fillable = ['title', 'image', 'image_name', 'description', 'position'];

    public static function getAllWorkFun() {
        $query = WorkFun::query();
        $query = $query->select('work_fun.*');
        $res = $query->get();

        $work_fun = array(); 
        $t = 0;
        if (isset($res) && sizeof($res) > 0) {
            foreach ($res as $key => $value) {
                $work_fun[$t]['id'] = $value->id;
                $work_fun[$t]['title'] = $value->title;
                $work_fun[$t]['description'] = $value->description;
                $work_fun[$t]['position'] = $value->position;
                $work_fun[$t]['image'] = $value->image;
                $work_fun[$t]['image_name'] = $value->image_name;
                 $t++;
            }
        }

        return $work_fun;
    }
}

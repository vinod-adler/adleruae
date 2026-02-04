<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    use HasFactory;

    protected $table = 'teams'; 

    protected $fillable = [
        'name',
        'position',
        'department',
        'image',
        'linkedin',
        'bio',
        'order_index',
    ];

    public static function getAllTeams() {
        
        $department_map = [
            '0' => 'Core Team',
            '1' => 'HR Recruitment',
            '2' => 'HR Excellence',
            '3' => 'Operations',
            '4' => 'Strategy',
        ];
    
        $res = Team::select('teams.*')->orderBy('order_index')->get();

        $teams = array(); 
        $t = 0;
        if (isset($res) && sizeof($res) > 0) {
            foreach ($res as $key => $value) {
                $teams[$t]['id'] = $value->id;
                $teams[$t]['name'] = $value->name;
                $teams[$t]['position'] = $value->position;
                $teams[$t]['department'] = isset($department_map[$value->department]) ? $department_map[$value->department] : 'N/A';
                $teams[$t]['image'] = $value->image;
                $teams[$t]['featured_image_name'] = basename($value->image);
                $teams[$t]['linkedin'] = $value->linkedin;
                $teams[$t]['bio'] = $value->bio;
                $teams[$t]['created_at'] = ($value->created_at != '') ? date('d-m-Y h:i A', strtotime($value->created_at)) : '';
                $teams[$t]['updated_at'] = ($value->updated_at != '') ? date('d-m-Y h:i A', strtotime($value->updated_at)) : '';
                $t++;
            }
        }

        return $teams;
    }
}

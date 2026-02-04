<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = ['name', 'email'];

    public static function getSubscribers()
    {
        return self::orderBy('created_at', 'desc')->get();
    }
}

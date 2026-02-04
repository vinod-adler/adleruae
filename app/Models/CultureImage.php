<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CultureImage extends Model
{
    protected $table = 'culture_images'; 

    protected $fillable = [
        'order_index',
        'attachment',       
    ];
}

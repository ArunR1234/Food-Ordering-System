<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class menu extends Model
{
     protected $fillable = ['name', 'category', 'image', 'price', 'user_id'];
}

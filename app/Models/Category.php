<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;

    // a category has many blogs
    public function users(){
        return $this->hasMany(Blog::class);
    }
}

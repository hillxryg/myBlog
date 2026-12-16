<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public $timestamps = false;

    // a tag belongs to many users
    public function users(){
        return $this->belongsToMany(User::class);
    }
}

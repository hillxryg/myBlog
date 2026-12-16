<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    public $timestamps = false;

    // a status belongs to many users
    public function users(){
        return $this->hasMany(User::class);
    }
}

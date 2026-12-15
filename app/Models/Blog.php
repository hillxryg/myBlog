<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description'
    ];

    // a blog belongs to 1 user
    public function user(){
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    // a blog has 1 category
    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }

    // a blog can have many tags
    public function tags(){
        return $this->belongsToMany(Tag::class);
    }

}

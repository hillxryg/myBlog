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
        'description',
        'body',
    ];

    // a blog belongs to 1 user
    public function user(){
        return $this->belongsTo(User::class)->withTrashed();
    }

    // a blog has 1 category
    public function category(){
        return $this->belongsTo(Category::class);
    }

    // a blog can have many tags
    public function tags(){
        return $this->belongsToMany(Tag::class, 'blog_tag');
    }

    // a blog can have many comments
    public function comments(){
        return $this->hasMany(Comment::class);
    }
}

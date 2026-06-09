<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Str;

class FactBlog extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function($blog){
            $blog->blog_slug = Str::slug(trim($blog->blog_title));
        });
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}

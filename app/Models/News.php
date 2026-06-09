<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    use SoftDeletes;

    protected $table = "news";

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($news){
            $news->news_slug = Str::slug(trim($news->news_headline));
        });
    }
}

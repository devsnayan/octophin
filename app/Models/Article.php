<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Str;

class Article extends Model
{
    use SoftDeletes;
    
    protected $guarded = [];


    protected static function boot(){
        parent::boot();

        static::creating(function ($article){
            $article->article_slug = Str::slug(trim($article->article_title));
        });
    }


    public function magazine(){
        return $this->belongsTo(Magazine::class);
    }

    public function publisher(){
        return $this->belongsTo(User::class, 'publisher_id');
    }
}

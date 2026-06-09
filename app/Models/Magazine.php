<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Magazine extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($magazine){
            $magazine->magazine_slug = Str::slug(trim($magazine->magazine_title));
        });
    }

    public function articles(){
        return $this->hasMany(Article::class,'magazine_id');
    }
}

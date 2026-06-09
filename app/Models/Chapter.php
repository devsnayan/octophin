<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Str;

class Chapter extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($chapter){
            $chapter->chapter_slug = Str::slug(trim($chapter->chapter_name));
        });
    }
}

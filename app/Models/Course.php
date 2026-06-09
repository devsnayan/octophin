<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($course){
            $course->course_slug = Str::slug(trim($course->course_title));
        });
    }

    public function all_classes(){
        return $this->hasMany(Classes::class);
    }
}

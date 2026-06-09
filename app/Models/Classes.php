<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Classes extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($class){
            $class->class_slug = Str::slug(trim($class->class_title));
        });
    }


    public function course(){
        return $this->belongsTo(Course::class);
    }
}

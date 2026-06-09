<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Exam extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($exam){
            $exam->exam_slug = Str::slug(trim($exam->exam_title));
        });
    }

    public function questions(){
        return $this->hasMany(Question::class);
    }

    public function options(){
        return $this->hasMany(Option::class);
    }

    public function course(){
        return $this->belongsTo(Course::class);
    }
}

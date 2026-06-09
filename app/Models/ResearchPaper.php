<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ResearchPaper extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($paper){
            $paper->paper_slug = Str::slug(trim($paper->paper_title));
        });
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class FactContent extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function($content){
            $content->content_slug = Str::slug(trim($content->content_name));
        });
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}

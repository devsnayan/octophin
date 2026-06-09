<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Str;

class Body extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected static function boot(){
        parent::boot();

        static::creating(function ($body){
            $body->body_slug = Str::slug(trim($body->octophin_body));
        });
    }
}

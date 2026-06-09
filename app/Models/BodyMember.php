<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BodyMember extends Model
{
    use SoftDeletes;

    protected $guarded = [];


    public function body(){
        return $this->belongsTo(Body::class);
    }
}

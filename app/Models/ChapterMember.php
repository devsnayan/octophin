<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChapterMember extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function chapter(){
        return $this->belongsTo(Chapter::class);
    }
    

    public function member(){
        return $this->belongsTo(User::class,'user_id');
    }
}

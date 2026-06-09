<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Result extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function exam_in_result(){
        return $this->belongsTo(Exam::class);
    }

    public function student_in_result(){
        return $this->belongsTo(User::class,'student_id');
    }
}

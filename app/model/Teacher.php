<?php

namespace app\model;

use think\Model;

class Teacher extends Model
{
    protected $table = 'teacher';
    
    protected $autoWriteTimestamp = true;
    
    public function activities()
    {
        return $this->belongsToMany(Activity::class, 'activity_teacher');
    }
    
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
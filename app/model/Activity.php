<?php

namespace app\model;

use think\Model;

class Activity extends Model
{
    protected $table = 'activity';
    
    protected $autoWriteTimestamp = true;
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'activity_teacher');
    }
    
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
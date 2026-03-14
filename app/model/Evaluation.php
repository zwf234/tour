<?php

namespace app\model;

use think\Model;

class Evaluation extends Model
{
    protected $table = 'evaluation';
    
    protected $autoWriteTimestamp = true;
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
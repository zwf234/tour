<?php

namespace app\model;

use think\Model;

class Insurance extends Model
{
    protected $table = 'insurance';
    
    protected $autoWriteTimestamp = true;
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
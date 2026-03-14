<?php

namespace app\model;

use think\Model;

class Commission extends Model
{
    protected $table = 'commission';
    
    protected $autoWriteTimestamp = true;
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
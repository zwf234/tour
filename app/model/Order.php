<?php

namespace app\model;

use think\Model;

class Order extends Model
{
    protected $table = 'order';
    
    protected $autoWriteTimestamp = true;
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
    
    public function insurance()
    {
        return $this->hasOne(Insurance::class);
    }
    
    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
}
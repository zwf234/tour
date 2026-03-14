<?php

namespace app\model;

use think\Model;

class User extends Model
{
    protected $table = 'user';
    
    protected $autoWriteTimestamp = true;
    
    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }
    
    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
}
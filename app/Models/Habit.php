<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    protected $fillable = [ 
        'title',
        'description',
        'frequency',
        'color' ,
        'target_days',
        'is_active',
         'user_id',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}

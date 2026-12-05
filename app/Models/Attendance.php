<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
      protected $table = 'attendance';
    protected $fillable = ['user_id', 'date', 'status'];

    
    
    public function user() : BelongsTo{
        return $this->belongsTo(User::class);
    }
    
}

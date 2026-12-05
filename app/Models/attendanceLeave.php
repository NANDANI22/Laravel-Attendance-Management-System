<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class attendanceLeave extends Model
{
    protected $table = 'attendance_request';
    //
    protected $fillable = [
        'user_id',
        'leave_date',
        'reason',
        'status'
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}
}

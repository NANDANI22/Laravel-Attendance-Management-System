<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YearlyHoliday extends Model
{
    protected $table = 'yearly_holidays';

    protected $fillable = [
        'date',
        'reason'
    ];
}

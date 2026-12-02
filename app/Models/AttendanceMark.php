<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceMark extends Model
{
    protected $table = 'attendance_marks';

    protected $fillable = ['person', 'for_date', 'present', 'late'];

    protected $casts = ['for_date' => 'date', 'present' => 'boolean', 'late' => 'boolean'];
}

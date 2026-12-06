<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceSummaries extends Model
{
    use SoftDeletes;

    protected $table = 'attendance_summaries';

    protected $fillable = [
        'emp_id',
        'work_date',
        'shift_id',
        'shift_code',
        'scheduled_start',
        'scheduled_end',
        'actual_in',
        'actual_out',
        'worked_hours',
        'location',
        'on_type',
        'off_type',
        'late_min',
        'early_late',
        'leave_type',
        'no_of_days',
        'leave_id',
        'status',
        'approved',
        'deleted_at',
    ];
}
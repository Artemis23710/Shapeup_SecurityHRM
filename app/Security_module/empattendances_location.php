<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class empattendances_location extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[
        'empattendances_id', 'emp_id','shift_id','customerbranch_id', 
        'attendance_date','shift_hours','special_ot_hours'
    ];
}

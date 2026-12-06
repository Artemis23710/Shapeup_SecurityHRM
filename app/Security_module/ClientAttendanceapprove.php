<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class ClientAttendanceapprove extends Model
{
    protected $table = 'cilentapproveattenadnce';
    protected $primaryKey = 'id';

    protected $fillable =[
        'clientbranchid', 'clientrequest_id',  'attenance_month', 'employee_id', 'epf_no', 'serviceno', 
        'total_work_shift', 'client_approve_workshift', 'total_leave', 'total_absent', 'total_ot_hours', 
        'client_approve_othours','total_shift_hours', 'status', 'approved_by'
    ];
}

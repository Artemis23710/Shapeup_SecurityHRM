<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class ClientAttendanceapprove_details extends Model
{
    protected $table = 'cilentapproveattenadnce_details';
    protected $primaryKey = 'id';

    protected $fillable =[
        'cilentapproveattenadnceID', 'rank_id', 'attendance_count', 'extra_ot','status'
    ];
}

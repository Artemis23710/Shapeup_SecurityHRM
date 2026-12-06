<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class Customerrequest_ratedetail extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[

        'customerrequest_id', 'job_title_id', 'rate_type','value','status',
         'create_by', 'update_by'
    ];
}

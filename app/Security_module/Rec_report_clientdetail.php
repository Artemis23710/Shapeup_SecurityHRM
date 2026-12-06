<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class Rec_report_clientdetail extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[

        'officer_name', 'appointment', 'client_tel_no','rec_report_id', 'status',
         'create_by', 'update_by'
    ];
}

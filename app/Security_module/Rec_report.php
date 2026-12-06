<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class Rec_report extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[

        'company_name','fax_no','address','address_of_site','tel_no','attachment1','attachment2','present_deployment','attachment3','threats','available_fire_resources',
        'accommadation','waterandlight','toiletfacilities','food','additionaldetails','investigationofficername','investigationofficerdesignation',
        'status','approve_status', 'approve_01', 'approve_01_time','approve_01_by',
        'approve_02', 'approve_02_time','approve_02_by',
        'approve_03', 'approve_03_time','approve_03_by',
         'create_by', 'update_by'
    ];
}

<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class Newbusinessproposal extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[

        'document_no','employee_id','date','client_name','client_address','fromdate','todate','holidays','special_holidays','sscl_precentage','vat_precentage','status','quotation_issue_status','quotation_approvel_status','cadre_issue_status','approve_status', 'approve_01', 'approve_01_time','approve_01_by',
        'approve_02', 'approve_02_time','approve_02_by',
        'approve_03', 'approve_03_time','approve_03_by',
         'create_by', 'update_by'
    ];
}

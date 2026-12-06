<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class Rec_report_rankdetail extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[

        'rec_report_id', 'job_title_id', 'present_rate_rank_wise','proposed_rate_rank_wise','proposed_pay_rank_wise', 'status',
         'create_by', 'update_by'
    ];
}

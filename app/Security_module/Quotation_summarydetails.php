<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class Quotation_summarydetails extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[

        'quotation_id', 'monthly_price', 'yearly_price','period_price','monthly_sscl_amount','yearly_sscl_amount','period_sscl_amount', 'monthly_vat_amount', 'yearly_vat_amount', 'period_vat_amount','monthly_final_price','yearly_final_price','period_final_price','period_month_count','status',
         'create_by', 'update_by'
    ];
}
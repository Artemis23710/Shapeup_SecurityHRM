<?php

namespace App\Security_module;

use Illuminate\Database\Eloquent\Model;

class Newbusinessproposal_summarydetail extends Model
{
    protected $primarykey = 'id';

    protected $fillable =[

        'newbusinessproposals_id', 'monthly_price', 'yearly_price','period_price','monthly_sscl_amount','yearly_sscl_amount','period_sscl_amount', 'monthly_vat_amount', 'yearly_vat_amount', 'period_vat_amount','monthly_final_price','yearly_final_price','period_final_price','mothly_sales', 
        'yearly_sales', 'period_sales', 'monthly_cost','yearly_cost','period_cost','monthly_gross_profit','yearly_gross_profit','period_gross_profit','period_month_count','status',
         'create_by', 'update_by'
    ];
}
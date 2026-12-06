<?php

namespace App\Settings;

use Illuminate\Database\Eloquent\Model;

class CompanyMobileAppConfig extends Model
{
    protected $table = 'company_mobile_app_config';

    protected $fillable = [
        'company_id',
        'role_id',
        'menu_title',
        'permission_status',
    ];
}
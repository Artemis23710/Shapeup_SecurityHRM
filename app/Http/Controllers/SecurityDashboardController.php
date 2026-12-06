<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SecurityDashboardController extends Controller
{
     public function index()
    {

    return view('Dashboard.security');
    }
}

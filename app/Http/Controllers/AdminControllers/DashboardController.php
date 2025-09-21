<?php

namespace App\Http\Controllers\AdminControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    
}

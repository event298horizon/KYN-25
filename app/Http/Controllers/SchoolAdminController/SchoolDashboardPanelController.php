<?php

namespace App\Http\Controllers\SchoolAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class SchoolDashboardPanelController extends Controller
{

    public function schoolDashboard()
    {
        return view('panels.schoolAdminPanel.panelPages.schoolDashboardPanel');
    }
}

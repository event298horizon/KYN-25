<?php

namespace App\Http\Controllers\EducatorAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class EducatorDashboardPanelController extends Controller
{

    public function educatorDashboard()
    {
        return view('panels.educatorAdminPanel.panelPages.educatorDashboardPanel');
    }
}

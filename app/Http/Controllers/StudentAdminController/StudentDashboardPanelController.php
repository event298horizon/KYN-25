<?php

namespace App\Http\Controllers\StudentAdminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class StudentDashboardPanelController extends Controller
{

    public function studentDashboard()
    {
        return view('panels.studentAdminPanel.panelPages.studentDashboardPanel');
    }
}

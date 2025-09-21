<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class APLearnersController extends Controller
{

    public function learnersPanel()
    {
        return view('panels.adminPanel.panelPages.learners');
    }
}

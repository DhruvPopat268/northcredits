<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;


class DashboardController extends BaseController
{
    public $pageTitle = ['s' => 'Dashboard', 'p' => 'Dashboard'];

    /*
     * Display a view
     * Method GET
     */
    public function index()
    {

        $viewData = [];
    	return view('admin.dashboard.show',[
            'title' => $this->pageTitle['p'],
            'viewData' => json_encode($viewData),
        ]);
    }


}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ServiceResponse;
use App\Models\CustomerContactBook;
use Illuminate\Http\Request;
use Validator;

class PhoneBookController extends BaseController
{
    public $pageTitle = ['s' => 'Phone Book', 'p' => 'Phone Books'];

    /**
     * Display a view
     * Method GET
     */
    public function index($customerId = null) {

        $viewData = [
            'pageTitle' => $this->pageTitle,
            'routes' => [
                'show' => route('phone.books.show'),
            ],
            'customerId' => $customerId,
            'breadcrumbs' => [ /*['label' => 'Dashboard', 'route' => route('dashboard')]*/ ],
        ];

    	return view('admin.common-list', [
            'title' => $this->pageTitle['p'],
            'jsController' => 'phoneBookCtrl',
            'viewData' => json_encode($viewData),
        ]);
    }

    /**
     * Get data list.
     * Method POST
     */
    public function show(Request $request) {
        $response = new ServiceResponse();
        $reqData = $request->all();
        $pageData = [];
        $query = CustomerContactBook::with('customer');

        // Apply filters [
        $query = $this->applyFilters($query, $reqData['dataTableFields'], $reqData['dataTableCommonSearch']);
        // ] Apply filters

        //$query = $query->where('is_admin', 0);

        // Apply execution [
        list($isFound, $records, $reqData, $pageData) = $this->applyExecution($query, $reqData, $pageData);
        // Apply execution [

        if ($isFound) {
            $index = $reqData['startIndex']+1;
            foreach ($records as $i => $row) {
                $row['index'] = $index++;
                $row['customer_name'] = !empty($row['customer']) ? $row['customer']['first_name'].' '.$row['customer']['last_name'] : '';
                $records[$i] = $row;
            }
        }

        $pageData['filteredData'] = $records;

        $response->Data = $pageData;
        $response->IsSuccess = true;
        return $this->GetJsonResponse($response);
    }



}

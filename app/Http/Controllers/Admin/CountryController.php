<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ServiceResponse;
use App\Models\Country;
use App\Models\TimeZone;
use Illuminate\Http\Request;
use Validator;

class CountryController extends BaseController
{
    public $pageTitle = ['s' => 'Country', 'p' => 'Countries'];

    /**
     * Display a view
     * Method GET
     */
    public function index() {

        $timeZones = TimeZone::select('id', 'title', 'utc_offset')->orderBy('title')->get()->toArray();
        $viewData = [
            'pageTitle' => $this->pageTitle,
            'routes' => [
                'show' => route('countries.show'),
                'store' => route('country.store'),
                'destroy' => route('country.destroy'),
            ],
            'breadcrumbs' => [ /*['label' => 'Dashboard', 'route' => route('dashboard')]*/],
            'timeZones' => $timeZones,
        ];

        return view('admin.common-list', [
            'title' => $this->pageTitle['p'],
            'jsController' => 'countryCtrl',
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
        $query = Country::with('timeZone');

        // Apply filters [
        $query = $this->applyFilters($query, $reqData['dataTableFields'], $reqData['dataTableCommonSearch']);
        // ] Apply filters

        //$query = $query->where('is_admin', 0);

        // Apply execution [
        list($isFound, $records, $reqData, $pageData) = $this->applyExecution($query, $reqData, $pageData);
        // Apply execution [

        if ($isFound) {
            $index = $reqData['startIndex'] + 1;
            foreach ($records as $i => $row) {
                $row['index'] = $index++;
                $row['time_zone_name'] = !empty($row['time_zone']['title']) ? $row['time_zone']['title'] : '';
                $records[$i] = $row;
            }
        }

        $pageData['filteredData'] = $records;

        $response->Data = $pageData;
        $response->IsSuccess = true;
        return $this->GetJsonResponse($response);
    }

    /**
     * Save or Update record
     * Method POST
     */
    public function store(Request $request) {
        $reqData = $request->all();
        $response = new ServiceResponse();
        $id = !empty($reqData['id']) ? $reqData['id'] : 0;

        // Check validation [
        $validation = [
            'name' => 'required | max: 255 | unique:countries,name,' . $id . ',id',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $record = $id > 0 ? Country::find($id) : new Country;

        $record->time_zone_id = getValue($reqData, 'time_zone_id');
        $record->name = getValue($reqData, 'name');
        $record->iso3 = getValue($reqData, 'iso3');
        $record->phone_code = getValue($reqData, 'phone_code');
        $record->currency = getValue($reqData, 'currency');
        $record->currency_symbol = getValue($reqData, 'currency_symbol');
        $record->is_active = getValue($reqData, 'is_active', 't', 0);

        $record->save();
        $response->IsSuccess = true;
        $response->Message = $id > 0 ? $this->pageTitle['s'] . ' updated successfully.' : $this->pageTitle['s'] . ' added successfully.';
        return $this->GetJsonResponse($response);
    }

    /**
     * Delete record
     * Method POST
     **/
    public function destroy(Request $request) {

        $response = new ServiceResponse();

        $response->Message = 'This module is pending :)';
        return $this->GetJsonResponse($response);

        $reqData = $request->all();
        $id = !empty($reqData['id']) ? $reqData['id'] : 0;

        // Check validation [
        $validator = Validator::make($reqData, [
            'id' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $record = Country::find($id);

        if (empty($record)) {
            $response->Message = 'The data is invalid.';
            return $this->GetJsonResponse($response);
        }

        $record->delete();
        $response->IsSuccess = true;
        $response->Message = $this->pageTitle['s'] . ' deleted successfully.';
        return $this->GetJsonResponse($response);
    }


}

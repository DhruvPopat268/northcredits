<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ServiceResponse;
use App\Models\CarMake;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Validator;

class CarModelController extends BaseController
{
    public $pageTitle = ['s' => 'Car Model', 'p' => 'Car Models'];

    /**
     * Display a view
     * Method GET
     */
    public function index() {

        $carModels = CarMake::select('id', 'name')->where('is_active', 1)->get()->toArray();
        $viewData = [
            'pageTitle' => $this->pageTitle,
            'routes' => [
                'show' => route('car.models.show'),
                'store' => route('car.model.store'),
                'destroy' => route('car.model.destroy'),
            ],
            'breadcrumbs' => [ /*['label' => 'Dashboard', 'route' => route('dashboard')]*/ ],
            'carModels' => $carModels,
        ];

    	return view('admin.car-model.list', [
            'title' => $this->pageTitle['p'],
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
        $query = CarModel::with('carMake');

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
                $row['car_make_name'] = !empty($row['car_make']['name']) ? $row['car_make']['name'] : '';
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
                'name' => 'required | max: 255',
                'car_make_id' => 'required',
            ];

            $validator = Validator::make($reqData, $validation);

            if ($validator->fails()) {
                $response->Message = $this->getValidationMessagesFormat($validator->messages());
                return $this->GetJsonResponse($response);
            }
            // ] Check validation

        $record = $id > 0 ? CarModel::find($id) : new CarModel;

        $record->name = getValue($reqData, 'name');
        $record->car_make_id = getValue($reqData, 'car_make_id');
        $record->is_active = getValue($reqData, 'is_active', 't', 0);

        $record->save();
        $response->IsSuccess = true;
        $response->Message =  $id > 0 ? $this->pageTitle['s'].' updated successfully.' : $this->pageTitle['s'].' added successfully.';
        return $this->GetJsonResponse($response);
    }

    /**
     * Delete record
     * Method POST
     **/
    public function destroy(Request $request) {

        $response = new ServiceResponse();

        $response->Message =  'This module is pending :)';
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

        $record = CarModel::find($id);

        if(empty($record)){
            $response->Message =  'The data is invalid.';
            return $this->GetJsonResponse($response);
        }

        $record->delete();
        $response->IsSuccess = true;
        $response->Message =  $this->pageTitle['s'].' deleted successfully.';
        return $this->GetJsonResponse($response);
    }




}

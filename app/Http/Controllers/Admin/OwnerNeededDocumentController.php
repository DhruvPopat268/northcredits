<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ServiceResponse;
use App\Models\OwnerNeededDocument;
use Illuminate\Http\Request;
use Validator;

class OwnerNeededDocumentController extends BaseController
{
    public $pageTitle = ['s' => 'Owner Needed Document', 'p' => 'Owner Needed Documents'];

    /**
     * Display a view
     * Method GET
     */
    public function index() {

        $viewData = [
            'pageTitle' => $this->pageTitle,
            'routes' => [
                'show' => route('owner.needed.documents.show'),
                'store' => route('owner.needed.document.store'),
                'destroy' => route('owner.needed.document.destroy'),
            ],
            'breadcrumbs' => [ /*['label' => 'Dashboard', 'route' => route('dashboard')]*/],
        ];

        return view('admin.owner-needed-document.list', [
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
        $query = OwnerNeededDocument::query();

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
            'name' => 'required | max: 255 | unique:owner_needed_documents,name,' . $id . ',id',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $record = $id > 0 ? OwnerNeededDocument::find($id) : new OwnerNeededDocument;

        $record->name = getValue($reqData, 'name');
        $record->is_expiry_date = getValue($reqData, 'is_expiry_date', 't', 0);
        $record->is_identify_number = getValue($reqData, 'is_identify_number', 't', 0);
        $record->identify_number_key = getValue($reqData, 'identify_number_key');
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

        $record = OwnerNeededDocument::find($id);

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

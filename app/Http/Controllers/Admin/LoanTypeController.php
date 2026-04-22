<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Infrastructure\AppConstant;
use App\Infrastructure\ServiceResponse;
use App\Models\LoanDocument;
use App\Models\LoanDocumentMap;
use App\Models\LoanEligibllityCriteria;
use App\Models\LoanEligibllityCriteriaMap;
use App\Models\LoanType;
use Illuminate\Http\Request;
use Validator;

class LoanTypeController extends BaseController
{
    public $pageTitle = ['s' => 'Loan Type', 'p' => 'Loan Types'];

    /**
     * Display a view
     * Method GET
     */
    public function index()
    {
        $loanEligibilityCriteria = LoanEligibllityCriteria::select('id', 'name')->get()->toArray();
        if (!empty($loanEligibilityCriteria)) ;
        {
            foreach ($loanEligibilityCriteria as $i => $row) {
                $loanEligibilityCriteria[$i]['is_selected'] = 0;
            }
        }

        $loanDocument = LoanDocument::select('id', 'name')->get()->toArray();
        if (!empty($loanDocument)) ;
        {
            foreach ($loanDocument as $i => $row) {
                $loanDocument[$i]['is_selected'] = 0;
            }
        }

        $viewData = [
            'pageTitle' => $this->pageTitle,
            'routes' => [
                'show' => route('loan.types.show'),
                'store' => route('loan.type.store'),
                'destroy' => route('loan.type.destroy'),
            ],
            'employeeTypes' => AppConstant::$employeeType,
            'tenureDays' => AppConstant::$tenureDays,
            'interestRateDivider' => AppConstant::$interestRateDivider,
            'loanEligibilityCriteria' => $loanEligibilityCriteria,
            'loanDocument' => $loanDocument,
            'breadcrumbs' => [ /*['label' => 'Dashboard', 'route' => route('dashboard')]*/],
        ];

        return view('admin.common-list', [
            'title' => $this->pageTitle['p'],
            'jsController' => 'loanTypeCtrl',
            'viewData' => json_encode($viewData),
        ]);
    }

    /**
     * Get data list.
     * Method POST
     */
    public function show(Request $request)
    {
        $response = new ServiceResponse();
        $reqData = $request->all();
        $pageData = [];
        $query = LoanType::with([
            'loanDocumentMap' => function ($q) {

            }, 'loanEligibilityCriteriaMap' => function ($q) {

            }
        ]);

        // Apply filters [
        $query = $this->applyFilters($query, $reqData['dataTableFields'], $reqData['dataTableCommonSearch']);
        // ] Apply filters

        //$query = $query->where('is_admin', 0);

        // Apply execution [
        list($isFound, $records, $reqData, $pageData) = $this->applyExecution($query, $reqData, $pageData);
        // Apply execution [

        if ($isFound) {

            $loanEligibilityCriteria = LoanEligibllityCriteria::select('id', 'name')->get()->toArray();
            if (!empty($loanEligibilityCriteria)) ;
            {
                foreach ($loanEligibilityCriteria as $i => $row) {
                    $loanEligibilityCriteria[$i]['is_selected'] = 0;
                }
            }

            $loanDocument = LoanDocument::select('id', 'name')->get()->toArray();
            if (!empty($loanDocument)) ;
            {
                foreach ($loanDocument as $i => $row) {
                    $loanDocument[$i]['is_selected'] = 0;
                }
            }

            $index = $reqData['startIndex'] + 1;
            foreach ($records as $i => $row) {
                $newLoanDocument = $loanDocument;
                if (!empty($row['loan_document_map']) && !empty($newLoanDocument)) ;
                {
                    $loanDocumentMapId = array_column($row['loan_document_map'], 'loan_document_id');
                    foreach ($newLoanDocument as $ld => $loanDocumentRow) {
                        $loanDocumentRow['is_selected'] = in_array($loanDocumentRow['id'], $loanDocumentMapId);
                        $newLoanDocument[$ld] = $loanDocumentRow;
                    }
                }

                $newLoanEligibilityCriteria = $loanEligibilityCriteria;
                if (!empty($row['loan_eligibility_criteria_map']) && !empty($newLoanEligibilityCriteria)) ;
                {
                    $loanEligibilityCriteriaMapId = array_column($row['loan_eligibility_criteria_map'], 'loan_eligibllity_criteria_id');
                    foreach ($newLoanEligibilityCriteria as $le => $loanEligibilityCriteriaRow) {
                        $newLoanEligibilityCriteria[$le]['is_selected'] = in_array($loanEligibilityCriteriaRow['id'], $loanEligibilityCriteriaMapId);
                    }
                }
                $row['index'] = $index++;
                $row['loan_eligibility_criteria'] = $newLoanEligibilityCriteria;
                $row['loan_document'] = $newLoanDocument;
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
    public function store(Request $request)
    {
        $reqData = $request->all();
        $response = new ServiceResponse();
        $id = !empty($reqData['id']) ? $reqData['id'] : 0;
//        dd($reqData);

        // Check validation [
        $validation = [
            'name' => 'required | max: 255 | unique:loan_types,name,' . $id . ',id',
            'description' => 'required',
            'amount' => 'required',
            'interest_rate' => 'required',
            'tenure_month' => 'required',
            'tenure_days' => 'required',
            'total_interest' => 'required',
            'insurance_premium' => 'required',
            'installments' => 'required',
            'process_fees' => 'required',
            'loan_sign_fees' => 'required',
            'gst' => 'required',
            'gst_amount' => 'required',
            'transfer_to_bank' => 'required',
            'employee_types' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $record = $id > 0 ? LoanType::find($id) : new LoanType;

        $record->name = getValue($reqData, 'name');
        $record->description = getValue($reqData, 'description');
        $record->amount = getValue($reqData, 'amount');
        $record->interest_rate = getValue($reqData, 'interest_rate');
        $record->installments = getValue($reqData, 'installments');
        $record->tenure_month = getValue($reqData, 'tenure_month');
        $record->tenure_days = getValue($reqData, 'tenure_days');
        $record->total_interest = getValue($reqData, 'total_interest');
        $record->insurance_premium = getValue($reqData, 'insurance_premium');
        $record->process_fees = getValue($reqData, 'process_fees');
        $record->loan_sign_fees = getValue($reqData, 'loan_sign_fees');
        $record->gst = getValue($reqData, 'gst');
        $record->gst_amount = getValue($reqData, 'gst_amount');
        $record->transfer_to_bank = getValue($reqData, 'transfer_to_bank');
        $record->employee_types = getValue($reqData, 'employee_types');

        $record->save();

        // Loan Document [
        LoanDocumentMap::where('loan_type_id', $record->id)->delete();
        if (!empty($reqData['loan_document'])) {
            $loanDocument = [];
            foreach ($reqData['loan_document'] as $i => $row) {
                if ($row['is_selected']) {
                    $loanDocument[] = [
                        'loan_type_id' => $record->id,
                        'loan_document_id' => $row['id'],
                    ];
                }
            }
            if (!empty($loanDocument)) {
                LoanDocumentMap::insert($loanDocument);
            }
        }
        // ] Loan Document

        // Loan Eligibility Criteria [
        LoanEligibllityCriteriaMap::where('loan_type_id', $record->id)->delete();
        if (!empty($reqData['loan_eligibility_criteria'])) {
            $loanEligibilityCritearea = [];
            foreach ($reqData['loan_eligibility_criteria'] as $i => $row) {
                if ($row['is_selected']) {
                    $loanEligibilityCritearea[] = [
                        'loan_type_id' => $record->id,
                        'loan_eligibllity_criteria_id' => $row['id'],
                    ];
                }
            }
            if (!empty($loanEligibilityCritearea)) {
                LoanEligibllityCriteriaMap::insert($loanEligibilityCritearea);
            }
        }
        // ] Loan Eligibility Criteria


        $response->IsSuccess = true;
        $response->Message = $id > 0 ? $this->pageTitle['s'] . ' updated successfully.' : $this->pageTitle['s'] . ' added successfully.';
        return $this->GetJsonResponse($response);
    }

    /**
     * Delete record
     * Method POST
     **/
    public function destroy(Request $request)
    {

        $response = new ServiceResponse();

//        $response->Message =  'This module is pending :)';
//        return $this->GetJsonResponse($response);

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

        $record = LoanType::find($id);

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

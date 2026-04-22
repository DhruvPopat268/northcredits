<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Infrastructure\AppConstant;
use App\Infrastructure\Media;
use App\Infrastructure\ServiceResponse;
use App\Models\Customer;
use Illuminate\Http\Request;
use Validator;

class CustomerController extends BaseController
{
    public $pageTitle = ['s' => 'Customer', 'p' => 'Customers'];

    /**
     * Display a view
     * Method GET
     */
    public function index(){

        $viewData = [
            'pageTitle' => $this->pageTitle,
            'routes' => [
                'show' => route('customers.show'),
                'store' => route('customer.store'),
            ],
            'breadcrumbs' => [ /*['label' => 'Dashboard', 'route' => route('dashboard')]*/],
        ];

        return view('admin.customer.index', [
            'title' => $this->pageTitle['p'],
            'jsController' => 'customerCtrl',
            'viewData' => json_encode($viewData),
        ]);
    }

    /**
     * Get data list.
     * Method POST
     */
    public function show(Request $request){
        $response = new ServiceResponse();
        $reqData = $request->all();
        $pageData = [];
        $query = Customer::query();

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
                $row['addhar_card_image_front'] = Media::getUserMedia($row['addhar_card_image_front']);
                $row['addhar_card_image_back'] = Media::getUserMedia($row['addhar_card_image_back']);
                $row['pan_card_image'] = Media::getUserMedia($row['pan_card_image']);
                $row['passport_image'] = Media::getUserMedia($row['passport_image']);
                $row['loanUrl'] = route('loans', $row['id']);
                $row['detailsUrl'] = route('customer.details', $row['id']);;
                $row['phoneBookUrl'] = route('phone.books', $row['id']);;
                $row['bankAccountUrl'] = route('bank.accounts', $row['id']);;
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
    public function store(Request $request){
        $reqData = $request->all();
        $response = new ServiceResponse();
        $id = !empty($reqData['id']) ? $reqData['id'] : 0;

        // Check validation [
//        $validation = [
//            'name' => 'required | max: 255 | unique:loan_eligibllity_criterias,name,'.$id.',id',
//        ];

//        $validator = Validator::make($reqData, $validation);

//        if ($validator->fails()) {
//            $response->Message = $this->getValidationMessagesFormat($validator->messages());
//            return $this->GetJsonResponse($response);
//        }
        // ] Check validation

        $record = $id > 0 ? Customer::find($id) : new Customer;

        $record->is_complete_check_eligibility = getValue($reqData, 'is_complete_check_eligibility', 't');
        $record->is_complete_kyc = getValue($reqData, 'is_complete_kyc', 't');
        $record->is_complete_profile_details = getValue($reqData, 'is_complete_profile_details', 't');
        $record->is_complete_reference_details = getValue($reqData, 'is_complete_reference_details', 't');
        $record->is_verified = getValue($reqData, 'is_verified', 't');

        $record->save();
        $response->IsSuccess = true;
        $response->Message = $id > 0 ? $this->pageTitle['s'] . ' updated successfully.' : $this->pageTitle['s'] . ' added successfully.';
        return $this->GetJsonResponse($response);
    }

    public function getConstLabel($obj, $id){
        foreach ($obj as $i => $row) {
            if ($row['id'] == $id) {
                return $row;
            }
        }
        return [];
    }

    public function details($customerId){

        $customer = Customer::with(
            'luCompanyName',
            'luSalaryMode',
            'luEducation',
            'luProfession',
        )->find($customerId);
        if (empty($customer)) {
            return error404();
        }
        $customer = $customer->toArray();
        $customer['addhar_card_image_front'] = Media::getUserMedia($customer['addhar_card_image_front']);
        $customer['addhar_card_image_back'] = Media::getUserMedia($customer['addhar_card_image_back']);
        $customer['pan_card_image'] = Media::getUserMedia($customer['pan_card_image']);
        $customer['passport_image'] = Media::getUserMedia($customer['passport_image']);
        $customer['loanUrl'] = route('loans', $customer['id']);

        $gender = $this->getConstLabel(AppConstant::$gender, $customer['gender']);
        $customer['gender'] = !empty($gender['name']) ? $gender['name'] : '';

        $maritalStatus = $this->getConstLabel(AppConstant::$maritalStatus, $customer['marital_status']);
        $customer['marital_status'] = !empty($maritalStatus['name']) ? $maritalStatus['name'] : '';

        $employeeType = $this->getConstLabel(AppConstant::$employeeType, $customer['employee_type']);
        $customer['employee_type'] = !empty($employeeType['name']) ? $employeeType['name'] : '';

        $contactReference = $this->getConstLabel(AppConstant::$contactReference, $customer['contact_reference']);
        $customer['contact_reference'] = !empty($contactReference['name']) ? $contactReference['name'] : '';


        $customer['lu_company_name'] = !empty($customer['lu_company_name']['name']) ? $customer['lu_company_name']['name'] : '';
        $customer['lu_salary_mode'] = !empty($customer['lu_salary_mode']['name']) ? $customer['lu_salary_mode']['name'] : '';
        $customer['lu_education'] = !empty($customer['lu_education']['name']) ? $customer['lu_education']['name'] : '';
        $customer['lu_profession'] = !empty($customer['lu_profession']['name']) ? $customer['lu_profession']['name'] : '';

//        $customer['xx'] = $customer['xx'];
//        a($customer);

        return view('admin.customer.details', [
            'title' => 'Customer Details',
            'customer' => $customer,
        ]);
    }
}

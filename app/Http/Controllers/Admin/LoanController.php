<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Infrastructure\AppConstant;
use App\Infrastructure\MailSend;
use App\Infrastructure\Media;
use App\Infrastructure\ServiceResponse;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanInstallment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator, PDF;

class LoanController extends BaseController
{
    public $pageTitle = ['s' => 'Loan', 'p' => 'Loans'];

    /**
     * Display a view
     * Method GET
     */
    public function index($customerId = null){

        $viewData = [
            'pageTitle' => $this->pageTitle,
            'routes' => [
                'show' => route('loan.show'),
                'store' => route('loan.store'),
            ],
            'customerId' => $customerId,
            'breadcrumbs' => [ /*['label' => 'Dashboard', 'route' => route('dashboard')]*/],
        ];

        return view('admin.common-list', [
            'title' => $this->pageTitle['p'],
            'jsController' => 'loanCtrl',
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
        $query = Loan::with('customer');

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
                $row['customer_name'] = !empty($row['customer']) ? $row['customer']['first_name'] . ' ' . $row['customer']['last_name'] : '';
                $row['loanUrl'] = route('loan.installments', $row['id']);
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
        $validation = [
            'id' => 'required',
        ];
//
        $validator = Validator::make($reqData, $validation);
//
        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $record = Loan::find($id);

//        $record->name = getValue($reqData, 'name');
        $record->is_active = getValue($reqData, 'is_active', 't', 0);

        $record->save();

        if ($record->is_active == 1) {
            //$this->sendLoanApproved($id);

        }

        $response->IsSuccess = true;
        $response->Message = $id > 0 ? $this->pageTitle['s'] . ' updated successfully.' : $this->pageTitle['s'] . ' added successfully.';
        return $this->GetJsonResponse($response);
    }

    /////////////

    // Get getAttachments
    public function getAttachments($loanId){

        $loan = Loan::with(
            'customer',
            'customer.luCompanyName',
            'customer.luSalaryMode',
            'customer.luEducation',
            'customer.luProfession',
            'bankAccount',
        )->find($loanId)->toArray();

        $loanInstallment = LoanInstallment::where('loan_id', $loan['id'])->where('is_completed', 0)->first();
        $loanInstallmentDate = '';
        if (!empty($loanInstallment)) {
            $loanInstallment = $loanInstallment->toArray();
            $loanInstallmentDate = $loanInstallment['end_date'];
        }
        $loan['loanInstallmentDate'] = $loanInstallmentDate;
        $user = $loan['customer'];
        $bankDetails = $loan['bank_account'];

        $gender = getConstLabel(AppConstant::$gender, $user['gender']);
        $user['gender'] = !empty($gender['name']) ? $gender['name'] : '';

        $maritalStatus = getConstLabel(AppConstant::$maritalStatus, $user['marital_status']);
        $user['marital_status'] = !empty($maritalStatus['name']) ? $maritalStatus['name'] : '';

        $employeeType = getConstLabel(AppConstant::$employeeType, $user['employee_type']);
        $user['employee_type'] = !empty($employeeType['employee_type']) ? $employeeType['employee_type'] : '';

        $user['lu_company_name'] = !empty($user['lu_company_name']['name']) ? $user['lu_company_name']['name'] : '';
        $user['lu_salary_mode'] = !empty($user['lu_salary_mode']['name']) ? $user['lu_salary_mode']['name'] : '';
        $user['lu_education'] = !empty($user['lu_education']['name']) ? $user['lu_education']['name'] : '';
        $user['lu_profession'] = !empty($user['lu_profession']['name']) ? $user['lu_profession']['name'] : '';


        $addharCardImageFront = !empty($user['addhar_card_image_front']) ? Media::getMediaForPdf($user['addhar_card_image_front']) : '';
        $addharCardImageBack = !empty($user['addhar_card_image_back']) ? Media::getMediaForPdf($user['addhar_card_image_back']) : '';
        $panCardImage = !empty($user['pan_card_image']) ? Media::getMediaForPdf($user['pan_card_image']) : '';
        $passportImage = !empty($user['passport_image']) ? Media::getMediaForPdf($user['passport_image']) : '';


        $data = [
            'currentDate' => Carbon::now()->format('d/m/Y'),
            'loan' => $loan,
            'addharCardImageFront' => $addharCardImageFront,
            'addharCardImageBack' => $addharCardImageBack,
            'panCardImage' => $panCardImage,
            'passportImage' => $passportImage,
            'bankDetails' => $bankDetails,
        ];

        $data = array_merge($data, $user);

//        a($data);

        $pdfAgreement = PDF::loadView('pdf.loan-agreement', $data);
        $pdfAgreement->setPaper([0, 0, 595, 663]);
        $pdfAgreement = [
            'pdf' => $pdfAgreement->output(),
            'name' => 'loan-agreement-' . $user['id'] . '.pdf'
        ];

        $pdfSanctionLetter = PDF::loadView('pdf.sanction-letter', $data);
        $pdfSanctionLetter->setPaper([0, 0, 595, 663]);
        $pdfSanctionLetter = [
            'pdf' => $pdfSanctionLetter->output(),
            'name' => 'sanction-letter-' . $user['id'] . '.pdf'
        ];

        $pdfGstInvoice = PDF::loadView('pdf.sanction-letter', $data);
        $pdfGstInvoice->setPaper([0, 0, 595, 663]);
        $pdfGstInvoice = [
            'pdf' => $pdfGstInvoice->output(),
            'name' => 'gst-invoice-' . $user['id'] . '.pdf'
        ];


        return [
            'email' => $user['email'],
            'pdfAgreement' => $pdfAgreement,
            'pdfSanctionLetter' => $pdfSanctionLetter,
            'pdfGstInvoice' => $pdfGstInvoice,
        ];

    }

    public function sendLoanApproved($loanId){

        // TODO: change device id dynamic in (getAgreement)
        MailSend::sendLoanApprovedMail([
//            'email' => 'rifid82478@orlydns.com',
            'attachments' => $this->getAttachments($loanId),
        ]);

    }

}

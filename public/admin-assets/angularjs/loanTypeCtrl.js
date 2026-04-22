app.controller('PageCtrl', function ($scope, $rootScope, $http, $log, form) {

    const dd = $rootScope.dataLog;

    $rootScope.titleS = '';
    $rootScope.titleP = '';
    $rootScope.viewData = {};
    $rootScope.dataTableFieldTotalColumn = 0;

    // page view settings is hide - 1: hide | 0: show
    $rootScope.pageSettingIsHide = {
        buttonCreateNew: false,
        rowFilters: false,
        columnAction: false,
        rowAction: false,
    }

    // create table row action button
    $rootScope.tableRowActionButton = {
        edit: {isShow: 1},
        delete: {isShow: 1},
        details: {isShow: 0},
    }

    // statusField
    // create data modal fields for status
    // $rootScope.statusField = {
    //     is_active: {status: 'is-active'}
    // }

    // create data table fields //  inputType: date-range, text, number, | searchType: like, id, date-range
    $rootScope.newDataTableFields = () => {
        $rootScope.dataTableFields = {
            id: {label: 'Id', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'id', inputType: 'text', searchType: 'like', val: null},
            name: {label: 'Name', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            description: {label: 'Description', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            amount: {label: 'Amount', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            interest_rate: {label: 'Interest Rate', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            total_interest: {label: 'Total Interest', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            insurance_premium: {label: 'Insurance Premium', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            // fees_charges: {label: 'Fees Charges', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            process_fees: {label: 'Process Fees', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            loan_sign_fees: {label: 'Loan Sign Fees', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            gst: {label: 'GST', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            transfer_to_bank: {label: 'Transfer To Bank', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            tenure_month: {label: 'Tenure Month', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            tenure_days: {label: 'Tenure Days', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'number', searchType: 'like', val: null},
            employee_types: {label: 'Employee Types', isSortable: 1, isSearchable: 0, isShowInTable: 1, isShowInTableChecked: 1, displayType: 'text', inputType: 'selection-search', searchType: 'id', val: null, select: $rootScope.selectionObj.employeeTypes
            },
            // is_active: {label: 'Is Active', isSortable: 0, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 0,  displayType: 'text', inputType: 'check-list', searchType: 'id', val: null, select: {options: $rootScope.selectionObj.isActive, key: 'name', valueKey: 'id'}},
        }

    }

    // Create form object
    $rootScope.newForm = () => {
        $rootScope.newFormOpenType('form', '12');
        $rootScope.thisForm = {
            id: {val: 0, label: null, type: 'hidden', isRequired: 1, col: null},
            name: {val: null, label: 'Name', type: 'text', isRequired: 1, col: 4},
            description: {val: null, label: 'Description', type: 'textarea', isRequired: 1, col: 4},
            amount: {val: null, label: 'Amount', type: 'loan-calculation', isRequired: 1, col: 4},
            interest_rate: {val: null, label: 'Interest Rate', type: 'loan-calculation', isRequired: 1, col: 4},
            installments: {val: null, label: 'Installments (00%00%00%)', type: 'loan-calculation-installments', isRequired: 1, col: 4},
            tenure_month: {val: null, label: 'Tenure Month', type: 'readonly', isRequired: 1, col: 4},
            tenure_days: {val: null, label: 'Tenure Days', type: 'readonly', isRequired: 1, col: 4},
            total_interest: {val: null, label: 'Total Interest', type: 'readonly', isRequired: 1, col: 4},
            insurance_premium: {val: null, label: 'Insurance Premium', type: 'loan-calculation', isRequired: 1, col: 4},
            // fees_charges: {val: null, label: 'Fees Charges', type: 'loan-calculation', isRequired: 1, col: 4},
            process_fees: {val: null, label: 'Process Fees', type: 'loan-calculation', isRequired: 1, col: 4},
            loan_sign_fees: {val: null, label: 'Loan Sign Fees', type: 'loan-calculation', isRequired: 1, col: 4},
            gst: {val: null, label: 'GST', type: 'loan-calculation', isRequired: 1, col: 4},
            gst_amount: {val: null, label: 'GST Amount', type: 'readonly', isRequired: 1, col: 4},
            transfer_to_bank: {val: null, label: 'Transfer To Bank', type: 'readonly', isRequired: 1, col: 4},
            employee_types: {val: null, label: 'Employee Types', type: 'selection-search', isRequired: 1, col: 4, select: $rootScope.selectionObj.employeeTypes},
            loan_document: {val: angular.copy($rootScope.viewData.loanDocument), label: 'Loan Document', type: 'checkbox-model', isRequired: 1, col: 4},
            loan_eligibility_criteria: {val: angular.copy($rootScope.viewData.loanEligibilityCriteria), label: 'Loan Eligibility Criteria', type: 'checkbox-model', isRequired: 1, col: 4},
            // is_active: {val: 1, label: 'Is Active', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},


        };
    }

    $scope.calculateLoanAmount = () => {

        dd($rootScope.thisForm);
        let transferToBank = 0;
        const validation = [ undefined, null];

        let amount = $rootScope.thisForm.amount.val;
        const isAmount = !validation.includes(amount);
        if (!isAmount) { return;}


        let installments = $rootScope.thisForm.installments.val;
        const isInstallments = !validation.includes(installments);
        // let tenureDays = $rootScope.thisForm.tenure_days.val;

        // let tenureMonth = $rootScope.thisForm.tenure_month.val;
        // const isTenureMonth = !validation.includes(tenureMonth);
        // let tenureDays = $rootScope.thisForm.tenure_days.val;


        let interestRate = $rootScope.thisForm.interest_rate.val;
        const isInterestRate = !validation.includes(interestRate);
        // if (isInterestRate) {interestRate = parseFloat(interestRate.toFixed(2));}

        let totalInterest = $rootScope.thisForm.total_interest.val;
        const isTotalInterest = !validation.includes(totalInterest);
        // if (isTotalInterest) {totalInterest = parseFloat(totalInterest.toFixed(2));}

        // let feesCharges = $rootScope.thisForm.fees_charges.val;
        // const isFeesCharges = !validation.includes(feesCharges);
        // if (isFeesCharges) {feesCharges = parseFloat(feesCharges.toFixed(2));}

        let processFees = $rootScope.thisForm.process_fees.val;
        const isProcessFees = !validation.includes(processFees);
        // if (isProcessFees) {processFees = parseFloat(processFees.toFixed(2));}

        let loanSignFees = $rootScope.thisForm.loan_sign_fees.val;
        const isLoanSignFees = !validation.includes(loanSignFees);
        // if (isLoanSignFees) {loanSignFees = parseFloat(loanSignFees.toFixed(2));}

        let gst = $rootScope.thisForm.gst.val;
        const isGst = !validation.includes(gst);
        if (isGst) {gst = parseFloat(gst.toFixed(2));}

        let gstAmount = $rootScope.thisForm.gst_amount.val;
        const isGstAmount = !validation.includes(loanSignFees);
        // if (isGstAmount) {gstAmount = parseFloat(gstAmount.toFixed(2));}

        // let insurancePremium = $rootScope.thisForm.insurance_premium.val;
        // const isInsurancePremium = !validation.includes(insurancePremium);

        // isInstallments
        if (!isInstallments) {
            return;
        }
        dd(111);


        // let installmentCount = ;
        let installmentCount = (installments.replace(/%$/, '')).split('%');
        dd(installmentCount);
        let tenureMonth = installmentCount.length;
        // dd(tenureMonth.length);
        const isTenureMonth = !validation.includes(tenureMonth);

        // Tenure Days
        tenureDays = $scope.tenureDaysConst * tenureMonth;

        // if (!isInterestRate && !isTenureMonth) {return;}

        let removableAmount = 0;
        // Total Interest
        if (isInterestRate && isTenureMonth) {
            totalInterest = (((amount / $scope.interestRateDivider) * interestRate) * tenureMonth);
            // removableAmount += totalInterest;
            // transferToBank = totalInterest;
            const isTotalInterest = validation.includes(totalInterest);
        }

        // Process Fees
        // if (isFeesCharges) {
        //     removableAmount += feesCharges;
        // }

        // Process Fees
        let gstOnAmount = 0;
        if (isProcessFees) {
            gstOnAmount += processFees;
            removableAmount += processFees;
        }

        // Loan Sign Fees
        if (isLoanSignFees) {
            gstOnAmount += loanSignFees;
            removableAmount += loanSignFees;
        }

        // GST
        if (isGst) {
            // amount = isAmount ? amount : 0;
            getApplyOn = gstOnAmount;
            gstAmount = (getApplyOn * gst) / 100;

            removableAmount += gstAmount

            transferToBank = amount - removableAmount;
        }

        // Set value
        $rootScope.thisForm.amount.val = amount;
        $rootScope.thisForm.interest_rate.val = interestRate;
        $rootScope.thisForm.total_interest.val = totalInterest;

        $rootScope.thisForm.tenure_month.val = tenureMonth;
        $rootScope.thisForm.tenure_days.val = tenureDays;

        $rootScope.thisForm.gst.val = gst;
        $rootScope.thisForm.gst_amount.val = gstAmount;

        // $rootScope.thisForm.insurance_premium.val = insurancePremium;
        $rootScope.thisForm.transfer_to_bank.val = transferToBank;

    }

    // Check validation and call storeData
    $scope.saveData = () => {
        $rootScope.thisForm = form.isValid($rootScope.thisForm);
        if ($rootScope.thisForm['formDescription']['isSubmit']) {
            $rootScope.storeData($rootScope.thisForm, $rootScope.routes.store)
        }
    }

    // Init call
    $rootScope.getViewData(() => {
        // Call Back...
        $rootScope.titleS = $rootScope.viewData.pageTitle.s;
        $rootScope.titleP = $rootScope.viewData.pageTitle.p;

        // Selection option
        $rootScope.selectionObj['employeeTypes'] = {
            options: $rootScope.viewData.employeeTypes,
            key: 'name',
            valueKey: 'id',
            label: null,
            isShowSearch: false
        };
        $scope.tenureDaysConst = $rootScope.viewData.tenureDays;
        $scope.interestRateDivider = $rootScope.viewData.interestRateDivider;

        $rootScope.newDataTableFields();
        $rootScope.resetPage();
    });

});

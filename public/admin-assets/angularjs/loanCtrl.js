app.controller('PageCtrl', function ($scope, $rootScope, $http, $log, form) {

    const dd = $rootScope.dataLog;

    $rootScope.titleS = '';
    $rootScope.titleP = '';
    $rootScope.viewData = {};
    $rootScope.dataTableFieldTotalColumn = 0;

    // page view settings is hide - 1: hide | 0: show
    $rootScope.pageSettingIsHide = {
        buttonCreateNew: true,
        rowFilters: false,
        columnAction: false,
        rowAction: false,
    }

    // create table row action button
    $rootScope.tableRowActionButton = {
        edit: {isShow: 1},
        delete: {isShow: 0},
        details: {isShow: 0},
        loanInstallment: {isShow: 1},
    }

    // statusField
    // create data modal fields for status
    $rootScope.statusField = {
        is_active: {status: 'is-active'},
        // is_active: {status: 'is-active'},
    }

    // create data table fields //  inputType: date-range, text, number, | searchType: like, id, date-range
    $rootScope.newDataTableFields = () => {
        $rootScope.dataTableFields = {
            id: {label: null, isSortable: 0, isSearchable: 0, isShowInTable: 0, isShowInTableChecked: 0,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            customer_id: {label: 'Customer Id', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'id', val: null},
            customer_name: {label: 'Name', isSortable: 0, isSearchable: 0, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            transaction_id: {label: 'Transaction Id', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            amount: {label: 'amount', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            status: {label: 'Loan Status', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'true-false', inputType: 'check-list', searchType: 'id', val: null, select: $rootScope.selectionObj.status},

            total_interest: {label: 'Total Interest', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            device_id: {label: 'Device Id', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            ip_address: {label: 'Ip Address', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            loan_purpose_title: {label: 'Loan Purpose Title', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            name: {label: 'name', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            description: {label: 'Description', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            insurance_premium: {label: 'Insurance Premium', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            process_fees: {label: 'Process Fees', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            loan_sign_fees: {label: 'Loan Sign Fees', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            gst: {label: 'gst', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            transfer_to_bank: {label: 'Transfer To Bank', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            tenure_month: {label: 'Tenure Month', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            tenure_days: {label: 'Tenure Days', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            coupon_amount: {label: 'Coupon Amount', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            coin: {label: 'Coin', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            accident_cover: {label: 'Accident Cover', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            final_amount: {label: 'Final Amount', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            total_pay_amount: {label: 'Total Pay Amount', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // passport_image: {label: 'passport_image', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
        }
    }

    // Create form object
    $rootScope.newForm = () => {
        // $rootScope.newFormOpenType('form', '12');
        $rootScope.thisForm = {
            id: {val: 0, label: null, type: 'hidden', isRequired: 1, col: null},
            // title: {val: null, label: 'Title', type: 'text', isRequired: 1, col: 12},
            // code: {val: null, label: 'Code', type: 'text-capital', isRequired: 1, col: 12},
            // amount: {val: null, label: 'Amount', type: 'text', isRequired: 1, col: 12},
            is_active: {val: 0, label: 'Is Approved', type: 'switch', isRequired: 0, col: 12, switchLabel: {on: 'Approved', off: 'Disapproved'}, className: 'is-valid', isInline: false},


        };
    }
    // Check validation and call storeData

    $scope.saveData = () => {
        $rootScope.thisForm = form.isValid($rootScope.thisForm);
        if ($rootScope.thisForm['formDescription']['isSubmit']) {
            $rootScope.storeData($rootScope.thisForm, $rootScope.routes.store)
        }
    }

    // Init call
    $rootScope.getViewData(()=>{
        // Call Back...
        $rootScope.titleS = $rootScope.viewData.pageTitle.s;
        $rootScope.titleP = $rootScope.viewData.pageTitle.p;

        $rootScope.newDataTableFields();
        $rootScope.dataTableFields.customer_id.val = $rootScope.viewData.customerId;
        $rootScope.resetPage();
    });

});

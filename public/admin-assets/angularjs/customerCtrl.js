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
        details: {isShow: 1},
        loan: {isShow: 1},
        phoneBook: {isShow: 1},
        bankAccount: {isShow: 1},
    }

    // statusField
    // create data modal fields for status
    // $rootScope.statusField = {
    //     is_verified: {status: 'is-active'}
    // }

    // create data table fields //  inputType: date-range, text, number, | searchType: like, id, date-range
    $rootScope.newDataTableFields = () => {
        $rootScope.dataTableFields = {
            id: {label: null, isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 0,  displayType: 'badge', inputType: 'text', searchType: 'like', val: null},
            first_name: {label: 'First Name', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            last_name: {label: 'Last Name', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            phone: {label: 'Phone', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            email: {label: 'Email', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // birth_date: {label: 'Birth Date', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'date', inputType: 'text', searchType: 'like', val: null},
            // gender: {label: 'Gender', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // marital_status: {label: 'Marital Status', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // employee_type: {label: 'Employee Type', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // monthly_income: {label: 'Monthly Income', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // pin_code: {label: 'Pin Code', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // address_line_1: {label: 'Address Line 1', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'description', inputType: 'text', searchType: 'like', val: null},
            // address_line_2: {label: 'Address Line 2', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'description', inputType: 'text', searchType: 'like', val: null},
            // city: {label: 'City', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // pan_card_image: {label: 'Pan Card Image', isSortable: 0, isSearchable: 0, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'image', inputType: 'text', searchType: 'like', val: null},
            // pan_number: {label: 'Pan Number', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // is_verified_pan_number: {label: 'Is Verified Pan Number', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // addhar_card_image_front: {label: 'Addhar Card Image Front', isSortable: 0, isSearchable: 0, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'image', inputType: 'text', searchType: 'like', val: null},
            // addhar_card_image_back: {label: 'Addhar Card Image Back', isSortable: 0, isSearchable: 0, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'image', inputType: 'text', searchType: 'like', val: null},
            // addhar_number: {label: 'Addhar Number', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // is_verified_addhar_number: {label: 'Is Verified Addhar Number', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // passport_image: {label: 'Passport Image', isSortable: 0, isSearchable: 0, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'image', inputType: 'text', searchType: 'like', val: null},
            // father_name: {label: 'Father Name', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // mother_name: {label: 'Mother Name', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // contact_reference: {label: 'Contact Reference', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // family_name: {label: 'Family Name', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // family_phone: {label: 'Family Phone', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // friend_name: {label: 'Friend Name', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // friend_phone: {label: 'Friend Phone', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // referral_code: {label: 'Referral Code', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // total_referral: {label: 'Total Referral', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // referral_by: {label: 'Referral By', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            // loan_id: {label: 'Loan Id', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            is_complete_check_eligibility: {label: 'Is Complete Check Eligibility', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'true-false', inputType: 'check-list', searchType: 'like', val: null, select: $rootScope.selectionObj.status},
            is_complete_kyc: {label: 'Is Complete Kyc', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'true-false', inputType: 'check-list', searchType: 'id', val: null, select: $rootScope.selectionObj.status},
            is_complete_profile_details: {label: 'Is Complete Profile Details', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'true-false', inputType: 'check-list', searchType: 'like', val: null, select: $rootScope.selectionObj.status},
            is_complete_reference_details: {label: 'Is Complete Reference Details', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'true-false', inputType: 'check-list', searchType: 'like', val: null, select: $rootScope.selectionObj.status},
            is_verified: {label: 'Is Verified', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 0, displayType: 'true-false', inputType: 'check-list', searchType: 'like', val: null, select: $rootScope.selectionObj.status},
        }
    }

    // Create form object
    $rootScope.newForm = () => {
        // $rootScope.newFormOpenType('form', '12');
        $rootScope.thisForm = {
            id: {val: 0, label: null, type: 'hidden', isRequired: 1, col: null},
            is_complete_check_eligibility: {val: 1, label: 'Is Complete Check Eligibility', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},
            is_complete_kyc: {val: 1, label: 'Is Complete Kyc', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},
            is_complete_profile_details: {val: 1, label: 'Is Complete Profile Details', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},
            is_complete_reference_details: {val: 1, label: 'Is Complete Reference Details', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},
            is_verified: {val: 1, label: 'Is Verified', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},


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

        $rootScope.selectionObj['status'] = {options: $rootScope.selectionObj.yesNo, key: 'name', valueKey: 'id', label: null, isShowSearch: true};

        $rootScope.newDataTableFields();
        $rootScope.resetPage();
    });

});

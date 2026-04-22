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
        rowAction: true,
    }

    // create table row action button
    // $rootScope.tableRowActionButton = {
    //     edit: {isShow: 0},
    //     delete: {isShow: 0},
    //     details: {isShow: 0},
    // }

    // statusField
    // create data modal fields for status
    // $rootScope.statusField = {
    //     is_active: {status: 'is-active'}
    // }

    // create data table fields //  inputType: date-range, text, number, | searchType: like, id, date-range
    $rootScope.newDataTableFields = () => {
        $rootScope.dataTableFields = {
            id: {label: null, isSortable: 0, isSearchable: 0, isShowInTable: 0, isShowInTableChecked: 0,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            loan_id: {label: 'Loan Id', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'id', val: null},
            amount: {label: 'Amount', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            payment_id: {label: 'Payment Id', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            is_completed: {label: 'Is Completed', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'true-false', inputType: 'check-list', searchType: 'id', val: null, select: $rootScope.selectionObj.status},
            end_date: {label: 'End Date', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'date', inputType: 'text', searchType: 'like', val: null},
            principle_amount: {label: 'Principle Amount', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            interest: {label: 'Interest', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            complete_date: {label: 'Complete Date', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'date', inputType: 'text', searchType: 'like', val: null},
            // passport_image: {label: 'passport_image', isSortable: 1, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
        }
    }

    // Create form object
    // $rootScope.newForm = () => {
    //     // $rootScope.newFormOpenType('form', '12');
    //     $rootScope.thisForm = {
    //         id: {val: 0, label: null, type: 'hidden', isRequired: 1, col: null},
    //         title: {val: null, label: 'Title', type: 'text', isRequired: 1, col: 12},
    //         code: {val: null, label: 'Code', type: 'text-capital', isRequired: 1, col: 12},
    //         amount: {val: null, label: 'Amount', type: 'text', isRequired: 1, col: 12},
    //         // is_active: {val: 1, label: 'Is Active', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},
    //
    //
    //     };
    // }
    // Check validation and call storeData

    // $scope.saveData = () => {
    //     $rootScope.thisForm = form.isValid($rootScope.thisForm);
    //     if ($rootScope.thisForm['formDescription']['isSubmit']) {
    //         $rootScope.storeData($rootScope.thisForm, $rootScope.routes.store)
    //     }
    // }

    // Init call
    $rootScope.getViewData(()=>{
        // Call Back...
        $rootScope.titleS = $rootScope.viewData.pageTitle.s;
        $rootScope.titleP = $rootScope.viewData.pageTitle.p;
        $rootScope.selectionObj['status'] = {options: $rootScope.selectionObj.yesNo, key: 'name', valueKey: 'id', label: null, isShowSearch: true};

        $rootScope.newDataTableFields();
        $rootScope.dataTableFields.loan_id.val = $rootScope.viewData.loanId;


        $rootScope.resetPage();
    });

});

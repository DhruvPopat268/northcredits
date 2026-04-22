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
            customer_id: {label: 'Customer Id', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'id', val: null},
            customer_name: {label: 'Customer Name', isSortable: 1, isSearchable: 0, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            bank_name: {label: 'Bank Name', isSortable: 0, isSearchable: 0, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            account_holder_name: {label: 'Account Holder Name', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            account_number: {label: 'Account Number', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            ifsc_code: {label: 'Ifsc Code', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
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

        $rootScope.newDataTableFields();
        $rootScope.dataTableFields.customer_id.val = $rootScope.viewData.customerId;
        $rootScope.resetPage();
    });

});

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
        columnAction: true,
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
    $rootScope.statusField = {
        is_active: {status: 'is-active'}
    }

    // create data table fields //  inputType: date-range, text, number, | searchType: like, id, date-range
    $rootScope.newDataTableFields = () => {
        $rootScope.dataTableFields = {
            id: {label: null, isSortable: 0, isSearchable: 0, isShowInTable: 0, isShowInTableChecked: 0,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            name: {label: 'Name', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            time_zone_name: {label: 'Time Zone', isSortable: 0, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'selection-search', searchType: 'id', val: null, schemaColumn: 'time_zone_id', select: $rootScope.selectionObj.timeZones},
            iso3: {label: 'ISO3', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            phone_code: {label: 'Phone Code', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            currency: {label: 'Currency', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            currency_symbol: {label: 'Currency Symbol', isSortable: 1, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'text', searchType: 'like', val: null},
            is_active: {label: 'Is Active', isSortable: 0, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 0,  displayType: 'text', inputType: 'check-list', searchType: 'id', val: null, select: {options: $rootScope.selectionObj.isActive, key: 'name', valueKey: 'id'}},
        }

    }

    // Create form object
    $rootScope.newForm = () => {
        // $rootScope.newFormOpenType('form', '12');
        $rootScope.thisForm = {
            id: {val: 0, label: null, type: 'hidden', isRequired: 1, col: null},
            name: {val: null, label: 'Name', type: 'text', isRequired: 1, col: 12},
            time_zone_id: {val: null, label: 'Time Zone', type: 'selection-search', isRequired: 1, col: 12, select: $rootScope.selectionObj.timeZones},
            iso3: {val: null, label: 'ISO3', type: 'text', isRequired: 1, col: 12},
            phone_code: {val: null, label: 'Phone Code', type: 'text-capital', isRequired: 1, col: 12},
            currency: {val: null, label: 'Currency', type: 'text', isRequired: 1, col: 12},
            currency_symbol: {val: null, label: 'Currency Symbol', type: 'text', isRequired: 1, col: 12},
            is_active: {val: 1, label: 'Is Active', type: 'switch', isRequired: 0, col: 6, switchLabel: {on: 'Active', off: 'Inactive'}, className: 'is-valid', isInline: false},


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

        // Selection option
        $rootScope.selectionObj['timeZones'] = {options: $rootScope.viewData.timeZones, key: 'title', valueKey: 'id', label: null, isShowSearch: true};

        $rootScope.newDataTableFields();
        $rootScope.resetPage();
    });

});

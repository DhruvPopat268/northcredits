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
            state_name: {label: 'State', isSortable: 0, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'selection-search', searchType: 'id', val: null, schemaColumn: 'state_id', select: $rootScope.selectionObj.states},
            country_name: {label: 'Country', isSortable: 0, isSearchable: 1, isShowInTable: 1, isShowInTableChecked: 1,  displayType: 'text', inputType: 'selection-search', searchType: 'id', val: null, schemaColumn: 'country_id', select: $rootScope.selectionObj.countries},
            is_active: {label: 'Is Active', isSortable: 0, isSearchable: 1, isShowInTable: 0, isShowInTableChecked: 0,  displayType: 'text', inputType: 'check-list', searchType: 'id', val: null, select: {options: $rootScope.selectionObj.isActive, key: 'name', valueKey: 'id'}},
        }

    }

    // Create form object
    $rootScope.newForm = () => {
        // $rootScope.newFormOpenType('form', '12');
        $rootScope.thisForm = {
            id: {val: 0, label: null, type: 'hidden', isRequired: 1, col: null},
            country_id: {val: null, label: 'Country', type: 'selection-search-country', isRequired: 1, col: 12, select: $rootScope.selectionObj.countries},
            state_id: {val: null, label: 'State', type: 'selection-search-state', isRequired: 1, col: 12, select: $rootScope.selectionObj.states},
            name: {val: null, label: 'Name', type: 'text', isRequired: 1, col: 12},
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
        $rootScope.selectionObj['countries'] = {options: $rootScope.viewData.countries, key: 'name', valueKey: 'id', label: null, isShowSearch: true};
        $rootScope.selectionObj['states'] = {options: $rootScope.viewData.states, key: 'name', valueKey: 'id', label: null, isShowSearch: true};

        $rootScope.newDataTableFields();
        $rootScope.resetPage();
    });

});

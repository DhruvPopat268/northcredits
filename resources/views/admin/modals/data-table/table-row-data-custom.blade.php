<!-- Custom table row field -->

    <!-- Color -->
    <ANY ng-switch-when="color">
        <span class="avatar avatar-xs avatar-circle" style="box-shadow: 0px 0px 4px 0px rgb(128 128 128 / 31%);background-color: @{{ row[key] }}">
            <span class="avatar-initials"></span>
        </span>
    </ANY>

    <!-- True False -->
    <ANY ng-switch-when="true-false">
        <i class="me-2" ng-class="{'fad fa-check text-success' : row[key], 'fad fa-times text-danger' : !row[key]}"></i>
        <span class="badge fw-bold @{{ row[key]['color'] }}" ng-bind-html="row[key]['name'] | makeHighlight: dataTableFields[key]['name']['val']: pager.dataTableCommonSearch">@{{row[key]['name']}}</span>
    </ANY>





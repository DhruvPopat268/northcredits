<div class="card-body bg-light" ng-show="isFilterShow">
    <form class="row row-cols-lg-5 g-3 align-items-center">
        <div class="col-12">
            Show
            <select class="form-show-entries" ng-model="pager.pageSize" ng-change="runSearch()">
                <option value="@{{size}}" ng-repeat="size in env.pageSize">@{{size}}</option>
            </select>
            entries
        </div>


        <!-- Input filds -->
        <div class="col-12" ng-repeat="(key, fild) in dataModalFields" ng-if="fild.isSearchable">
            <ANY ng-switch="fild.inputType">

                <!-- status -->
                <ANY ng-switch-when="selection-published">
                    <select class="form-select" ng-model="fild.val" ng-change="runSearch()">
                        <option value="">- All Status -</option>
                        <option value="1">Published</option>
                        <option value="0">Unpublished</option>
                    </select>
                </ANY>
                <ANY ng-switch-when="selection-inquiry-status">
                    <select class="form-select" ng-model="fild.val" ng-change="runSearch()">
                        <option value="">- All Status -</option>
                        <option value="1">Unread</option>
                        <option value="0">Read</option>
                    </select>
                </ANY>
                <ANY ng-switch-when="selection-is-new">
                    <select class="form-select" ng-model="fild.val" ng-change="runSearch()">
                        <option value="">- All Type -</option>
                        <option value="1">New</option>
                        <option value="0">Refer</option>
                    </select>
                </ANY>

                <ANY ng-switch-when="selection-inquiry-status">
                    <select class="form-select" ng-model="fild.val" ng-change="runSearch()">
                        <option value="">- All Inquiries -</option>
                        <option value="1">Completed</option>
                        <option value="0">Pending</option>
                    </select>
                </ANY>


                <!-- Selection -->
                <ANY ng-switch-when="selection">
                    <div class="form-control select-ul" ng-init="selectUl()">
                        <label ng-click="fild.select.search[fild.select.key] = ''">@{{fild.select.label ? fild.select.label : fild.label}}<i class="fas fa-sort-down fa-lg l-icon"></i></label>
                        <ul>
                            <li><input type="text" class="form-control" ng-model="fild.select.search[fild.select.key]"></li>
                            <li class="option" ng-repeat="option in fild.select.options | filter: fild.select.search" ng-click="fild.val = option.id;fild.select.label = option[fild.select.key];runSearch()" ng-class="{'select-ul-active':fild.val == option.id}" ng-init="fild.val == option.id ? fild.select.label = option[fild.select.key] : ''">
                                @{{option[fild.select.key]}}
                            </li>
                        </ul>
                    </div>
                </ANY>


                <!-- date -->
                <ANY ng-switch-when="date-range">
                    From:
                    <input class="form-control" type="date" ng-model="fild.val['from']" ng-change="runSearch()"/>
                    to
                    <input class="form-control" type="date" ng-model="fild.val['to']" ng-change="runSearch()"/>
                </ANY>

                <!-- default -->
                <ANY ng-switch-default>
                    <input class="form-control" type="text" placeholder="@{{fild.label}}" ng-model="fild.val" ng-change="runSearch()" onClick="this.select();"/>
                </ANY>

            </ANY>
        </div>
        <!-- Input filds end-->


        <div class="col-12">
            <button class="btn btn-danger" ng-click="resetSearch()"><i class="fad fa-sync-alt fa-lg"></i></button>
            <button class="btn btn-primary" ng-click="runSearch(1)" ng-if="!appSettings.isLiveSearch"><i class="fad fa-search fa-lg"></i></button>
        </div>
    </form>
</div>

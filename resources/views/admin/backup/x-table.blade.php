<div class="card-body pt-0" ng-hide="isShowTableLoader">
    <div class="table-responsive scrollbar">
        <table class="table table-hover">

            <!-- Table header bind -->
            <thead>
            <tr>
                <th scope="col">#</th>
                <!-- single column -->
                <th scope="col" ng-repeat="(key, fild) in dataModalFields" ng-if="fild.isShowInTable">@{{fild.label}}
                    <div class="btn-group p-l pointer" role="group" aria-label="Basic example" ng-if="fild.isSortable">
                        <i class="fad fa-sort fa-lg"
                           ng-class="{'fa-sort-up': currentShortingOrderIcon=='ASC_'+key, 'fa-sort-down': currentShortingOrderIcon=='DESC_'+key}"
                           ng-click="setShort(key)"></i>
                    </div>
                </th>
                <!-- single column end -->
                <th scope="col" ng-if="statusField">Status</th>
                <th scope="col">Action</th>
            </tr>
            </thead>
            <!-- Table header bind end -->

            <!-- Table body bind -->
            <tbody>
            <tr class="hover-actions-trigger" ng-repeat="row in pager.filteredData">
                <td class="align-middle text-nowrap">@{{ row.index }}</td>
                <!-- single column -->
                <td class="align-middle text-nowrap" ng-repeat="(key, fild) in dataModalFields"
                    ng-if="fild.isShowInTable">
                    <ANY ng-switch="fild.displayType">
                        <!-- Image -->
                        <ANY ng-switch-when="image">
                            <img class="img-preview border-image" ng-if="row[key]" alt="icon" ng-src="@{{row[key]}}" ng-click="showImagePreview(row[key])"/>
                        </ANY>
                        <!-- Image end -->

                        <!-- Badge -->
                        <ANY ng-switch-when="badge-primary">
                            <span class="badge badge-soft-primary">@{{row[key]}}</span>
                        </ANY>
                        <ANY ng-switch-when="badge-secondary">
                            <span class="badge badge-soft-secondary">@{{row[key]}}</span>
                        </ANY>
                        <ANY ng-switch-when="badge-success">
                            <span class="badge badge-soft-success">@{{row[key]}}</span>
                        </ANY>
                        <ANY ng-switch-when="badge-info">
                            <span class="badge badge-soft-info">@{{row[key]}}</span>
                        </ANY>
                        <ANY ng-switch-when="badge-warning">
                            <span class="badge badge-soft-warning">@{{row[key]}}</span>
                        </ANY>
                        <ANY ng-switch-when="badge-danger">
                            <span class="badge badge-soft-danger">@{{row[key]}}</span>
                        </ANY>
                        <ANY ng-switch-when="badge-dark">
                            <span class="badge badge-soft-dark">@{{row[key]}}</span>
                        </ANY>
                        <!-- Badge end -->

                        <!-- Custom table field -->
                        @include('admin.modals.data-table.table-field-custom')
                        <!-- Custom table field end -->

                        <!-- Id -->
                        <ANY ng-switch-when="id">
                            <span class="badge badge-soft-secondary fw-bold">#@{{row[key]}}</span>
                        </ANY>

                        <!-- date -->
                        <ANY ng-switch-when="date">
                            @{{row[key] | getDateFormat}}
                        </ANY>

                        <!-- Description -->
                        <ANY ng-switch-when="description">
                            <ANY ng-show="row.isShowNote || fild.val">
                                <ANY ng-bind-html="row[key] | makeHighlight: dataModalFields[key]['val']"></ANY>&emsp;
                            </ANY>
                            <u ng-hide="fild.val || !row[key]">
                                <a href="" ng-click="row.isShowNote = !row.isShowNote">
                                    <b ng-hide="row.isShowNote">Read <i class="fad fa-angle-double-right"></i></b>
                                    <b ng-show="row.isShowNote">Hide <i class="fad fa-angle-double-up"></i></b>
                                </a>
                            </u>
                        </ANY>
                        
                        <!-- Default -->
                        <ANY ng-switch-default>
                            <ANY ng-bind-html="row[key] | makeHighlight: dataModalFields[key]['val']"></ANY>
                        <!-- Default end -->
                        </ANY>
                    </ANY>
                </td>
                <td class="align-middle text-nowrap" ng-if="statusField">
                    <ANY ng-repeat="(keyStatus, statusRow) in statusField">
                        <ANY ng-switch="statusRow.status">
                            <ANY ng-switch-when="is-active">
                                <i class="fad fa-circle me-2" ng-class="{'text-300' : !row[keyStatus], 'text-success' : row[keyStatus]}"></i>
                            </ANY>

                            <ANY ng-switch-when="meta">
                                <i class="fad fa-server me-2 @{{ '' | getMetaStatus: row.meta_title: row.meta_description: row.meta_keywords: row.itemprop_url: row.og_url: row.og_image: row.twitter_card: row.twitter_site: row.twitter_image  }}"></i>
                            </ANY>

                            <!-- Is New -->
                            <ANY ng-switch-when="is-new">
                                <i class="fad fa-tag me-2 text-info" ng-if="row[keyStatus]"></i>
                            </ANY>
                        </ANY>

                    </ANY>
                </td>
                <!-- single column end -->
                <td class="w-auto">
                    {{-- hover-actions --}}
                    <div class="btn-group btn-group end-0 me-4">
                        <a class="btn btn-light pe-2" href="@{{row.detailsUrl}}" ng-if="tableActionButtons.details.isShow">
                            <i class="fad fa-eye text-info"></i>
                        </a>
                        <a class="btn btn-light pe-2" href="https://wa.me/91@{{row.phone}}?text=Thank you for your donation today and your help inspire others to donate tomorrow.
%0A%0A
Thank you for being a part of Antimdham Family. 
%0A%0A
From:%0A
Antimdham Charitable Trust, with Blessing of *MOJ...*
%0A%0A
Download Receipts click: 
%0A
@{{row.whatsapp_share_url}}"
                                ng-if="tableActionButtons.whatsappShare.isShow" target="_blank">
                            <i class="fab fa-whatsapp text-whatsapp"></i>
                        </a>

                        <a class="btn btn-light pe-2" href="@{{row.pdfUrl}}" 
                                ng-if="tableActionButtons.pdf.isShow" target="_blank">
                            <i class="fad fa-file-pdf text-brown"></i>
                        </a>

                        <button class="btn btn-light pe-2" ng-click="setEditForm(row.id, 1)"
                                ng-if="tableActionButtons.meta.isShow">
                            <i class="fad fa-server text-twitter"></i>
                        </button>

                        <button class="btn btn-light pe-2" ng-click="setEditForm(row.id)"
                                ng-if="tableActionButtons.edit.isShow">
                            <i class="fad fa-edit text-secondery"></i>
                        </button>

                        <button class="btn btn-light ps-2" ng-click="deleteData(row.id)"
                                ng-if="tableActionButtons.delete.isShow">
                            <i class="fad fa-trash-alt text-danger"></i>
                        </button>
                    </div>
                </td>
            </tr>
            </tbody>
            <!-- Table body bind end -->
        </table>
    </div>
</div>

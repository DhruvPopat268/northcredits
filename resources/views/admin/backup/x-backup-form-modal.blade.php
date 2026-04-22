<!-- form card -->
<div class="row g-3 mb-3" ng-if="formOpenType.type === 'form'">
    <div class="col-12" ng-class="{'col-xl-6':formOpenType.size === 6, 'col-xl-12':formOpenType.size === 12}">
        <div class="card mb-3">
            <div class="card-header">
                <div class="row flex-between-end">
                    <div class="col-sm-auto mb-2 mb-sm-0">
                        <h5 class="mb-0">@{{ modalTitle }}</h5>
                    </div>
                    <div class="col-sm-auto">
                        <div class="row gx-2 align-items-center">
                            <div class="col-auto pe-0">
                                <button class="text-600 px-1" ng-click="newFormOpenType()">
                                    <i class="fas fa-times fa-lg pointer"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body bg-light">
                <form class="row g-3 needs-validation" novalidate="">

                    <!-- Include input -->
                @include('admin.modals.forms.input-master')
                <!-- Include input end-->

                    <div class="modal-footer">
                        <button class="btn btn-secondary" ng-click="newFormOpenType()">Close</button>
                        <button class="btn btn-primary" ng-click="saveData()">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- form card end -->

<!-- modal -->
<div class="modal fade" id="add_edit_model" ng-if="formOpenType.type === 'modal'" tabindex="-1" role="dialog"
     aria-hidden="true">
    <div class="modal-dialog mt-6 @{{ formOpenType.size }}" role="document"><!--  modal-dialog-centered -->
        <div class="modal-content position-relative">
            <div class="position-absolute top-0 end-0 mt-2 me-2 z-index-1">
                <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="rounded-top-lg py-3 ps-4 pe-6 bg-light">
                    <h4 class="mb-1" id="modalExampleDemoLabel">@{{ modalTitle }}</h4>
                </div>
                <div class="p-4 pb-0">
                    <form class="row g-3 needs-validation" novalidate="">
                        <!-- Include input -->
                    @include('admin.modals.forms.input-master')
                    <!-- Include input end-->
                    </form>
                </div>
            </div>
            <div class="modal-footer mt-2">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary" type="button" ng-click="saveData()">Save</button>
            </div>
        </div>
    </div>
</div>
<!-- modal end -->

<!-- Include file manager -->
{{-- @include('admin.modals.file-manager-modal')--}}
<!-- Include file manager end -->

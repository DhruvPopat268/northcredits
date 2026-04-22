{{--<!-- modal -->--}}
{{--<!-- Hidden Get File manager Route-->--}}
{{--<ANY>--}}
{{--    @if (!empty(getFileManagerRoutes()))--}}
{{--    <textarea type="text" id="dropzoneRoute" hidden>{{getFileManagerRoutes()}}</textarea>--}}
{{--    @endif--}}
{{--    <div class="modal fade" id="file_manager_model" tabindex="-1" role="dialog" aria-hidden="true">--}}
{{--        <div class="modal-dialog mt-6 modal-xl" role="document"><!--  modal-dialog-centered -->--}}
{{--            <div class="modal-content position-relative">--}}
{{--                <div class="position-absolute top-0 end-0 mt-2 me-2 z-index-1">--}}
{{--                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--                </div>--}}
{{--                <div class="modal-body p-0">--}}
{{--                    <div class="p-4 pb-0">--}}
{{--                        <div class="row flex-between-end">--}}
{{--                            <div class="col-sm-auto mb-2 mb-sm-0">--}}
{{--                                <h5 class="mb-0">Upload</h5>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="row flex-between-end">--}}
{{--                            <div class="col-sm-auto mb-2 mb-sm-0"></div>--}}
{{--                            <div class="col-sm-auto">--}}
{{--                                <div class="nav nav-pills nav-pills-falcon flex-grow-1 mt-2">--}}
{{--                                    <button class="btn btn-sm" ng-class="{'active': !isDropzoneUploade}" ng-click="isDropzoneUploade = !isDropzoneUploade;getDataListDropzone()">Show</button>--}}
{{--                                    <button class="btn btn-sm " ng-class="{'active': isDropzoneUploade}" ng-click="isDropzoneUploade = !isDropzoneUploade">Upload</button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="modal-body p-0 " ng-hide="isDropzoneUploade">--}}
{{--                   <!--  <ANY ng-show="isShowTableLoaderDropzone">--}}
{{--                        <div class="card-footer border-top d-flex justify-content-center">--}}
{{--                            <div class="spinner-grow text-secondary" role="status">--}}
{{--                                <span class="visually-hidden">Loading...</span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </ANY> -->--}}
{{--                    <ANY>--}}
{{--                        <div class="p-4">--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-md-2 p-1" ng-repeat="file in fileManagerData">--}}
{{--                                    <div class="card bg-dark text-white overflow-hidden light">--}}
{{--                                        <div class="card-img-top">--}}
{{--                                            <img class="img-fluid" ng-src="@{{file.image}}" alt="Card image">--}}
{{--                                        </div>--}}
{{--                                        <div class="card-img-overlay d-flex align-items-end pointer">--}}
{{--                                            <div>--}}
{{--                                                <h5 class="card-title text-white">--}}
{{--                                                    <i class="fad fa-trash-alt fa-lg text-danger" ng-click="deleteFileManagerFile(file.id)"></i>--}}
{{--                                                </h5>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </ANY>--}}
{{--                </div>--}}
{{--                <div class="modal-body p-0" ng-show="isDropzoneUploade">--}}
{{--                    <div class="row flex-between-end">--}}
{{--                        <!-- Dropzone -->--}}
{{--                        <div ng-if="isDropzoneInit">--}}
{{--                            <div class="dropzone" options="dzOptions" callbacks="dzCallbacks" methods="dzMethods" ng-dropzone></div>--}}
{{--                        </div>--}}
{{--                        <!-- Dropzone end -->--}}
{{--                    </div>--}}

{{--                </div>--}}
{{--                <div class="modal-footer mt-2">--}}
{{--                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>--}}
{{--                <!-- <button class="btn btn-primary" type="button" ng-click="saveData()">Save</button> -->--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <!-- modal end -->--}}
{{--</ANY>--}}

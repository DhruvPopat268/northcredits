<div
    class="col-md-@{{input.col}}"
    ng-repeat="(key, input) in thisForm"
    ng-class="{'g-0': !input.label}"
    ng-if="input.type">

    <label class="form-label" for="input_@{{$index}}" ng-if="input.label && input.label != 'hidden'">
        @{{input.label}}
        <i class="text-danger" ng-if="input.isRequired">*</i>
        <i class="text-success" ng-class="{'text-danger': input.val.length > input.lan}" ng-if="input.lan">(@{{input.val
            | getLength}} Char)</i>
    </label>

    <ANY ng-switch="input.type">
        <!-- Custom input -->
        @include('admin.modals.forms.input-custom')
        <!-- Custom input end -->

        <!-- Selection -->
        <ANY ng-switch-when="selection">
            <div class="form-control select-ul" ng-init="selectUl()">
                <label ng-click="input.select.search[input.select.key] = ''">@{{input.select.label ? input.select.label : input.label}}<i class="fas fa-sort-down fa-lg l-icon"></i></label>
                <ul>
                    <li><input type="text" class="form-control" ng-model="input.select.search[input.select.key]"></li>
                    <li class="option" ng-repeat="option in input.select.options | filter: input.select.search" ng-click="input.val = option.id;input.select.label = option[input.select.key]" ng-class="{'select-ul-active':input.val == option.id}" 
                    {{-- ng-init="input.select.label = input.val == option.id ? option[input.select.key] : input.select.label" --}}
                    >
                        @{{option[input.select.key]}}
                        <ANY class="d-none">@{{input.select.label = input.val == option.id ? option[input.select.key] : input.select.label}}</ANY>
                    </li>
                </ul>
            </div>
        </ANY>

        <!-- Selection Tags -->
        <ANY ng-switch-when="tags">
            <div class="form-control select-ul" ng-init="selectUl()">
                <label ng-click="selectionTag.search.name = ''">
                    @{{ input.label }} <i class="fas fa-sort-down fa-lg l-icon"></i>
                </label>
                <ul>
                    <li>
                        <input
                            type="text"
                            class="form-control"
                            ng-class="{
                                'input-is-valid': !input.msg && input.msg !== undefined,
                                'input-is-invalid': input.msg && input.msg !== undefined,
                            }"
                            ng-model="selectionTag.search.name">
                    </li>
                    <li class="option"
                        ng-repeat="option in input.val | filter: selectionTag.search"
                        ng-click="option.is_selected = !option.is_selected"
                        ng-class="{'select-ul-active': option.is_selected}">
                        @{{option.name}}
                    </li>
                </ul>
            </div>
            <h5 class="d-inline" ng-repeat="tag in input.val | filter: {is_selected: true}">
            <span class="badge badge-soft-secondary m-b-5">
                @{{ tag.name }}
                <i class="fad fa-times pointer m-l-5" ng-click="tag.is_selected = !tag.is_selected"></i>
            </span>
        </h5>
        </ANY>

        <!-- Switch -->
        <ANY ng-switch-when="switch">
            <label class="toggle-switch">
                <input
                    class="form-control"
                    id="input_@{{$index}}"
                    type="checkbox"
                    ng-checked="input.val"
                    ng-click="input.val = !input.val"/>
                <span class="toggle-slider toggle-round"></span>
            </label>
        </ANY>

        <!-- Flip Switch -->
        <ANY ng-switch-when="flip-switch">
            <label class="flip-switch">
                <input
                    class="form-control"
                    id="input_@{{$index}}"
                    type="checkbox"
                    ng-checked="input.val"
                    ng-click="input.val = !input.val"/>
                <span class="labels" data-on="@{{ input.switchLabel.on }}" data-off="@{{ input.switchLabel.off }}"></span>
            </label>
        </ANY>


        <!-- Slug -->
        <ANY ng-switch-when="slug-parent">
            <input
                class="form-control slug-box-parent"
                ng-class="{
                    'input-is-valid': !input.msg && input.msg !== undefined,
                    'input-is-invalid': input.msg && input.msg !== undefined,
                }"
                id="input_@{{$index}}"
                type="text"
                ng-change="setSlugBox(input.val)"
                ng-model="input.val"/>
        </ANY>

        <ANY ng-switch-when="slug">
            <input
                class="form-control slug-box-model"
                ng-class="{
                    'input-is-valid': !input.msg && input.msg !== undefined,
                    'input-is-invalid': input.msg && input.msg !== undefined,
                }"
                id="input_@{{$index}}"
                type="text"
                ng-change="setSlugBox(input.val)"
                ng-model="input.val"/>
        </ANY>


        <!-- Slug live -->
        <ANY ng-switch-when="slug-parent-live">
            <input
                class="form-control slug-box-parent"
                ng-class="{
                    'input-is-valid': !input.msg && input.msg !== undefined,
                    'input-is-invalid': input.msg && input.msg !== undefined,
                }"
                id="input_@{{$index}}"
                type="text"
                ng-change="setSlugBox(input.val)"
                ng-blur="checkSlugAvailability()"
                ng-model="input.val"/>
        </ANY>

        <ANY ng-switch-when="slug-live">
            <input
                class="form-control slug-box-model"
                ng-class="{
                    'input-is-valid': !input.msg && input.msg !== undefined,
                    'input-is-invalid': input.msg && input.msg !== undefined || slugAvailabilityMessage,
                }"
                id="input_@{{$index}}"
                type="text"
                ng-change="setSlugBox(input.val)"
                ng-blur="checkSlugAvailability()"
                ng-model="input.val"/>
            <div class="invalid-feedback d-block" ng-if="!input.msg && slugAvailabilityMessage">
                @{{slugAvailabilityMessage}}
            </div>
        </ANY>

        <!-- Image -->
        <ANY ng-switch-when="image">
            <input
                class="form-control"
                ng-class="{
                    'input-is-valid': !input.msg && input.msg !== undefined,
                    'input-is-invalid': input.msg && input.msg !== undefined,
                }"
                accept="image/*"
                id="input_@{{$index}}"
                type="file"
                ng-fileread="input.val"
            /><br>
            <img class="img-preview border-image" alt="image" ng-src="@{{input.val}}" ng-if="input.val"/>
            <ANY class="pointer" ng-if="!input.val && input.temp">
                <a class="latest-post" ng-class="{'img-gray':deleteFileList.includes(key)}">
                    <img class="img-preview border-image" alt="image2" ng-src="@{{input.temp}}"
                         ng-click="showImagePreview(input.temp)"/>
                </a>
            </ANY>
            <ANY class="pointer" ng-if="input.isDelete && (input.val || input.temp)">
                <i class="fad fa-trash-alt fa-lg text-danger" ng-click="addDeleteFileList(key, 1)"
                   ng-if="!deleteFileList.includes(key)"></i>
                <i class="fad fa-trash-undo-alt fa-lg text-success" ng-click="addDeleteFileList(key, 0)"
                   ng-if="deleteFileList.includes(key)"></i>
            </ANY>
        </ANY>

        <!-- File select -->
        <!-- <ANY ng-switch-when="file-dropzone-select">
            <input
                class="form-control prevent-clicking-file"
                ng-class="{
                    'input-is-valid': !input.msg && input.msg !== undefined,
                    'input-is-invalid': input.msg && input.msg !== undefined,
                    'slug-box-parent border-2': input.isSlugParent
                }"
                id="input_@{{$index}}"
                type="file"
                ng-init='preventClickingFile()'
                ng-click='openFileManager()'
                ng-model="input.val"/>
        </ANY> -->

        <!-- Ckeditor -->
        <ANY ng-switch-when="ckeditor">
            <textarea
                class="form-control"
                ng-class="{
                'input-is-valid': !input.msg && input.msg !== undefined,
                'input-is-invalid': input.msg && input.msg !== undefined,
            }"
                id="input_@{{$index}}"
                ng-model="input.val"
                ckeditor
            ></textarea>
        </ANY>

        <!-- Meta -->
        <ANY ng-switch-when="meta">
            <textarea
                class="form-control readonly"
                ng-class="{
                'input-is-valid': !input.msg && input.msg !== undefined,
                'input-is-invalid': input.msg && input.msg !== undefined,
            }"
                id="input_@{{$index}}"
                ng-model="input.val"
                ng-change="setMetaBox()"
                ng-readonly="input.isReadOnly"
                rows="@{{input.rows}}"></textarea>
        </ANY>

        <!-- Textarea -->
        <ANY ng-switch-when="textarea">
            <textarea
                class="form-control"
                ng-class="{
                'input-is-valid': !input.msg && input.msg !== undefined,
                'input-is-invalid': input.msg && input.msg !== undefined,
            }"
                id="input_@{{$index}}"
                ng-model="input.val"
                rows="@{{input.rows}}"></textarea>
        </ANY>

        <!-- Default -->
        <ANY ng-switch-default>
            <input
                class="form-control"
                ng-class="{
                    'input-is-valid': !input.msg && input.msg !== undefined,
                    'input-is-invalid': input.msg && input.msg !== undefined,
                    'slug-box-parent border-2': input.isSlugParent
                }"
                id="input_@{{$index}}"
                type="@{{input.type}}"
                ng-model="input.val"/>
        </ANY>
    </ANY>

    <!-- Field require message -->
    <div class="invalid-feedback d-block">@{{input.msg}}</div>

</div>

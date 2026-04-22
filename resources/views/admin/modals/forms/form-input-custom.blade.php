<!-- Custom Is Identify Number -->
<ANY ng-switch-when="custom-is-identify-number">
    <div class="form-check form-switch form-switch-between" ng-class="{'d-inline': input.isInline}">
        <label class="form-check-label">@{{ input.switchLabel.off }}</label>@{{ thisForm.identify_number_key['isHideField'] }}
        <input
            type="checkbox"
            class="form-check-input @{{ input.className }}"
            id="input_@{{$index}}"
            ng-checked="input.val"
            ng-click="input.val = !input.val; thisForm.identify_number_key['isHideField'] = !input.val; thisForm.identify_number_key['isRequired'] = input.val"
        >
        <label class="form-check-label">@{{ input.switchLabel.on }}</label>
        <!-- {switchLabel: {on: 'Archive', off: 'Unarchived'}, className: 'is-valid', isInline: false} -->

    </div>

</ANY>


<!-- Selection Search Country -->
<ANY ng-switch-when="selection-search-country">
    <div class="form-control select-ul @{{env.FormSettings.formInputSize}}" ng-init="selectUl()">
        <label ng-click="input.select.search[input.select.key] = ''"> @{{input.select.label ? input.select.label : '- Select '+input.label+' -'}}
            <i class="bi-chevron-down l-icon"></i></label>
        <ul>
            <li ng-show="input.select.isShowSearch">
                <input type="text" class="form-control form-select-sm" ng-model="input.select.search[input.select.key]">
            </li>
            <li class="option" ng-repeat="option in input.select.options | filter: input.select.search"
                ng-click="input.val = option.id;input.select.label = option[input.select.key]; thisForm.state_id.val = ''; thisForm.state_id.select.label = '';"
                ng-class="{'select-ul-active':input.val == option.id}"
                {{-- ng-init="input.val == option.id ? input.select.label = option[input.select.key] : ''" --}}
            >
                @{{option[input.select.key]}}
                <ANY class="d-none">@{{input.select.label = input.val == option.id ? option[input.select.key] : input.select.label}}</ANY>
            </li>
        </ul>
    </div>
</ANY>

<!-- Selection Search State -->
<ANY ng-switch-when="selection-search-state">
    <div class="form-control select-ul @{{env.FormSettings.formInputSize}}" ng-init="selectUl()">
        <label ng-click="input.select.search[input.select.key] = ''"> @{{input.select.label ? input.select.label : '- Select '+input.label+' -'}}
            <i class="bi-chevron-down  l-icon"></i></label>
        <ul>
            <li ng-show="input.select.isShowSearch">
                <input type="text" class="form-control form-select-sm" ng-model="input.select.search[input.select.key]">
            </li>
            <li class="option" ng-repeat="option in input.select.options | filter: {country_id: thisForm.country_id.val, name: input.select.search.name}"
                ng-click="input.val = option.id;input.select.label = option[input.select.key]"
                ng-class="{'select-ul-active':input.val == option.id}"
                {{-- ng-init="input.val == option.id ? input.select.label = option[input.select.key] : ''" --}}
            >
                @{{option[input.select.key]}}
                <ANY class="d-none">@{{input.select.label = input.val == option.id ? option[input.select.key] : input.select.label}}</ANY>
            </li>
        </ul>
    </div>
</ANY>


{{--<!-- Custom Identify Number Key -->--}}
{{--<ANY ng-switch-when="custom-identify-number-key">--}}
{{--    <input--}}
{{--        type="@{{input.type}}"--}}
{{--        class="form-control @{{env.FormSettings.formInputSize}}"--}}
{{--        ng-class="{--}}
{{--            'is-valid': !input.msg && input.msg !== undefined,--}}
{{--            'is-invalid': input.msg && input.msg !== undefined,--}}
{{--        }"--}}
{{--        name="@{{key}}"--}}
{{--        placeholder="@{{input.placeholder}}"--}}
{{--        aria-label="@{{input.placeholder}}"--}}
{{--        id="input_@{{$index}}"--}}
{{--        ng-model="input.val"--}}
{{--    />--}}
{{--</ANY>--}}

<!-- Loan Calculation -->
<ANY ng-switch-when="loan-calculation">
    <input
        type="number"
        class="form-control @{{env.FormSettings.formInputSize}}"
        ng-class="{
                        'is-valid': !input.msg && input.msg !== undefined,
                        'is-invalid': input.msg && input.msg !== undefined,
                    }"
        name="@{{key}}"
        placeholder="@{{input.placeholder}}"
        aria-label="@{{input.placeholder}}"
        id="input_@{{$index}}"
        ng-model="input.val"
        ng-change="calculateLoanAmount()"
    />
</ANY>

<!-- Loan Calculation Readonly -->
<ANY ng-switch-when="loan-calculation-installments">
    <input
        type="text"
        class="form-control @{{env.FormSettings.formInputSize}}"
        ng-class="{
                        'is-valid': !input.msg && input.msg !== undefined,
                        'is-invalid': input.msg && input.msg !== undefined,
                    }"
        name="@{{key}}"
        placeholder="@{{input.placeholder}}"
        aria-label="@{{input.placeholder}}"
        id="input_@{{$index}}"
        ng-model="input.val"
        ng-change="calculateLoanAmount()"
{{--        readonly--}}
    />
</ANY>

<!-- Loan Calculation Readonly -->
<ANY ng-switch-when="loan-calculation-readonly">
    <input
        type="number"
        class="form-control @{{env.FormSettings.formInputSize}}"
        ng-class="{
                        'is-valid': !input.msg && input.msg !== undefined,
                        'is-invalid': input.msg && input.msg !== undefined,
                    }"
        name="@{{key}}"
        placeholder="@{{input.placeholder}}"
        aria-label="@{{input.placeholder}}"
        id="input_@{{$index}}"
        ng-model="input.val"
        ng-change="calculateLoanAmount()"
        readonly
    />
</ANY>

<!-- Checkbox Model -->
<ANY ng-switch-when="checkbox-model">
    <ANY ng-repeat="rowList in input.val">
        <!-- Checkbox -->
        <div class="form-check mb-3">
            <input type="checkbox" id="formCheck_@{{key}}_@{{ rowList.id }}" ng-model="rowList.is_selected" ng-checked="rowList.is_selected" class="form-check-input">
            <label class="form-check-label" for="formCheck_@{{key}}_@{{ rowList.id }}">@{{rowList.name}}</label>
        </div>
        <!-- End Checkbox -->
    </ANY>

</ANY>

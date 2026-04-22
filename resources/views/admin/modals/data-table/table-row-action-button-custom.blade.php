
<ANY ng-switch-when="loan">
    <a class="dropdown-item  text-success" href="@{{row.loanUrl}}"><i class="bi-cash-coin dropdown-item-icon  text-success"></i> Loan</a>
</ANY>

<ANY ng-switch-when="phoneBook">
    <a class="dropdown-item  text-dark" href="@{{row.phoneBookUrl}}"><i class="bi-journal-bookmark-fill dropdown-item-icon  text-dark"></i> Phone Book</a>
</ANY>

<ANY ng-switch-when="loanInstallment">
    <a class="dropdown-item  text-success" href="@{{row.loanUrl}}"><i class="bi-cash-coin dropdown-item-icon  text-success"></i> Installments</a>
</ANY>

<ANY ng-switch-when="bankAccount">
    <a class="dropdown-item  text-dark" href="@{{row.bankAccountUrl}}"><i class="bi-cash-coin dropdown-item-icon  text-dark"></i> Bank Accounts</a>
</ANY>

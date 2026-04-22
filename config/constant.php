<?php


define('ADMIN_NAME', 'admin');
define('ADMIN_NAMESPACE_PREFIX', 'Admin');

define('USER_NAMESPACE_PREFIX', 'User');
define('USER_NAMED_ROUTE_PREFIX', 'u:');

define('API_NAMESPACE_PREFIX', 'Api');

//define('INSTALLER_NAME','installer');
//define('INSTALLER_NAMESPACE_PREFIX','Installer');

define('API_DEBUG', false);

define('ACTION_LIST', [
    [
        'title' => '',
        'collapsed' => [
//            [
//                'label' => 'Dashboard',
//                'icon' => 'fad fa-home',
//                'routeName' => 'dashboard',
//                'activeRoute' => ['dashboard']
//            ],
            [
                'label' => 'Customer Loan',
                'icon' => 'fad fa-hand-holding-usd',
                'activeRoute' => ['customers', 'loans', 'loan.installments'],
                'item' => [
                    ['label' => 'Customer', 'routeName' => 'customers', 'activeRoute' => 'customers'],
                    ['label' => 'Loan', 'routeName' => 'loans', 'activeRoute' => 'loans'],
                    ['label' => 'Loan Installments', 'routeName' => 'loan.installments', 'activeRoute' => 'loan.installments'],
                    ['label' => 'Phone Book', 'routeName' => 'phone.books', 'activeRoute' => 'phone.books'],
                    ['label' => 'Bank Accounts', 'routeName' => 'bank.accounts', 'activeRoute' => 'bank.accounts'],
                ],
            ],
            [
                'label' => 'Loan',
                'icon' => 'fad fa-hand-holding-usd',
                'activeRoute' => ['loan.types', 'loan.purposes', 'loan.documents', 'loan.criterias'],
                'item' => [
                    ['label' => 'Loan Type', 'routeName' => 'loan.types', 'activeRoute' => 'loan.types'],
                    ['label' => 'Loan Purpose', 'routeName' => 'loan.purposes', 'activeRoute' => 'loan.purposes'],
                    ['label' => 'Loan Type Document', 'routeName' => 'loan.documents', 'activeRoute' => 'loan.documents'],
                    ['label' => 'Loan Type Criteria', 'routeName' => 'loan.criterias', 'activeRoute' => 'loan.criterias'],
                ],
            ],
            [
                'label' => 'Coupon',
                'icon' => 'fad fa-gift-card',
                'routeName' => 'coupons',
                'activeRoute' => ['coupons']
            ],
            [
                'label' => 'Master Data',
                'icon' => 'fad fa-cogs',
                'activeRoute' => ['company.names', 'educations', 'professions', 'salary.modes', 'bank.names'],
                'item' => [
                    ['label' => 'Company Name', 'routeName' => 'company.names', 'activeRoute' => 'company.names'],
                    ['label' => 'Education', 'routeName' => 'educations', 'activeRoute' => 'educations'],
                    ['label' => 'Profession', 'routeName' => 'professions', 'activeRoute' => 'professions'],
                    ['label' => 'Salary Mode', 'routeName' => 'salary.modes', 'activeRoute' => 'salary.modes'],
                    ['label' => 'Bank Name', 'routeName' => 'bank.names', 'activeRoute' => 'bank.names'],
                ],
            ],
        ],
    ],


]);


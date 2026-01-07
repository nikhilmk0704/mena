<?php
function getMenuItems(){
    $menus = [
        [
            'label' => lang('dashboard'),
            'icon' => 'zmdi zmdi-view-dashboard',
            'url' => site_url('dashboard'),
        ],
        [
            'label' => lang('clients'),
            'icon' => 'zmdi zmdi-accounts',
            'url' => '#',
            'items' => [
                [
                    'label' => lang('add_client'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('clients/form'),
                ],
                [
                    'label' => lang('view_clients'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('clients/index'),
                ],
            ],
        ],
        [
            'label' => 'Invoice - Mena',
            'icon' => 'zmdi zmdi-shopping-cart',
            'url' => '#',
            'items' => [
                [
                    'label' => lang('create_invoice'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => '#',
                    'htmlOptions' => [
                        'class' => 'create-invoice-mena',
                    ],
                ],
                [
                    'label' => lang('view_invoices'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('invoices/indexMena'),
                ]
                /*[
                    'label' => lang('view_recurring_invoices'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('invoices/recurring/index'),
                ],*/
            ],
        ],
        [
            'label' => 'Invoice - Vismaya',
            'icon' => 'zmdi zmdi-shopping-cart',
            'url' => '#',
            'items' => [
                [
                    'label' => lang('create_invoice'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => '#',
                    'htmlOptions' => [
                        'class' => 'create-invoice',
                    ],
                ],
                [
                    'label' => lang('view_invoices'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('invoices/index'),
                ]
                /*[
                    'label' => lang('view_recurring_invoices'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('invoices/recurring/index'),
                ],*/
            ],
        ],
        [
            'label' => lang('products'),
            'icon' => 'zmdi zmdi-dropbox',
            'url' => '#',
            'items' => [
                [
                    'label' => lang('create_product'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('products/form'),
                ],
                [
                    'label' => lang('view_products'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('products/index'),
                ],
                [
                    'label' => lang('product_families'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('families/index'),
                ],
            ],
        ],
        [
            'label' => lang('payments'),
            'icon' => 'zmdi zmdi-money',
            'url' => '#',
            'items' => [
                [
                    'label' => lang('enter_payment'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('payments/form'),
                ],
                [
                    'label' => lang('view_payments'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('payments/index'),
                ],
            ],
        ],
        [
            'label' => lang('reports'),
            'icon' => 'zmdi zmdi-trending-up',
            'url' => '#',
            'items' => [
                [
                    'label' => lang('invoice_aging'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('reports/invoice_aging'),
                ],
                [
                    'label' => lang('payment_history'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('reports/payment_history'),
                ],
                [
                    'label' => lang('sales_by_client'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('reports/sales_by_client'),
                ],
                [
                    'label' => lang('sales_by_date'),
                    'icon' => 'zmdi zmdi-play',
                    'url' => site_url('reports/sales_by_year'),
                ],
            ],
        ],
    ];

    return $menus;
}

function getGuestMenuItems(){
    $menus = [
        [
            'label' => lang('dashboard'),
            'icon' => 'zmdi zmdi-view-dashboard',
            'url' => site_url('guest'),
        ],
        [
            'label' => lang('quotes'),
            'icon' => 'zmdi zmdi-shopping-basket',
            'url' => site_url('guest/quotes/index'),
        ],
        [
            'label' => lang('invoices-vismaya'),
            'icon' => 'zmdi zmdi-shopping-cart',
            'url' => site_url('guest/invoices/index'),
        ],
        [
            'label' => lang('payments'),
            'icon' => 'zmdi zmdi-money',
            'url' => site_url('guest/payments/index'),
        ],
    ];

    return $menus;
}
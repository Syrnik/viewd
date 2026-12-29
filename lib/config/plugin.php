<?php
return array(
    'name'        => /*_wp*/('Product views counter'),
    'description' => /*_wp*/('See what shoppers view, in admin and storefront'),
    'img'         => 'img/viewd.png',
    'version'     => '2.1.0',
    'vendor'      => '670917',
    'handlers'    =>
        array(
            'backend_product'                 => 'hookBackendProduct',
            'backend_prod'                    => 'hookBackendProd',
            'backend_prod_content'            => 'hookBackendProdContent',
            'backend_prod_list_table'         => 'hookBackendProdListTable',
            'backend_prod_list_table_columns' => 'hookBackendProdListTableColumns',
            'frontend_head'                   => 'hookFrontendHeadProduct',
            'frontend_product'                => 'hookFrontendProduct'
        ),
    'frontend'    => true,
);

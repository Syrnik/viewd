<?php
return array(
    'name'     => 'Количество просмотров',
    'img'      => 'img/viewd.png',
    'version'  => '2.0.3',
    'vendor'   => '670917',
    'handlers' =>
        array(
            'backend_product'                 => 'hookBackendProduct',
            'backend_prod'                    => 'hookBackendProd',
            'backend_prod_content'            => 'hookBackendProdContent',
            'backend_prod_list_table'         => 'hookBackendProdListTable',
            'backend_prod_list_table_columns' => 'hookBackendProdListTableColumns',
            'frontend_head'                   => 'hookFrontendHeadProduct',
            'frontend_product'                => 'hookFrontendProduct'
        ),
    'frontend' => true,
);

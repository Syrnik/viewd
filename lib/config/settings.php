<?php
return [
    'frontend_product' => [
        'control_type' => waHtmlControl::RADIOGROUP,
        'value'        => 'block_aux',
        'title'        => /*_wp*/('Display on the product card'),
        'description'  => /*_wp*/('Select the location where the pageview counter will be displayed at the standard points of the template. Select "Switch off" to use the helper for manual placement in the template.'),
        'options'      => [
            ['value' => 'block_aux', 'title' => /*_wp*/('Side column (frontend_product.block_aux)')],
            ['value' => 'menu',      'title' => /*_wp*/('Product menu area (frontend_product.menu)')],
            ['value' => '0',         'title' => /*_wp*/('Switch off')],
        ],
    ]
];
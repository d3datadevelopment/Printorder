<?php

$sLangName = "English";

$aLang = array(
    'charset'                    => 'UTF-8',
    'D3_ORDERPRINT_NOFILE_ERROR' => 'File-error. Please contact the administration of the shop.',
    'D3_ORDERPRINT_PRINT'        => 'print order confirmation',
    'D3_ORDERPRINT_CLOSE'        => 'close window',
    'D3_ORDERPRINT_HEADER'       => 'order confirmation',
    'D3_ORDERPRINT_LINK'         => 'Click here to print the order confirmation',
    // Menu
    'd3mxprintorders'                                 => '<i class=\'fa fa-print\'></i> Print Orders',
    'd3mxprintorders_settings'                        => 'Settings',
    'd3tbclprintorders_main'                          => 'Main',
    // Module settings – Admin
    'D3_ORDERPRINT_MODULNAME'                         => 'Print order confirmation',
    'D3_ORDERPRINT_GENERAL_SAVE'                      => 'Save',
    'D3_ORDERPRINT_RECACHING_BTN'                     => 'Generate old order confirmations',
    'D3_ORDERPRINT_RECACHING_HELP'                    => 'Order confirmations for printing are automatically generated for each new order only while the module is active. '
        . 'With this function, you can generate confirmations for orders received before the module was installed.<br><br>'
        . 'This process can take some time, depending on the number of orders to be processed.',
    'D3_ORDERPRINT_PATHTOFILES'                       => 'Path',
    'D3_ORDERPRINT_PATHTOFILES_HELP'                  => 'Enter an alternative path where the files for each order confirmation are stored. '
        . 'Please note that the module does not create this path automatically; it must first be created via FTP.<br><br>'
        . 'By default, files are stored in: yourShopRoot/<b>export/d3printorder/</b>.',
    'D3_ORDERPRINT_CLEAR_OLD_DATA'                    => 'Correct old data structure',
    'D3_ORDERPRINT_CLEAR_OLD_DATA_HELP'               => 'Use this function to adapt the data to the new structure. '
        . 'All orders stored in the old directory within the module are moved to the new directory. The old directory '
        . 'within the module is then removed.<br><br>'
        . 'This process can take some time, depending on the number of orders to be processed.',
    // Module update messages
    'D3_ORDERPRINT_UPDATE_FOLDER_FOR_ORDERPRINTS'     => 'In this module version, order confirmations are stored '
        . 'in a directory outside the module. The order confirmations generated so far cannot be moved automatically '
        . 'as part of this update. Please move them manually now.<br><br>'
        . 'Move the contents of the directory: %s'
        . '<br>to the new directory: %s'
        . '<br><br>Then remove the directory: %s',
    'D3_ORDERPRINT_AUTOUPDATE_FOLDER_FOR_ORDERPRINTS' => 'In this module version, order confirmations are stored '
        . 'in a directory outside the module. The new directory is: %s'
        . '<br><br>During this update step, the order confirmations generated so far are automatically moved '
        . 'to the new directory.',
);






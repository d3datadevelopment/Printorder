<?php
/**
 * This Software is the property of Data Development and is protected
 * by copyright law - it is NOT Freeware.
 * Any unauthorized use of this software without a valid license
 * is a violation of the license agreement and will be prosecuted by
 * civil and criminal law.
 * http://www.shopmodule.com
 *
 * @copyright (C) D3 Data Development (Inh. Thomas Dartsch)
 * @author        D3 Data Development <support@shopmodule.com>
 * @link          http://www.oxidmodule.com
 */

use D3\Printorder\setup as ModuleSetup;

/**
 * Module information
 */
$aModule = array(
    'd3FileRegister' => array(
        'd3/printorder/metadata.php',
        'd3/printorder/d3metadata.php',
        'd3/printorder/setup/Events.php',
        'd3/printorder/setup/InstallRoutine.php',
        'd3/printorder/IntelliSenseHelper.php',


        'd3/printorder/Modules/Application/Model/d3_oxorder_printorder.php',
        'd3/printorder/Modules/Application/Model/d3_oxorderarticle_printorder.php',
        'd3/printorder/Modules/Core/d3_oxemail_printorder.php',

        'd3/printorder/Application/Controller/Admin/adminList.php',
        'd3/printorder/Application/Controller/Admin/main.php',
        'd3/printorder/Application/Controller/Admin/settings.php',
        'd3/printorder/Application/Controller/Admin/support.php',
        'd3/printorder/Application/Controller/printorderPreview.php',
        'd3/printorder/Application/Model/printOrder.php',

        'd3/printorder/Application/translations/de/d3orderprint_lang.php',
        'd3/printorder/Application/translations/en/d3orderprint_lang.php',

        'd3/printorder/Application/views/admin/de/d3orderprint_lang.php',
        'd3/printorder/Application/views/admin/de/module_options.php',
        'd3/printorder/Application/views/admin/en/d3orderprint_lang.php',
        'd3/printorder/Application/views/admin/en/module_options.php',

        'd3/printorder/Application/views/admin_smarty/de/d3orderprint_lang.php',
        'd3/printorder/Application/views/admin_smarty/de/module_options.php',
        'd3/printorder/Application/views/admin_smarty/en/d3orderprint_lang.php',
        'd3/printorder/Application/views/admin_smarty/en/module_options.php',
        'd3/printorder/Application/views/admin_twig/de/d3orderprint_lang.php',
        'd3/printorder/Application/views/admin_twig/de/module_options.php',
        'd3/printorder/Application/views/admin_twig/en/d3orderprint_lang.php',
        'd3/printorder/Application/views/admin_twig/en/module_options.php',

        'd3/printorder/views/smarty/admin/settingsprintorder.tpl',
        'd3/printorder/views/smarty/email_order_cust_print.tpl',
        'd3/printorder/views/smarty/flow/d3printorder_account_order.tpl',
        'd3/printorder/views/smarty/blocks/account_order_history_cart_items.tpl',
        'd3/printorder/views/smarty/blocks/d3printorder_order_overview.tpl',
        'd3/printorder/views/smarty/blocks/d3printorder_page_checkout_thankyou.tpl',

        'd3/printorder/views/twig/admin/settingsprintorder.html.twig',
        'd3/printorder/views/twig/email_order_cust_print.html.twig',
        'd3/printorder/views/twig/apex/account_order.html.twig',
        'd3/printorder/views/twig/extensions/themes/default/page/account/order.html.twig',
        'd3/printorder/views/twig/extensions/themes/default/page/checkout/thankyou.html.twig',
        'd3/printorder/views/twig/extensions/themes/admin_twig/order_overview.html.twig'
    ),
    'd3SetupClasses' => array(
        ModuleSetup\InstallRoutine::class,
    ),
);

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
use OxidEsales\Eshop\Application\Model as OxidModel;
use OxidEsales\Eshop\Core as OxidCore;


/**
 * Metadata version
 */
$sMetadataVersion = '2.1';

$sModuleId = 'd3printorder';

$aModule = [
    'id'             => $sModuleId,
    'title'          => '(D3) Bestellbestätigung drucken',
    'description'    => [
        'de' => 'Speichert beim Abschließen einer Bestellung die HTML-E-Mail an den Kunden. ' //
            . 'Ermöglicht dadurch das nachträgliche Ausdrucken der Bestellbestätigung.<br><br>' //
            . 'Dies kann auch für bereits existierende Bestellungen im Nachgang erfolgen. Beachten Sie hier, ' //
            . 'dass Bestellungen mit fehlenden (im Shop gelöschte) Artikeln ggf. nicht mehr vollständig ' //
            . 'bearbeitet werden können.',
        'en' => 'n/a',
    ],
    'thumbnail'      => 'picture.png',
    'version'        => '6.0.0.0',
    'author'         => 'D³ Data Development (Inh.: Thomas Dartsch)',
    'email'          => 'support@shopmodule.com',
    'url'            => 'http://www.oxidmodule.com/',
    'extend'         => [
        OxidCore\Email::class                       => D3\Printorder\Modules\Core\d3_oxemail_printorder::class,
        OxidModel\Order::class                      => D3\Printorder\Modules\Application\Model\d3_oxorder_printorder::class,
        OxidModel\OrderArticle::class               => D3\Printorder\Modules\Application\Model\d3_oxorderarticle_printorder::class,
    ],
    'controllers'          => [
        'printorder'               => D3\Printorder\Application\Model\printOrder::class,
        'printorderpreview'        => D3\Printorder\Application\Controller\printorderPreview::class,

        //Admin
        'd3_printorder_main'       => D3\Printorder\Application\Controller\Admin\main::class,
        'd3_printorder_support'    => D3\Printorder\Application\Controller\Admin\support::class,
        'd3_printorder_admin_list' => D3\Printorder\Application\Controller\Admin\adminList::class,
        'd3_printorder_settings'   => D3\Printorder\Application\Controller\Admin\settings::class,
    ],
    'templates'      => [
        '@'.$sModuleId.'/admin/settingsprintorder.tpl' => 'views/smarty/admin/settingsprintorder.tpl',
        '@'.$sModuleId.'/email_order_cust_print.tpl'   => 'views/smarty/email_order_cust_print.tpl',
        '@'.$sModuleId.'/flow/account_order.tpl'       => 'views/smarty/flow/d3printorder_account_order.tpl',
        '@'.$sModuleId.'/wave/account_order.tpl'       => 'views/smarty/flow/d3printorder_account_order.tpl',
    ],
    'events'         => [
        'onActivate' => ModuleSetup\Events::class.'::onActivate',
    ],
    'blocks'         => [
        [
            'template' => 'page/account/order.tpl',
            'block'    => 'account_order_history_cart_items',
            'file'     => 'views/smarty/blocks/account_order_history_cart_items.tpl',
        ],
        [
            'template' => 'page/checkout/thankyou.tpl',
            'block'    => 'checkout_thankyou_proceed',
            'file'     => 'views/smarty/blocks/d3printorder_page_checkout_thankyou.tpl'
        ],
        [
            'template' => 'order_overview.tpl',
            'block'    => 'admin_order_overview_customer_number',
            'file'     => 'views/smarty/blocks/d3printorder_order_overview.tpl'
        ],
    ],
    'settings' => [
        [
            'group'     => 'd3thememapping_module',
            'name'      => 'd3custParentThemeMappedToApex_'.$sModuleId,
            'type'      => 'str',
            'value'     => ''
        ],
        [
            'group'     => 'd3thememapping_module',
            'name'      => 'd3custParentThemeMappedToFlow_'.$sModuleId,
            'type'      => 'str',
            'value'     => ''
        ],
    ],
];

<?php
/**
 * @copyright ® D³ Data Development
 *
 * This Software is the property of Data Development and is protected
 * by copyright law - it is NOT Freeware.
 *
 * Any unauthorized use of this software without a valid license
 * is a violation of the license agreement and will be prosecuted by
 * civil and criminal law.
 *
 * http://www.shopmodule.com
 *
 * @copyright (C) D3 Data Development (Inh. Thomas Dartsch)
 * @author        D3 Data Development <support@shopmodule.com>
 * @link          http://www.oxidmodule.com
 */

namespace D3\Printorder\Application\Controller\Admin;

use D3\Printorder\Application\Model\printOrder;
use D3\ModCfg\Application\Controller\Admin\d3_cfg_mod_main;
use D3\ModCfg\Application\Model\Configuration\d3_cfg_mod;

/**
 * Class settingsMain
 */
class settings extends d3_cfg_mod_main
{
    protected $_sThisTemplate = '@d3printorder/admin/settingsprintorder';

    protected $_sModId = 'd3printorder';

    protected $_sHelpLinkMLAdd = '';

    protected $printOrderHandler = null;

    /**
     * @return printOrder::class
     */
    public function getPrintOrderHandler()
    {
        if(empty($this->printOrderHandler) || !($this->printOrderHandler instanceof printOrder)){
            $this->printOrderHandler = oxNew(printOrder::class);
        }

        return $this->printOrderHandler;
    }

    /**
     * @return mixed
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function render()
    {
        $blOldPrintorders       = false;
        $blShowRecachingInAdmin = false;

        if (d3_cfg_mod::get('d3printorder')->isActive()) {
            $blOldPrintorders       = $this->getPrintOrderHandler()->showButtonToMoveOldOrderPrintsToNewDir();
            $blShowRecachingInAdmin = $this->getPrintOrderHandler()->showRecachingInAdmin();
        }

        $this->addTplParam('blOldPrintorders', $blOldPrintorders);
        $this->addTplParam('blShowRecachingInAdmin', $blShowRecachingInAdmin);

        return parent::render();
    }

    /**
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function moveOldPrintOrderFilesToNewDir()
    {
        if (d3_cfg_mod::get('d3printorder')->isActive()) {
            $this->getPrintOrderHandler()->moveOldOrderPrintsToNewDir();
        }
    }

    /**
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function d3printorder_recaching()
    {
        $this->getPrintOrderHandler()->d3recachingOrder();
    }

    /**
     * template getter for modulesettings
     *
     * @param $sSetting
     *
     * @return mixed
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     */
    public function getModuleSetting($sSetting)
    {
        return $this->getPrintOrderHandler()->getOption($sSetting);
    }
}

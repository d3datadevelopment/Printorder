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

namespace D3\Printorder\Modules\Application\Model;

use D3\ModCfg\Application\Model\Configuration\d3_cfg_mod;
use D3\ModCfg\Application\Model\Log\d3log;
use D3\Printorder\Application\Model\printOrder;

use Exception;
use OxidEsales\Eshop\Application\Model\UserPayment;
use OxidEsales\Eshop\Core\DatabaseProvider;
use OxidEsales\Eshop\Application\Model\DeliverySet;
use OxidEsales\Eshop\Application\Model\Payment;
use OxidEsales\Eshop\Application\Model\Basket;
use OxidEsales\Eshop\Application\Controller\ThankYouController;
use OxidEsales\Eshop\Core\Registry;

/**
 * Class d3_oxorder_printorder
 */
class d3_oxorder_printorder extends d3_oxorder_printorder_parent
{
    protected $printOrderHandler = null;

    /**
     * @return printOrder
     */
    public function getPrintOrderHandler()
    {
        if(empty($this->printOrderHandler) || !($this->printOrderHandler instanceof printOrder)){
            $this->printOrderHandler = oxNew(printOrder::class);
        }

        return $this->printOrderHandler;
    }

    /**
     * @return string|null
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function d3GetPrintOrderPreviewLink()
    {
        $sOrderId = $this->getId();
        $oPrintOrderHandler = $this->getPrintOrderHandler();

        if (Registry::getConfig()->isAdmin()) {
            return $oPrintOrderHandler->getPreviewLink($sOrderId);
        }

        $oUser = $this->getUser();
        if ($oUser && $this->oxorder__oxuserid->value === $oUser->getId()) {
            return $oPrintOrderHandler->getPreviewLink($sOrderId);
        }

        $oActiveView = Registry::getConfig()->getActiveView();
        if ($oActiveView instanceof ThankYouController) {
            $oThankYouOrder = $oActiveView->getOrder();
            if ($oThankYouOrder && $oThankYouOrder->getId() === $sOrderId) {
                $aAllowedOrderIds = Registry::getSession()->getVariable('d3printorder_guest_preview_order_ids');
                $aAllowedOrderIds = is_array($aAllowedOrderIds) ? $aAllowedOrderIds : [];
                $aAllowedOrderIds[$sOrderId] = true;
                Registry::getSession()->setVariable('d3printorder_guest_preview_order_ids', $aAllowedOrderIds);

                return $oPrintOrderHandler->getPreviewLink($sOrderId);
            }
        }

        return null;
    }

    /**
     * @param null $sOrderId
     *
     * @return bool|string
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function d3GetPrintOrderFilePath($sOrderId = null)
    {
        if (empty($sOrderId)) {
            $sOrderId = $this->getId();
        }

        return $this->getPrintOrderHandler()->getExistingFilePath($sOrderId);
    }

    /**
     * @return  Basket
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function getBasket()
    {
        $oReturn = parent::getBasket();

        if (d3_cfg_mod::get('d3printorder')->isActive()) {
            if (empty($oReturn)) {
                $oReturn = $this->d3getBasketFromOrder();
            }
        }

        return $oReturn;
    }

    /**
     * Returns order payment
     *
     * @return UserPayment
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function getPayment()
    {
        if (!d3_cfg_mod::get('d3printorder')->isActive()) {

            return parent::getPayment();
        }

        $oReturn = parent::getPayment();
        if (!empty($oReturn)) {
            return $oReturn;
        }

        // payment is empty, try to load it from order
        $oPayment     = oxNew(Payment::class);
        $sPaymentOxid = $this->getBasket()->getPaymentId();
        if ($oPayment->load($sPaymentOxid)) {
            $oReturn = $this->setPayment($sPaymentOxid);

            return $oReturn;
        }

        // try loading oxempty (standard-oxid-payment)
        $oDb          = DatabaseProvider::getDb(DatabaseProvider::FETCH_MODE_ASSOC);
        $sSelect      = "SELECT oxid FROM oxpayments WHERE oxid = 'oxempty'";
        $sPaymentOxid = $oDb->getOne($sSelect);

        if ($oPayment->load($sPaymentOxid)) {
            // oxpayment not fount/settet
            d3_cfg_mod::get('d3printorder')->d3getLog()->Log(
            d3log::INFO,
            __CLASS__,
            __FUNCTION__,
            __LINE__,
            'oxpayment not found', //
            'order id: ' . $this->getId() . PHP_EOL //
            . 'order nr: ' . $this->oxorder__oxordernr->value . PHP_EOL //
            . 'oxpaymenttype: ' . $this->oxorder__oxpaymenttype->value . PHP_EOL //
            . 'set to oxempty' //
            );

            $oReturn = $this->setPayment($sPaymentOxid);

            return $oReturn;
        }

        // loading next active Payment
        // payment dont is assiziated to shops AND oxshopid = " . $oDb->quote($this->getShopId());
        $sSelect      = "SELECT oxid FROM oxpayments WHERE oxactive = '1'";
        $sPaymentOxid = $oDb->getOne($sSelect);

        // oxpayment not fount/settet
        d3_cfg_mod::get('d3printorder')->d3getLog()->Log(
        d3log::INFO,
        __CLASS__,
        __FUNCTION__,
        __LINE__,
        'oxpayment not found', //
        'order id: ' . $this->getId() . PHP_EOL //
        . 'order nr: ' . $this->oxorder__oxordernr->value . PHP_EOL //
        . 'oxpaymenttype: ' . $this->oxorder__oxpaymenttype->value . PHP_EOL //
        . 'set to next active payment in shop' //
        );

        $oReturn = $this->setPayment($sPaymentOxid);

        return $oReturn;
    }

    /**
     * @return null|Basket
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function d3getBasketFromOrder()
    {
        $oBasket = null;

        try {
            /** @var \OxidEsales\Eshop\Application\Model\Basket $oBasket */
            $oBasket = $this->getOrderBasket();

            // add order articles to virtual basket and calculate basket
            $this->addOrderArticlesToBasket($oBasket, $this->getOrderArticles(true));
            $oBasket->calculateBasket(true);

        } catch (Exception $oE) {
            d3_cfg_mod::get('d3printorder')->d3getLog()->Log(
            d3log::ERROR,
            __CLASS__,
            __FUNCTION__,
            __LINE__,
            'can not load basket from order', //
            '' . $oE->getMessage()
            );
        }

        return $oBasket;
    }

    /**
     * Returns order deliveryset object
     *
     * @return DeliverySet
     * @throws \D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException
     * @throws \D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception
     * @throws \Doctrine\DBAL\DBALException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseConnectionException
     * @throws \OxidEsales\Eshop\Core\Exception\DatabaseErrorException
     * @throws \OxidEsales\Eshop\Core\Exception\StandardException
     */
    public function getDelSet()
    {
        $oDelset = parent::getDelSet();

        if (d3_cfg_mod::get('d3printorder')->isActive() && empty($oDelset->oxdeliveryset__oxtitle->value)) {

            // versandart / oxdelset not fount/settet
            d3_cfg_mod::get('d3printorder')->d3getLog()->Log(
            d3log::INFO,
            __CLASS__,
            __FUNCTION__,
            __LINE__,
            'oxdeliveryset not found', //
            'order id: ' . $this->getId() . PHP_EOL //
            . 'order nr: ' . $this->oxorder__oxordernr->value . PHP_EOL //
            . 'oxdeltype: ' . $this->oxorder__oxdeltype->value . PHP_EOL //
            . 'set to next active oxdeliveryset in this shop' //
            );

            $oDb         = DatabaseProvider::getDb(DatabaseProvider::FETCH_MODE_ASSOC);
            $sSelect     = "SELECT oxid FROM oxdeliveryset WHERE oxactive = '1' AND oxshopid = " . $oDb->quote($this->getShopId());
            $sDelsetOxid = $oDb->getOne($sSelect);

            // load deliveryset info
            $this->_oDelSet = oxNew(DeliverySet::class);
            $this->_oDelSet->load($sDelsetOxid);

            return $this->_oDelSet;
        }

        return $oDelset;
    }
}

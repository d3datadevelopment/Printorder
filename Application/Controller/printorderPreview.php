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

namespace D3\Printorder\Application\Controller;


use \OxidEsales\Eshop\Core\Registry;
use \OxidEsales\Eshop\Core\Request;
use OxidEsales\Eshop\Application\Model\Order;
use D3\Printorder\Application\Model\printOrder;

/**
 * Class printorderPreview
 * class_alias(\OxidEsales\Eshop\Application\Controller\FrontendController::class, 'oxubase');
 */
class printorderPreview extends \OxidEsales\Eshop\Application\Controller\FrontendController
{

    protected $_sThisTemplate = '@d3printorder/email_order_cust_print';

    /**
     * @return null
     */
    public function render()
    {
        $sHtmlPath = null;
        $sRet      = parent::render();
        $sOrderId  = Registry::get(Request::class)->getRequestEscapedParameter('orderid');

        if (!empty($sOrderId)) {
            $oPrintOrder = oxNew(printOrder::class);
            $blMayViewOrder = $this->isAdmin();

            if (!$blMayViewOrder) {
                $oOrder = oxNew(Order::class);
                $oUser = $this->getUser();
                $blOrderLoaded = $oOrder->load($sOrderId);
                $blMayViewOrder = $blOrderLoaded && (
                    ($oUser && $oOrder->getFieldData('oxuserid') === $oUser->getId())
                    || $oPrintOrder->isGuestPreviewAllowedInCurrentSession($sOrderId)
                );
            }

            if ($blMayViewOrder) {
                $sHtmlPath = $oPrintOrder->getExistingFilePath($sOrderId);
            }
        }

        if (!empty($sOrderId) && !empty($sHtmlPath)) {
            $this->addTplParam('oConf', Registry::getConfig());
            $this->addTplParam('sHtmlPath', $sHtmlPath);
            $this->addTplParam('sHtmlContent', file_get_contents($sHtmlPath));
            $this->addTplParam('hasFile', true);
        }

        return $sRet;
    }
}

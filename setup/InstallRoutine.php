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

namespace D3\Printorder\setup;

use D3\ModCfg\Application\Model\Install\d3install_updatebase;
use OxidEsales\Eshop\Core\Registry;
use D3\Printorder\Application\Model\printOrder;

class InstallRoutine extends d3install_updatebase
{
    public $sModKey = 'd3printorder';
    public $sModName = 'Bestellbestätigung drucken';
    public $sModVersion = '6.0.0.0';
    public $sModRevision = '6000';

    public $sBaseConf = '--------------------------------------------------------------------------------
yX0v2==Zzl4VktUWWcrVzQ0SHg5dU4yRVY0eHFYM2xLUTlDM1VDZjB3TDZBNXIzUXFoTE5VN0lOUlJJM
3JwNHB3MSt5WXpwdDE4eW5INzcwZ3hncktPMng1TkJBQ095Y3AxbUdSSDVjemFNSWwraG1ZUnhMcDhoe
HJDd0h5L0tOa3BxWnZKQnB0Y1hLd2Z2cTNwUEVlMlp3UHhucVFyNURzU1kwNUtwUG50UnBlcFFhMDkrZ
kVGRmZ3UmpEcVpiM0NkeElTSEt1eGo0SkVTMkJBb3hKcjRoTUgyRm5uN1Y3Q1ltdWJCTEV1ZzdjU1ZUe
HZISHFGV0lJbEpjMXlXSE9IcGhxVW5XV0VYRG1MVmNXbGxNeWplRlF4Z1g2aUpjK1h5bHFJQlZpMkdtS
UVmL0lvVmUzN3poYXFXdWF1Yzh0K2l6THkxaE51ZGpmbWVJVCtLU2tINHBLaGhRPT0=
--------------------------------------------------------------------------------';

    /**
     * minimale Modul-Connector Versionsprüfung für die Installation
     */
    public $sMinModCfgVersion = '7.4.1.0';
    public $sRequirements = '';
    public $sBaseValue = '';

    protected $_aUpdateMethods = [
        [
            'check' => 'checkModCfgItemExist',
            'do'    => 'updateModCfgItemExist',
        ],
        [
            'check' => 'hasOldOrderPrintFiles', // alter Printorder-Pfad sowie Dateien vorhanden?
            'do'    => 'updateOldOrderPrintFiles',
        ],
        [
            'check' => 'hasOldModuleItems', // alte oxconfig-Einträge vorhanden?
            'do'    => 'deleteOldModuleItems',
        ],
        [
            'check' => 'checkModCfgSameRevision',
            'do'    => 'updateModCfgSameRevision',
        ],
    ];

    public $aFields = [];
    public $aIndizes = [];
    protected $_aRefreshMetaModuleIds = ['d3printorder'];

    /******************************************************************************************************************/
    /*** eigene Printorder - Variablen und  Methoden ******************************************************************/
    /******************************************************************************************************************/
    protected $printOrderHandler = null;

    /**
     * @return d3PrintOrder|null|object
     */
    public function getPrintOrderHandler()
    {
        if(empty($this->printOrderHandler) || false == ($this->printOrderHandler instanceof printOrder)){
            $this->printOrderHandler = oxNew(printOrder::class);
        }

        return $this->printOrderHandler;
    }

    /**
     * Prüft ob innerhalb des Modulverzeichnisses Bestellbestätigungs-Files liegen
     *
     * @return bool
     * TRUE  - Dateien sind vorhanden und müssen verschoben werden
     * FALSE - keine Altlasten vorhanden, kein Update dazu notwendig
     */
    public function hasOldOrderPrintFiles()
    {
        $sOldPath = $this->getPrintOrderHandler()->getOldPrintOrderFolder();

        if (is_dir($sOldPath)) {
            if (false == Registry::getSession()->getVariable('bld3printorder_hasFilesInOldPath')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Dateien automatisch verschieben, wenn die max. Anzahl an Files bei 10.000 oder weniger
     * andernfalls wird eine Meldung, mit der Aufforderung des manuelen Verschiebens ausgegeben
     *
     * @return bool
     */
    public function updateOldOrderPrintFiles()
    {
        $blRet = true;

        $sNewPath = $this->getPrintOrderHandler()->getPrintOrderFolder();
        $sOldPath = $this->getPrintOrderHandler()->getOldPrintOrderFolder();

        if ($this->hasOldOrderPrintFiles()) {
            if ($this->getPrintOrderHandler()->canMoveFilesInAutoUpdate()) {
                $sTranslation = Registry::getLang()->translateString('D3_ORDERPRINT_AUTOUPDATE_FOLDER_FOR_ORDERPRINTS');
                $sTranslation = sprintf($sTranslation, $sNewPath);
                $blRet        = $this->_confirmMessage($sTranslation);

                if ($this->hasExecute()) {
                    $this->getPrintOrderHandler()->moveOldOrderPrintsToNewDir();
                    Registry::getSession()->setVariable('bld3printorder_hasFilesInOldPath', 1);
                }
            } else {
                $aArgs        = array($sOldPath, $sNewPath, $sOldPath);
                $sTranslation = Registry::getLang()->translateString('D3_ORDERPRINT_UPDATE_FOLDER_FOR_ORDERPRINTS');
                $sTranslation = vsprintf($sTranslation, $aArgs);
                $blRet        = $this->_confirmMessage($sTranslation);
            }
        }

        return $blRet;
    }
}

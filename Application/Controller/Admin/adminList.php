<?php
/**
 * @copyright © D³ Data Development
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
 * @author    D3 Data Development <support@shopmodule.com>
 * @link      http://www.oxidmodule.com
 */

namespace D3\Printorder\Application\Controller\Admin;

use D3\ModCfg\Application\Controller\Admin\d3_cfg_mod_list;

/**
 * Class adminList
 */
class adminList extends d3_cfg_mod_list
{
    protected $_blD3ShowLangSwitch = false;

    /**
     * @return string
     */
    public function render()
    {
        $return = parent::render();
        $this->addTplParam('default_edit', 'd3_printorder_settings');

        return $return;
    }
}

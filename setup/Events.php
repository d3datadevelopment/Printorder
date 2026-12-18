<?php

namespace D3\Printorder\setup;

use D3\ModCfg\Application\Model\Install\d3install;

class Events
{
    public static function onActivate()
    {
        d3install::checkUpdateStart();
    }
}

<?php
/**
 * kwtSMS - upgrade to 1.1.0
 *
 * Moves the kwtSMS page into the left Modules menu.
 *
 * @author    kwtSMS <support@kwtsms.com>
 * @copyright kwtSMS
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_1_0($module)
{
    KwtsmsInstaller::moveTab();

    // Always true: false would switch the module off and stop the shop's SMS.
    return true;
}

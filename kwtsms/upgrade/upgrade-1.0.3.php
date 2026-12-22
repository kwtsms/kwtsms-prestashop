<?php
/**
 * kwtSMS - upgrade to 1.0.3
 *
 * Deletes the kwtsms.log files that older versions wrote into the shop folders.
 * They held recipient numbers and message texts and could be opened from the web.
 *
 * @author    kwtSMS <support@kwtsms.com>
 * @copyright kwtSMS
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_0_3($module)
{
    KwtsmsInstaller::removeOldLogFiles();

    // Always true: false would switch the module off and stop the shop's SMS.
    // A file that is left is reported in the PrestaShop log and on the module page.
    return true;
}

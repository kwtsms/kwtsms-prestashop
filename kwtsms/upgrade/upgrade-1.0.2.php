<?php
/**
 * kwtSMS - upgrade to 1.0.2
 *
 * 2026-12-03 21:58 +03: points_charged becomes decimal(12,4) so decimal credits from the API are kept (#2172).
 * Existing rows keep their values. Runs once when the module files are newer than the installed version.
 *
 * @author    kwtSMS <support@kwtsms.com>
 * @copyright kwtSMS
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_0_2($module)
{
    return Db::getInstance()->execute(
        'ALTER TABLE `' . _DB_PREFIX_ . 'kwtsms_log` MODIFY `points_charged` decimal(12,4) NOT NULL DEFAULT 0'
    );
}

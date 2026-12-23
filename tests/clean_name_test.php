<?php
/*
 * Names and product names in SMS placeholders, rendered with stub PrestaShop classes.
 * Usage: php tests/clean_name_test.php [repo root]   (sends nothing, no network, no DB)
 */

define('_PS_VERSION_', '8.0.0');
define('_DB_PREFIX_', 'ps_');

class Configuration
{
    public static function get($key)
    {
        return $key === 'PS_SHOP_NAME' ? 'My.Shop' : '';
    }
}

class Db
{
    public static $body = '';

    public static function getInstance()
    {
        return new self();
    }

    public function getRow($sql)
    {
        return array('active' => 1, 'content_en' => self::$body, 'content_ar' => self::$body);
    }
}

function pSQL($value)
{
    return $value;
}

require (isset($argv[1]) ? $argv[1] : dirname(__DIR__)) . '/kwtsms/classes/KwtsmsTemplateManager.php';

$fail = 0;
$total = 0;
function check($label, $body, array $data, $want)
{
    global $fail, $total;
    ++$total;
    Db::$body = $body;
    $got = KwtsmsTemplateManager::render('x', $data);
    if ($got !== $want) {
        ++$fail;
        echo "FAIL $label: " . var_export($got, true) . "\n";
    }
}

function name($label, $in, $want)
{
    check($label, '{customer_name}', array('{customer_name}' => $in), $want);
}

name('link', 'Win a prize evil.com/x', 'Win a prize evil com x');
name('newline', "Ali\r\nCall now", 'Ali Call now');
name('long arabic', str_repeat('ع', 40), str_repeat('ع', 30));
foreach (array('محمد العلي', "O'Brien", 'Al-Sabah', 'Abdul Rahman Al Mutairi') as $n) {
    name('normal ' . $n, $n, $n);
}
name('dr', 'Dr. Ali', 'Dr Ali');
check('order ref, shop, own link', '{order_ref} {shop_name} https://a.b/pay', array('{order_ref}' => 'AB.12'), 'AB.12 My.Shop https://a.b/pay');
check('product', '{product_name}', array('{product_name}' => 'Water 1.5 L evil.com'), 'Water 1.5 L evil com');

echo ($total - $fail) . "/$total passed\n";
exit($fail ? 1 : 0);

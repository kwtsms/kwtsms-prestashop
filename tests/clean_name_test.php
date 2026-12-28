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

define('KWTSMS_VENDOR', getenv('KWTSMS_VENDOR') ?: dirname(__DIR__) . '/kwtsms/vendor');
require KWTSMS_VENDOR . '/autoload.php';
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
foreach (array('evil&#46;com', 'evil&amp;#46;com', 'evil&amp;amp;amp;amp;amp;amp;#8203;.com', 'evil&period;com', "evil\xE2\x80\x8B.com", "evil\xE3\x80\x82com") as $n) {
    name('hidden link', $n, 'evil com');
    check('hidden link in product', '{product_name}', array('{product_name}' => $n), 'evil com');
}
check('placeholder in product', '{product_name}', array('{product_name}' => 'evil.{x}com', '{x}' => ''), 'evil. x com');
name('placeholder in name', 'evil.{x}com', 'evil x com');
foreach (array('Water 1.5 L', 'H&M', 'Item #5') as $n) {
    check('product as typed', '{product_name}', array('{product_name}' => $n), $n);
}
check('order ref, shop, own link', '{order_ref} {shop_name} https://a.b/pay', array('{order_ref}' => 'AB.12'), 'AB.12 My.Shop https://a.b/pay');
check('product', '{product_name}', array('{product_name}' => 'Water 1.5 L evil.com'), 'Water 1.5 L evil com');

echo ($total - $fail) . "/$total passed\n";
exit($fail ? 1 : 0);

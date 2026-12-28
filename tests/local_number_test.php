<?php
/*
 * Local phone numbers get the default country code, run through KwtsmsSender::send() with stubs.
 * Usage: php tests/local_number_test.php [repo root]   (sends nothing, no network, no DB)
 */

define('_PS_VERSION_', '8.0.0');

class Configuration
{
    public static $values = array();

    public static function get($key)
    {
        return isset(self::$values[$key]) ? self::$values[$key] : '';
    }
}

class KwtsmsLogger
{
    public static function logSms($row)
    {
    }

    public static function debug($a, $b)
    {
    }
}

class KwtsmsGateway
{
    public static $coverage = array();
    public static $sent = '';

    public function getCachedCoverage()
    {
        return self::$coverage;
    }

    public function getCachedBalance()
    {
        return array('available' => 100);
    }

    public static function getCache($key)
    {
        return json_encode(array('available' => 100));
    }

    public static function setCache($key, $value)
    {
    }

    public function send($phones, $message)
    {
        self::$sent = $phones;
        return array('result' => 'OK');
    }
}

define('KWTSMS_VENDOR', getenv('KWTSMS_VENDOR') ?: dirname(__DIR__) . '/kwtsms/vendor');
require KWTSMS_VENDOR . '/autoload.php';
$root = isset($argv[1]) ? $argv[1] : dirname(__DIR__);
// The sender loads vendor/ relative to itself, so evaluate it without that line.
$source = file_get_contents($root . '/kwtsms/classes/KwtsmsSender.php');
$source = str_replace("require_once dirname(__FILE__) . '/../vendor/autoload.php';", '', $source);
eval(substr($source, 5));

$fail = 0;
$total = 0;
function check($in, $want, $country = '965', $coverage = array('965', '966', '98', '971', '44'))
{
    global $fail, $total;
    ++$total;
    Configuration::$values = array(
        'KWTSMS_ENABLED' => '1',
        'KWTSMS_GATEWAY_ENABLED' => '1',
        'KWTSMS_GATEWAY_CONNECTED' => '1',
        'KWTSMS_USERNAME' => 'u',
        'KWTSMS_PASSWORD' => 'p',
        'KWTSMS_SENDER_ID' => 'KWT-SMS',
        'KWTSMS_TEST_MODE' => '1',
        'KWTSMS_DEFAULT_COUNTRY_CODE' => $country,
    );
    KwtsmsGateway::$coverage = $coverage;
    KwtsmsGateway::$sent = '';
    $result = KwtsmsSender::send($in, 'Hi', 'test');
    if (KwtsmsGateway::$sent !== $want) {
        ++$fail;
        echo "FAIL $in: sent " . var_export(KwtsmsGateway::$sent, true) . ' ' . $result['error'] . "\n";
    }
}

foreach (array(array('965', '966', '98', '971', '44'), array()) as $cov) {
    foreach (array('96512345', '96501234', '50001234', '98000000', '90012345', '66000000') as $n) {
        check($n, '965' . $n, '965', $cov);
        check(strtr($n, array('0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '8' => '٨', '9' => '٩')), '965' . $n, '965', $cov);
    }
    check('+965 50000000', '96550000000', '965', $cov);
    check('0096550000000', '96550000000', '965', $cov);
    check('96550000000', '96550000000', '965', $cov);
    check('', '', '965', $cov);
    check('50001234', '96550001234', '', $cov);
    check('0551234567', '966551234567', '966', $cov);
}
check('+44 7700900123', '447700900123');
// Empty coverage: + or 00 keeps its own country code.
check('+44 7700900123', '447700900123', '965', array());
foreach (array('+4522000000', '004522000000', ' (+45) 22000000') as $n) {
    check($n, '4522000000', '965', array('965', '45'));
}
check('+22000000', '22000000', '965', array('965', '20'));
check('96550000000', '96550000000', '965', array());
check('1000000000', '201000000000', '20', array('965', '20'));
check('1000000000', '201000000000', '20', array());
check('201000000000', '201000000000', '20', array());

echo ($total - $fail) . "/$total passed\n";
exit($fail ? 1 : 0);

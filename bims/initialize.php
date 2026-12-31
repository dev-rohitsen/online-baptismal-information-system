<?php
// Load .env file if present (for local development)
foreach ([__DIR__ . '/../.env', __DIR__ . '/.env'] as $envFile) {
    if (is_file($envFile) && is_readable($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) continue;
            if (strpos($line, '=') !== false) {
                list($k, $v) = explode('=', $line, 2);
                $k = trim($k);
                $v = trim($v, " \t\n\r\0\x0B\"'");
                if (getenv($k) === false) {
                    putenv("{$k}={$v}");
                    $_ENV[$k] = $v;
                }
            }
        }
        break;
    }
}

$dev_data = array('id'=>'-1','firstname'=>'Developer','lastname'=>'','username'=>'dev_oretnom','password'=>'5da283a2d990e8d8512cf967df5bc0d0','last_login'=>'','date_updated'=>'','date_added'=>'');

if (!defined('base_url')) {
    $envUrl = getenv('BASE_URL') ?: getenv('RENDER_EXTERNAL_URL');
    if (!empty($envUrl)) {
        $resolvedBaseUrl = rtrim($envUrl, '/') . '/';
    } elseif (!empty($_SERVER['HTTP_HOST'])) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
        $scheme = $isHttps ? 'https' : 'http';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $subPath = (strpos($scriptName, '/bims/') === 0) ? '/bims/' : '/';
        $resolvedBaseUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $subPath;
    } else {
        $resolvedBaseUrl = 'http://localhost/';
    }
    define('base_url', $resolvedBaseUrl);
}

if(!defined('base_app')) define('base_app', str_replace('\\','/',__DIR__).'/' );
if(!defined('dev_data')) define('dev_data',$dev_data);

// Cloudflare D1 Configuration
if(!defined('CF_ACCOUNT_ID')) define('CF_ACCOUNT_ID', getenv('CF_ACCOUNT_ID') ?: '');
if(!defined('CF_D1_DATABASE_ID')) define('CF_D1_DATABASE_ID', getenv('CF_D1_DATABASE_ID') ?: '');
if(!defined('CF_API_TOKEN')) define('CF_API_TOKEN', getenv('CF_API_TOKEN') ?: '');
if(!defined('CF_D1_DATABASE_NAME')) define('CF_D1_DATABASE_NAME', getenv('CF_D1_DATABASE_NAME') ?: 'obis');
?>

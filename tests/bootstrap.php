<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}

if ('test' === ($_SERVER['APP_ENV'] ?? null)) {
    $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
    if (false === $key || !openssl_pkey_export($key, $privateKey)) {
        throw new RuntimeException('Unable to generate the test JWT private key.');
    }
    $details = openssl_pkey_get_details($key);
    if (false === $details) {
        throw new RuntimeException('Unable to generate the test JWT public key.');
    }
    foreach (['JWT_SECRET_KEY' => $privateKey, 'JWT_PUBLIC_KEY' => $details['key'], 'JWT_PASSPHRASE' => ''] as $name => $value) {
        $_ENV[$name] = $_SERVER[$name] = $value;
        putenv($name.'='.$value);
    }
    unset($key, $privateKey, $details, $name, $value);
}

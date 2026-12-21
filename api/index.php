<?php

// Vercel bersifat read-only kecuali folder /tmp
foreach (
    [
        '/tmp/storage/framework/views',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/logs',
        '/tmp/bootstrap/cache',
    ] as $dir
) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Tulis isi sertifikat CA Aiven dari env var ke /tmp agar tidak perlu commit file .pem
$caCert = getenv('AIVEN_CA_CERT');
if ($caCert !== false && $caCert !== '') {
    $caPath = '/tmp/aiven-ca.pem';
    if (! file_exists($caPath)) {
        $normalizedCert = str_replace(["\r\n", '\\n'], "\n", $caCert);
        file_put_contents($caPath, $normalizedCert);
    }
    putenv("MYSQL_ATTR_SSL_CA={$caPath}");
    $_ENV['MYSQL_ATTR_SSL_CA'] = $caPath;
    $_SERVER['MYSQL_ATTR_SSL_CA'] = $caPath;
}

require __DIR__ . '/../public/index.php';

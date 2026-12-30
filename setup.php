<?php

chdir(__DIR__);

function jalankan(string $perintah): void
{
    passthru($perintah, $kode);
    if ($kode !== 0) {
        exit("\nGagal di: $perintah\n");
    }
}

jalankan('composer install');

if (! file_exists('.env')) {
    copy('.env.example', '.env');
}

$isi = file_get_contents('.env');
$setting = [
    'DB_CONNECTION' => 'mysql',
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => '3306',
    'DB_DATABASE' => 'petrescue',
    'DB_USERNAME' => 'root',
    'DB_PASSWORD' => '',
];

foreach ($setting as $kunci => $nilai) {
    $pola = "/^#?[ \t]*$kunci=[^\r\n]*/m";
    $baris = "$kunci=$nilai";
    $isi = preg_match($pola, $isi) ? preg_replace($pola, $baris, $isi, 1) : $isi . "\n" . $baris;
}

file_put_contents('.env', $isi);

try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS petrescue');
} catch (PDOException $e) {
    exit("\nMySQL belum bisa diakses. Nyalakan MySQL di XAMPP.\n{$e->getMessage()}\n");
}

if (! preg_match('/^APP_KEY=base64:/m', $isi)) {
    jalankan('php artisan key:generate');
}

jalankan('php artisan config:clear');
jalankan('php artisan migrate --force');

echo "\nSelesai. Jalankan: php artisan serve\n";

<?php
declare(strict_types=1);

function connect_database(array $settings): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $connection = new mysqli(
            $settings['host'],
            $settings['user'],
            $settings['password'],
            $settings['name']
        );
        $connection->set_charset('utf8mb4');
        return $connection;
    } catch (mysqli_sql_exception $exception) {
        error_log('Database connection error: ' . $exception->getMessage());
        http_response_code(500);
        exit('Koneksi database gagal. Pastikan MySQL aktif dan database latihan1 sudah disiapkan.');
    }
}

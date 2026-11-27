<?php
/** Koneksi database (PDO). Default XAMPP: user "root", password kosong. */

const DB_HOST = 'localhost';
const DB_NAME = 'dreamlink_tix';
const DB_USER = 'root';
const DB_PASS = '';

/**
 * Mengembalikan satu koneksi PDO yang dipakai ulang di seluruh request.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Jangan tampilkan detail error ke pengunjung.
            http_response_code(500);
            exit('Koneksi database gagal. Pastikan MySQL di XAMPP sudah jalan dan database sudah diimport.');
        }
    }

    return $pdo;
}

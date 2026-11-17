<?php
require __DIR__ . '/vendor/autoload.php';

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Drive;

/**
 * Fungsi pusat untuk konfigurasi Google Client
 * Memudahkan penyelenggaraan skop dan auth
 */
function getGoogleClient() {
    $client = new Client();
    $client->setAuthConfig(__DIR__ . '/credentials.json'); // Pastikan fail ini wujud
    
    // Skop untuk akses Spreadsheet dan pengurusan fail Drive
    $client->addScope(Sheets::SPREADSHEETS);
    $client->addScope(Drive::DRIVE); 
    
    $client->setAccessType('offline');
    $client->setPrompt('select_account none');
    
    return $client;
}

/**
 * Fungsi untuk mendapatkan servis Google Sheets
 */
function getSheetsService() {
    $client = getGoogleClient();
    return new Sheets($client);
}

/**
 * Fungsi tambahan jika anda perlu uruskan fail Drive (Create/Share)
 */
function getDriveService() {
    $client = getGoogleClient();
    return new Drive($client);
}

// Konfigurasi ID Spreadsheet
$spreadsheetIds = [
    'booking_system' => '1dGCQVcD1Oh92APX3SG2ffDJk7lYmIBefYRHETrkkhLw' // Nama kunci 'booking_system' selaras dengan fail lain
];

// Tetapan zon masa Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur');
?>
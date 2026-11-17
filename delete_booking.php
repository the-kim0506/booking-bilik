<?php
header('Content-Type: application/json');
include 'google_config.php';

// Terima data JSON dari fetch index.html
$input = json_decode(file_get_contents('php://input'), true);
$row_to_delete = isset($input['id']) ? (int)$input['id'] : null;
$spreadsheetId = $spreadsheetIds['booking_system']; // Guna kunci yang kita selaraskan tadi

if (!$row_to_delete || $row_to_delete <= 1) {
    echo json_encode(['status' => 'error', 'message' => 'ID baris tidak sah (Header tidak boleh dipadam)']);
    exit;
}

try {
    $service = getSheetsService(); // Fungsi dari google_config.php

    // PENTING: Dapatkan sheetId yang betul (biasanya 0 untuk tab pertama)
    // Anda boleh semak gid=XXXX di URL Google Sheets anda
    $sheetId = 1523205924; 

    $requests = [
        new Google_Service_Sheets_Request([
            'deleteDimension' => [
                'range' => [
                    'sheetId' => $sheetId,
                    'dimension' => 'ROWS',
                    'startIndex' => $row_to_delete - 1, // API guna 0-based index
                    'endIndex' => $row_to_delete
                ]
            ]
        ])
    ];

    $batchUpdateRequest = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
        'requests' => $requests
    ]);

    $service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);

    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
<?php
header('Content-Type: application/json');
require_once __DIR__ . '/vendor/autoload.php';

include 'google_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $spreadsheetId = $spreadsheetIds['booking_system'];
    $row_index = $_POST['edit_id'] ?? null;

    if (!$row_index || $row_index <= 1) {
        echo json_encode(['status' => 'error', 'message' => 'ID Baris tidak sah']);
        exit;
    }

    $values = [
        [
            $_POST['booking_date'], // A
            $_POST['name'],         // B
            $_POST['Program'],      // C
            $_POST['room'],         // D
            $_POST['start_time'],   // E
            $_POST['end_time'],     // F
            $_POST['notes'] ?? '-', // G
            $_POST['phone'] ?? '-'  // H
        ]
    ];

    try {
        $service = getSheetsService();
        $range = "Worksheet!A$row_index:H$row_index";
        $body = new Google_Service_Sheets_ValueRange(['values' => $values]);
        $params = ['valueInputOption' => 'USER_ENTERED'];

        $service->spreadsheets_values->update($spreadsheetId, $range, $body, $params);

        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
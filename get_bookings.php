<?php
header('Content-Type: application/json');
require_once __DIR__ . '/vendor/autoload.php';

include 'google_config.php';

$spreadsheetId = $spreadsheetIds['booking_system'];
$range = 'Worksheet!A2:H'; // Langkau header

try {
    $service = getSheetsService();
    $response = $service->spreadsheets_values->get($spreadsheetId, $range);
    $values = $response->getValues();

    $bookings = [];
    if (!empty($values)) {
        foreach ($values as $index => $row) {
            if (!empty($row[0])) { // Pastikan tarikh tidak kosong
                $bookings[] = [
                    'id'      => $index + 2, // Baris sebenar di Sheets
                    'date'    => $row[0] ?? '-',
                    'name'    => $row[1] ?? '-',
                    'program' => $row[2] ?? '-',
                    'room'    => $row[3] ?? '-',
                    'start'   => $row[4] ?? '-',
                    'end'     => $row[5] ?? '-',
                    'notes'   => $row[6] ?? '-',
                    'phone'   => $row[7] ?? '-'
                ];
            }
        }
    }
    echo json_encode($bookings);
} catch (Exception $e) {
    echo json_encode([]);
}
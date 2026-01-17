<?php
// server.php
## Database configuration
include $_SERVER['DOCUMENT_ROOT'].'/admin/includes/db-config.php';
session_start();

## Fetch records from application_emails
$query = "SELECT ID, Email, Status, Attempts, Last_Error, Sent_At 
          FROM application_emails 
          ORDER BY ID DESC";

$result = mysqli_query($conn, $query);

$data = array();
$i = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $no = $i++;

    // Shorten Last_Error for display
    $lastError = $row['Last_Error'] ? substr($row['Last_Error'], 0, 50) . "..." : '';

    $data[] = array(
        "No"         => $no,
        "ID"         => $row['ID'],
        "Email"      => $row['Email'],
        "Status"     => $row['Status'],
        "Attempts"   => $row['Attempts'],
        "Last_Error" => $lastError,
        "Sent_At"    => $row['Sent_At']
    );
}

echo json_encode(['data' => $data]);

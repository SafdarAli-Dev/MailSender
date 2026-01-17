<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require '../../includes/db-config.php';
    require '../../includes/helper.php';

    // 🔹 Mailer function file
    require $_SERVER['DOCUMENT_ROOT'] . '../admin/app/enquiries/mail.php';


    session_start();
    header('Content-Type: application/json');

    $name   = isset($_POST['name'])   ? mysqli_real_escape_string($conn, $_POST['name'])   : null;
    $email  = isset($_POST['email'])  ? mysqli_real_escape_string($conn, $_POST['email'])  : null;
    $phone  = isset($_POST['mobile']) ? mysqli_real_escape_string($conn, $_POST['mobile']) : null;
    $course = isset($_POST['course']) ? mysqli_real_escape_string($conn, $_POST['course']) : null;
    $ip     = $_SERVER['REMOTE_ADDR'];

    // 🔐 Validation
    if (empty($name) || empty($email) || empty($phone) || empty($course)) {
        echo json_encode([
            'status'  => 403,
            'message' => 'All fields marked with * are mandatory!'
        ]);
        exit();
    }

    // 💾 Store Enquiry
    $insert = $conn->query("
        INSERT INTO enquiries (name, email, Mobile, course)
        VALUES ('$name', '$email', '$phone', '$course')
    ");

    if ($insert) {

        // 📩 Send mail (NON-BLOCKING)
        sendEnquiryMail($name, $email, $phone, $course);

        echo json_encode([
            'status'  => 200,
            'message' => 'Enquiry submitted successfully!'
        ]);
    } else {

        echo json_encode([
            'status'  => 400,
            'message' => 'Something went wrong while saving enquiry!'
        ]);
    }
} else {

    echo json_encode([
        'status'  => 405,
        'message' => 'Method Not Allowed'
    ]);
}

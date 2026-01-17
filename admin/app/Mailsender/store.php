<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../../includes/db-config.php';
require '../../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPMailer\PHPMailer\PHPMailer;

/* =======================
   DEBUG LOGGER
======================= */

function debugLog($message)
{
    $logDir  = $_SERVER['DOCUMENT_ROOT'] . '/MailSender/logs';
    $logFile = $logDir . '/mail_sender.log';

    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $time = date('Y-m-d H:i:s');
    file_put_contents(
        $logFile,
        "[$time] $message" . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}

debugLog('Mail sender script started');

/* =======================
   RESPONSE DEFAULT
======================= */
$response = ['status' => 400, 'message' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    debugLog('Invalid request method');
    echo json_encode($response);
    exit;
}

if (empty($_FILES['excel']['tmp_name'])) {
    debugLog('Excel file missing');
    echo json_encode(['status' => 422, 'message' => 'Excel file required']);
    exit;
}

/* =======================
   READ EXCEL
======================= */
try {
    $sheet = IOFactory::load($_FILES['excel']['tmp_name'])->getActiveSheet();
    $rows  = $sheet->toArray();
    debugLog('Excel loaded successfully');
} catch (Exception $e) {
    debugLog('Excel load failed: ' . $e->getMessage());
    echo json_encode(['status' => 500, 'message' => 'Excel read failed']);
    exit;
}

unset($rows[0]); // remove header row

/* =======================
   PROCESS EACH EMAIL
======================= */
foreach ($rows as $index => $row) {

    $email = trim($row[0] ?? '');
    debugLog("Row {$index} => {$email}");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        debugLog("Invalid email skipped: {$email}");
        continue;
    }

    // Check existing status
    $check = $conn->prepare("SELECT status FROM application_emails WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    if ($existing && $existing['status'] === 'DONE') {
        debugLog("Already DONE, skipped: {$email}");
        continue;
    }

    $mail = new PHPMailer(true);

    try {
        debugLog("SMTP init for {$email}");

        /* SMTP CONFIG */
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'safdarali.cse@gmail.com';
        $mail->Password   = 'ysgz keis ebza cgda'; // App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('safdarali.cse@gmail.com', 'Safdar Ali');
        $mail->addAddress($email);

        $mail->Subject = 'Application for PHP/Laravel Developer Role';
        $mail->Body = "Dear Hiring Manager,

I hope this email finds you well.

I am writing to apply for the PHP Laravel Developer position at your organization. I have 2 years of hands-on experience in backend development using PHP, Laravel, and MySQL, with strong exposure to building ERP, CMS, LMS, and API-driven systems.

Currently, I am working as a Backend Developer at Edtech Innovate Pvt. Ltd., Noida, where I have been involved in developing and maintaining large-scale multi-tenant ERP systems, integrating payment gateways, building RESTful APIs, and creating secure, scalable backend solutions. I also have experience working closely with clients, coordinating with teams, and mentoring interns.

I am passionate about writing clean, efficient code and building systems that solve real-world business problems. I believe my technical skills and practical experience would allow me to contribute effectively to your team.

Please find my resume attached for your review.
I would welcome the opportunity to discuss how my skills and experience align with your requirements.

Thank you for your time and consideration.

Kind regards,
Safdar Ali
PHP Laravel Developer
📧 safdarali.cse@gmail.com
📞 +91-9568890557
📍 Noida, Uttar Pradesh
🔗 https://www.linkedin.com/in/safdar-ali-4458a71a3
";

        /* ATTACH RESUME */
        // $resumePath = $_SERVER['DOCUMENT_ROOT']
        //             . '../../admin-assets/uploads/Safdar_Resume.pdf';

        // if (!file_exists($resumePath)) {
        //     throw new Exception('Resume file not found');
        // }

        // $resumePath = realpath(__DIR__ . 'admin-assets/uploads/Safdar_Resume.pdf');
        $resumePath = realpath(__DIR__ . '/../../admin-assets/uploads/Safdar_Resume.pdf');



        //        echo '<pre>';
        // print_r($resumePath);
        // echo '</pre>';
        // die;

        debugLog('Resolved resume path: ' . $resumePath);

        if (!$resumePath || !file_exists($resumePath)) {
            throw new Exception('Resume file not found at: ' . $resumePath);
        }


        $mail->addAttachment($resumePath);
        debugLog("Attachment added for {$email}");

        /* SEND MAIL */
        $mail->send();
        debugLog("Mail sent successfully to {$email}");

        /* =======================
           STORE SUCCESS (BOTH TABLES)
        ======================= */
        $conn->query("
            INSERT INTO application_emails (email,status,attempts,sent_at,last_error)
            VALUES ('$email','DONE',1,NOW(),NULL)
            ON DUPLICATE KEY UPDATE
                status='DONE',
                attempts=attempts+1,
                sent_at=NOW(),
                last_error=NULL
        ");

        $conn->query("
            INSERT INTO mail_logs (email,status,message)
            VALUES ('$email','SUCCESS','Mail sent successfully')
        ");
    } catch (Exception $e) {

        $error = $conn->real_escape_string($e->getMessage());
        debugLog("ERROR for {$email}: {$error}");

        /* =======================
           STORE FAILURE (BOTH TABLES)
        ======================= */
        $conn->query("
            INSERT INTO application_emails (email,status,attempts,last_error)
            VALUES ('$email','FAILED',1,'$error')
            ON DUPLICATE KEY UPDATE
                status='FAILED',
                attempts=attempts+1,
                last_error='$error'
        ");

        $conn->query("
            INSERT INTO mail_logs (email,status,message)
            VALUES ('$email','ERROR','$error')
        ");
    }

    sleep(2); // rate limit
}

debugLog('Mail sender script finished');

echo json_encode([
    'status'  => 200,
    'message' => 'Emails processed successfully'
]);

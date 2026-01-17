<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../../vendor/autoload.php';

function sendEnquiryMail($name, $email, $phone, $course)
{
    $logFile = __DIR__ . '/enquiry_mail.log';

    function mailLog($msg, $logFile) {
        error_log("[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL, 3, $logFile);
    }

    try {
        $mail = new PHPMailer(true);

        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'no-reply@edtechinnovate.com';
        $mail->Password   = 'qftsisgdjjafqsvi'; // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->SMTPDebug = 0;

        /* =======================
           ADMIN MAIL
        ======================= */
        $mail->setFrom('no-reply@edtechinnovate.com', 'Primus Vidya');
        $mail->addAddress('safdarali.cse@gmail.com', 'Admin');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'New Enquiry Received';

        $mail->Body = "
        <div style='font-family: Arial, sans-serif; color:#333; max-width:600px; margin:auto; padding:20px; border:1px solid #ddd; border-radius:8px;'>
            <h2 style='color:#0d6efd;'>New Enquiry Received</h2>
            <p><b>Name:</b> {$name}</p>
            <p><b>Email:</b> {$email}</p>
            <p><b>Phone:</b> {$phone}</p>
            <p><b>Course:</b> {$course}</p>
            <hr style='border-top:1px solid #eee;'>
            <p style='text-align:center;color:#555;'>Primus Vidya Admin Panel</p>
        </div>
        ";

        $mail->send();
        mailLog("ADMIN MAIL SENT", $logFile);

        /* =======================
           USER CONFIRMATION MAIL
        ======================= */
        // $mail->clearAddresses();
        // $mail->clearReplyTos();

        // $mail->addAddress($email, $name);
        // $mail->Subject = 'We received your enquiry';

        // $mail->Body = "
        // <div style='font-family: Arial, sans-serif; color:#333; max-width:600px; margin:auto; padding:20px; border:1px solid #ddd; border-radius:8px;'>
        //     <h2 style='color:#0d6efd;'>Hello {$name},</h2>
        //     <p>Thank you for contacting <strong>Primus Vidya</strong>.</p>
        //     <p>We have received your enquiry for the <b>{$course}</b> course.</p>
        //     <p>Our team will contact you shortly.</p>
        //     <hr style='border-top:1px solid #eee; margin:20px 0;'>
        //     <p style='text-align:center;color:#555;'>
        //         Thank you,<br>
        //         <strong>Primus Vidya Team</strong>
        //     </p>
        // </div>
        // ";

        // $mail->send();
        // mailLog("USER CONFIRMATION SENT", $logFile);

        return true;

    } catch (Exception $e) {
        mailLog("MAIL ERROR: " . $mail->ErrorInfo, $logFile);
        return false;
    }
}

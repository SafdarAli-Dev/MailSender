<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// require '../../vendor/autoload.php';
// require '../vendor/autoload.php';
require __DIR__ . '/../../../vendor/autoload.php';



/**
 * Send Enquiry Notification Mail
 */
function sendEnquiryMail($name, $email, $phone, $course)
{
    // ✅ Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        error_log("ENQUIRY MAIL ERROR: Invalid email - $email");
        return false;
    }

    // 🔁 Retry logic (2 attempts)
    for ($attempt = 1; $attempt <= 2; $attempt++) {

        try {
            $mail = new PHPMailer(true);

            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'no-reply@edtechinnovate.com';
            $mail->Password   = 'qftsisgdjjafqsvi'; // App password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // ✅ Stability & Performance Settings
            $mail->Timeout       = 30;
            $mail->SMTPKeepAlive = true;
            $mail->CharSet       = 'UTF-8';
            $mail->Encoding      = 'base64';
            $mail->SMTPDebug     = 0;

            // Email Headers
            $mail->setFrom('no-reply@edtechinnovate.com', 'Primus Vidya');
            $mail->addAddress('admin@primusvidya.com', 'Admin');
            $mail->addReplyTo($email, $name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'New Enquiry Received';

            $mail->Body = '
            <div style="font-family:Arial,sans-serif;padding:20px;background:#f9f9f9;">
                <div style="max-width:600px;margin:auto;background:#ffffff;padding:25px;border-radius:8px;">
                    <h2>New Enquiry 📩</h2>
                    <table cellpadding="6" cellspacing="0" style="width:100%;font-size:14px;">
                        <tr>
                            <td><strong>Name</strong></td>
                            <td>' . ($name) . '</td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td>' . ($email) . '</td>
                        </tr>
                        <tr>
                            <td><strong>Phone</strong></td>
                            <td>' . ($phone) . '</td>
                        </tr>
                        <tr>
                            <td><strong>Course</strong></td>
                            <td>' . ($course) . '</td>
                        </tr>
                    </table>
                    <p style="margin-top:20px;">Regards,<br><strong>Primus Vidya Website</strong></p>
                </div>
            </div>';

            $mail->AltBody = "New Enquiry\nName: $name\nEmail: $email\nPhone: $phone\nCourse: $course";

            $mail->send();
            $mail->smtpClose();

            return true; // ✅ Success

        } catch (Exception $e) {
            error_log("ENQUIRY MAIL ATTEMPT $attempt FAILED: " . $mail->ErrorInfo);
            sleep(1);
        }
    }

    return false; // ❌ Failed after retries
}

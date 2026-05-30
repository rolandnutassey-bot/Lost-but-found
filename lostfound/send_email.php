<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if (!isset($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    error_log("send_email.php: Invalid or missing recipient email address");
    return;
}

try {
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'your_email@gmail.com';
    $mail->Password = 'your_app_password';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your_email@gmail.com', 'Lost & Found');
    $mail->addAddress($email);

    $mail->Subject = "Matching Item Found";
    $mail->Body = "A matching item was reported.";

    $mail->send();
    error_log("send_email.php: Email sent successfully to $email");
} catch (Exception $e) {
    error_log("send_email.php: Failed to send email to $email: " . $mail->ErrorInfo);
}

?>

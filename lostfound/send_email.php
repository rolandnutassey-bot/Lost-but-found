<?php

use PHPMailer\PHPMailer\PHPMailer;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer();

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = 'your_email@gmail.com';
$mail->Password = 'your_app_password';

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('your_email@gmail.com','Lost & Found');
$mail->addAddress($email);

$mail->Subject = "Matching Item Found";
$mail->Body = "A matching item was reported.";

$mail->send();

?>
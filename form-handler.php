<?php
header("Content-Type: text/plain");

require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$name    = trim($_POST['name'] ?? '');
$mobile  = trim($_POST['mobile'] ?? '');
$email   = trim($_POST['email'] ?? '');
$course  = trim($_POST['course'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $mobile === '' || $email === '' || $course === '') {
    echo "error";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "error";
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'optinextglobalsolutions@gmail.com';
    $mail->Password = 'nuih cnkg vave oopz';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('optinextglobalsolutions@gmail.com', 'Gnyanodaya Admission');
    $mail->addAddress('gnyanodayadegreecollege5879@gmail.com');

    // user gets a copy
    $mail->addCC($email);

    // reply goes to student
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'New Admission Enquiry - 2026';

    $mail->Body = "
        <h3>New Admission Enquiry</h3>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Mobile:</strong> {$mobile}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Course:</strong> {$course}</p>
        <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
    ";

    $mail->send();

    echo "success";
} catch (Exception $e) {
    echo "error";
}
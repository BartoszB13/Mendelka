<?php
use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/../vendor/autoload.php';

// Wspólna konfiguracja serwera
function create_mailer(): PHPMailer {
    $env = parse_ini_file(__DIR__ . '/../.env');

    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'szkolabartosz6@gmail.com';
    $mail->Password   = $env['PHP_MAILER_PASSWORD'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom('szkolabartosz6@gmail.com', 'Mailer');
    $mail->isHTML(true);

    return $mail;
}

function send_mail(string $email, string $unhashedToken): bool {
    $mail = create_mailer();
    $mail->addAddress($email);

    $url = "http://localhost/01%20-%20PHP/01%20-%20Projekt%20Planer/verify.php?token=$unhashedToken";
    $mail->Subject = 'Verification email from PHPMailer made by Bartosz Bryndal';
    $mail->Body    = "Link do weryfikacji: <a href='$url'>$url</a>";
    $mail->AltBody = "Link do weryfikacji: $url";

    return $mail->send();
}

function send_reset_mail(string $email, string $unhashedToken): bool {
    $mail = create_mailer();
    $mail->addAddress($email);
    $url = "http://localhost/01%20-%20PHP/01%20-%20Projekt%20Planer/login.php?reset=2&token=$unhashedToken";
    $mail->Subject = 'Reset hasła';
    $mail->Body    = "Link do zmiany hasła: <a href='$url'>$url</a>";
    $mail->AltBody = "Link do zmiany hasła: $url";

    return $mail->send();
}

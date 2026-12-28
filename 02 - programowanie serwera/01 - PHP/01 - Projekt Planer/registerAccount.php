<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailConfig.php';
require_once __DIR__ . '/includes/password.php';

$message = "Konto juz istnieje";

$userEmail = $_POST['email'] ?? '';
$userPassword = $_POST['password'] ?? '';


$passwordError = Password_Complexity((string) $userPassword);
if ($passwordError !== '') {
    header('Location: register.php?' . http_build_query(['message' => $passwordError]), true, 303);
    exit;
}


$userEmail = strtolower(trim($userEmail));
$passwordHash = password_hash($userPassword,PASSWORD_DEFAULT    );

$stmt = $db->prepare('SELECT id FROM users WHERE email=?');
$stmt->bind_param('s',$userEmail);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

$stmt->close();

if(!$row){

    $token = bin2hex(random_bytes(32));
    $hashToken = hash('sha256', $token);

    $stmt = $db->prepare('INSERT INTO users(email, password, verify_token) VALUES (? ,?, ?)');
    $stmt->bind_param('sss',$userEmail, $passwordHash, $hashToken);   
    $stmt->execute();
    $stmt->close();

    $message = send_mail($userEmail,  $token) ? "Wyslalisy maila z linkiem do weryfikacji" : "Cos sie zjebalo xd";
    
    
    $parametry = http_build_query([
        'message' => $message
    ]);


    header('Location: register.php?' . $parametry, true, 302);
    exit;

    return;
}

$parametry = http_build_query([
    'message' => $message
]);

header('Location: register.php?' . $parametry, true, 303);
exit;



?>

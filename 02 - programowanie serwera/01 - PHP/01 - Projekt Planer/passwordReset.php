<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/password.php';


$password        = $_POST['newPassword'] ?? "";
$passwordConfirm = $_POST['newPasswordConfirm'] ?? "";
$token           = $_POST['token'] ?? "";

if($token === ''){
     header('Location: login.php?reset=1', true, 303);
     exit;
}

if ($password !== $passwordConfirm) {
    $parametry = http_build_query(['passwordMessage' => "Hasla sie roznia", 'token' => $token]);
    header('Location: login.php?reset=2&' . $parametry, true, 303);
    exit;
}

$message = Password_Complexity($password);

if ($message !== "") {
    $parametry = http_build_query(['passwordMessage' => $message, 'token' => $token]);
    header('Location: login.php?reset=2&' . $parametry, true, 303);
    exit;
}

$hashToken = hash('sha256', $token);
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare(
    'UPDATE users SET password = ?, verified_at = COALESCE(verified_at, NOW()), reset_token = NULL, reset_expires = NULL
     WHERE reset_token = ? AND reset_expires > NOW()'
);
$stmt->bind_param('ss', $passwordHash, $hashToken);
$stmt->execute();
$changed = $stmt->affected_rows === 1;
$stmt->close();

$parametry = http_build_query([
    'message' => $changed ? 'Haslo zmienione, mozesz sie zalogowac' : 'Link jest nieprawidlowy lub wygasl'
]);

header('Location: login.php?' . $parametry, true, 303);
exit;

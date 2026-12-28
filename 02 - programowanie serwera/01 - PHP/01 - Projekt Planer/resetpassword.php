<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailConfig.php';

$userEmail = strtolower(trim($_POST['email'] ?? ''));

if ($userEmail === '') {
    header('Location: login.php?reset=1', true, 303);
    exit;
}

//SELECT QUERY VIA EMAIL
$stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
$stmt->bind_param('s', $userEmail);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($user) {
    //GET TOKEN (w bazie trzymamy tylko hash)
    $token = bin2hex(random_bytes(32));
    $hashToken = hash('sha256', $token);

    $stmt = $db->prepare('UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?');
    $stmt->bind_param('si', $hashToken, $user['id']);
    $stmt->execute();
    $stmt->close();

    //MAIL Z LINKIEM
    send_reset_mail($userEmail, $token);
}

//REDIRECT DO LOGIN
//ten sam komunikat zawsze, zeby nie zdradzac czy konto istnieje
$parametry = http_build_query([
    'message' => 'Jesli konto istnieje, wyslalismy link do zmiany hasla'
]);

header('Location: login.php?' . $parametry, true, 303);
exit;

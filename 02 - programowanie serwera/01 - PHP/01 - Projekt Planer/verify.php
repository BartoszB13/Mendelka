<?php 

require_once __DIR__ . '/includes/db.php';

function redirectToLogin(string $message): void
{
    $parametry = http_build_query(['message' => $message]);
    header('Location: login.php?' . $parametry, true, 302);
    exit;
}

$unhashedTokenURL= $_GET['token'];

$hashedTokenURL = hash('sha256', $unhashedTokenURL);

$stmt = $db->prepare('SELECT id FROM users WHERE verify_token = ? AND verified_at IS NULL');
$stmt->bind_param('s' , $hashedTokenURL);
$stmt->execute();
$ifExsists = $stmt->affected_rows() === 1;
$stmt->close();

if(!$ifExsists){
    redirectToLogin('Brak hasha w bazie danych');
}

if (!is_string($token) || $token === '') {
    redirectToLogin('Cos poszlo nie tak z formatek tokenu');
}

$hashedToken = hash('sha256', $token);

$stmt = $db->prepare(
    'UPDATE users SET verified_at = NOW() WHERE verify_token = ? AND verified_at IS NULL'
);
$stmt->bind_param('s', $hashedToken);
$stmt->execute();
$verified = $stmt->affected_rows === 1;
$stmt->close();

redirectToLogin($verified ? 'zweryfikowano pomyslnie :)' : 'cos poszlo nie tak');

?>
<?php 
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/session.php';

$userEmail = strtolower(trim($_POST['email'] ?? ''));
$userPassword = $_POST['password'] ?? '';


$stmt = $db->prepare('SELECT id, password,verified_at FROM users WHERE email = ?');
$stmt->bind_param('s', $userEmail);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

$stmt->close();

if($user && password_verify($userPassword, $user['password']) && $user['verified_at']){
    session_regenerate_id(true);
    $userId = $user['id'];
    
    $_SESSION['user_id'] = $userId;

    $_SESSION['user_mail'] = $userEmail;


    header('Location: index.php', true, 303);
    exit;
}


$parametry = http_build_query([
    'message' => $user['password'] ?  'Bledne Credentiale!!!!' : "Konto nie zostalo zweryfikowane",
]);

header('Location: login.php?' . $parametry, true, 303);
exit;




?>

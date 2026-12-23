<?php 
require_once('db.php');
require_once('session.php');

$userEmail = strtolower(trim($_POST['email'] ?? ''));
$userPassword = $_POST['password'] ?? '';

$stmt = $db->prepare('SELECT id, password FROM users WHERE email = ?');
$stmt->bind_param('s', $userEmail);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

$stmt->close();



if($user && password_verify($userPassword, $user['password'])){
    session_regenerate_id(true);
    $userId = $user['id'];
    
    $_SESSION['user_id'] = $userId;

    $_SESSION['user_mail'] = $userEmail;


    header('Location: index.php', true, 303);
    exit;
}


$parametry = http_build_query([
    'message' => "Bledne Credentiale!"
]);

header('Location: login.php?' . $parametry, true, 303);
exit;




?>
<?php 
require_once __DIR__ . '/includes/session.php';

if (!$_SESSION['user_id']){
    header('Location: login.php',true,307);
}

?>
<?php 
require_once('session.php');

if (!$_SESSION['user_id']){
    header('Location: login.php',true,307);
}

?>
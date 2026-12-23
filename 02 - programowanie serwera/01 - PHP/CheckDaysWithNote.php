<?php
require_once('session.php');
require_once('db.php');

$userId = $_SESSION['user_id'];

$stmt = $db->prepare('SELECT Content, CalendarDay FROM Content WHERE user_id = ?');

$stmt->bind_param('i' , $userId);

$stmt->execute();

$daysWithNote = $stmt->get_result()->fetch_all();

$daysWithNote = array_flip(array_column($daysWithNote, '1'));

$stmt->close();
?>

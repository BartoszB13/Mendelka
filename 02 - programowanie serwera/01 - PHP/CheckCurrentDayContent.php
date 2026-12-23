<?php 
require_once('db.php');

date_default_timezone_set('Europe/Warsaw');

$currentDate = date('Y-m-d', time());
$userId = $_SESSION['user_id'];

$stmt = $db->prepare('SELECT Content FROM Content WHERE CalendarDay = ? AND user_id = ?');

$stmt->bind_param('si', $currentDate, $userId);   // s = string, i = int, d = double, b = blob
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

$stmt->close();


$TodaysContent = $row['Content'] ?? '';

if ($TodaysContent === ''){
    $message = "Brak notatki na dzisiaj";
}
else {
    $message = "Dzisiejsza notatka: " . $TodaysContent;
}

?>

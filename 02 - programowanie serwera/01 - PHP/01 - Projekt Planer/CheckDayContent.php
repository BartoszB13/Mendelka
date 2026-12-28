<?php 
require_once('requirelogin.php');
require_once __DIR__ . '/includes/db.php';

$date = isset($_GET['date']) ? (string) ($_GET["date"]) : null;

$userId = $_SESSION['user_id'];


$stmt = $db->prepare('SELECT Content FROM Content WHERE CalendarDay = ? AND user_id = ?');
$stmt->bind_param('si', $date, $userId);   // s = string, i = int, d = double, b = blob
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

$stmt->close();


$content = $row['Content'];

$parametry = http_build_query([
    'content' => $content,
    'date' => $date,
]);

header('Location: day.php?' . $parametry, true, 303);
exit;
?>

<?php 
require_once('requirelogin.php');
require_once __DIR__ . '/includes/db.php';

$userId = $_SESSION['user_id'];

$text = $_POST['dayContent'];
$month = $_POST['miesiac'];
$year = $_POST['rok'];
$day = $_POST['dzien'];
$date = "$year-$month-$day";

if ($text === ''){
    $stmt = $db->prepare('DELETE FROM content WHERE CalendarDay = ? AND user_id = ?');
    $stmt->bind_param('si', $date, $userId);
}
else {
    $stmt = $db->prepare('INSERT INTO content(user_id,CalendarDay, Content) VALUES (? ,?, ?) ON DUPLICATE KEY UPDATE Content = ?');
    $stmt->bind_param('isss',$userId, $date, $text, $text);   // s = string, i = int, d = double, b = blob
    }
    
$stmt->execute();
$stmt->close();

$parametry = http_build_query([
    'miesiac' => $month,
    'rok' => $year,
]);

header('Location: index.php', true, 307);
exit;

?>

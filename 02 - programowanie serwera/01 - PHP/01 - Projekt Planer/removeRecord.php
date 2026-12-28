<?php 
require_once('requirelogin.php');
require_once __DIR__ . '/includes/db.php';
$month = $_POST['miesiac'];
$year = $_POST['rok'];
$day = $_POST['dzien'];

$userId = $_SESSION['user_id'];


$date = "$year-$month-$day";
$stmt = $db->prepare('DELETE FROM Content WHERE CalendarDay = ? AND user_id= ?');
$stmt->bind_param('si', $date, $userId);
$stmt->execute();
$stmt->close();


$parametry = http_build_query([
    'miesiac' => $month,
    'rok' => $year,
]);

header('Location: index.php', true, 307);
exit;

?>

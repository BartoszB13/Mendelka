<?php 
require_once('requirelogin.php');
$date = isset($_GET['date']) ? (string) ($_GET["date"]) : null;
$content = isset($_GET['content']) ? (string) ($_GET["content"]) : null;
$dateTimestamp = strtotime($date);
$month = date('m', $dateTimestamp);
$year = date('Y', $dateTimestamp);
$day = date('d',$dateTimestamp);


// RRRR-MM-DD
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <style>
      body {
        display: flex;
        flex-direction: column;
        align-items: center;
        background: url("assets/kanya west.jpeg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
      }

      textarea {
        width: 400px;
        aspect-ratio: 1;
       
      }
        body {
        }
    </style>
  </head>
  <body>
    Dzsiejsza data: 
    <?php 
      echo(htmlspecialchars($date));
    ?>
    <form action="saveRecord.php" method="post">
      <textarea name="dayContent" maxlength="500"><?php echo(htmlspecialchars($content)); ?></textarea>
      <div>
        <button type="submit">Zapisz</button>
        <button formaction="removeRecord.php">Sakasuj</button>
        <input type="hidden" name="miesiac" value="<?= htmlspecialchars($month) ?>">
        <input type="hidden" name="rok" value="<?= htmlspecialchars($year) ?>">  
        <input type="hidden" name="dzien" value="<?= htmlspecialchars($day) ?>">  
        <button formaction="index.php" type="submit" name="">Anuluj</button>
      </div>
    </form>
  </body>
</html>

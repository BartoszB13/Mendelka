<?php 
$messagee= isset($_GET['message']) ? $_GET['message'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
        form {
            display: flex;
            flex-direction: column;
            width: 20%;
            border: 1px solid black;
            padding: 1em;
        }
        form>* {
            margin: 2px
        }


    </style>
</head>
<body>
     <form action="loginAccount.php" method="POST">
        <p>Logowanie</p>
        <label>Email: </label>
        <input type="email" name="email">
        <label>Password: </label>
        <input type="password" name="password">
        <button type="submit">Zaloguj</button>
    </form>
    <p>Nie masz konta? <a href="register.php">Zarejestruj sie</a></p>
    <?php 
    echo(htmlspecialchars($messagee))
    ?>
</body>
</html>


<?php 
$messagee= isset($_GET['message']) ? $_GET['message'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestrajcja</title>
    <style>
        #register {
            display: flex;
            flex-direction: column;
            width: 20%;
        }
         #register>* {
            margin: 2px
        }

        dialog[open]{
            position: fixed;
            box-shadow: 0 0 0 100vmax rgb(0 0 0 / 0.5)
        }
        body {
            background: url("assets/kanya west.jpeg")
        }
    </style>
</head>
<body>
    <?php if($messagee !== ''): ?>
            <dialog open>
            <?php echo(htmlspecialchars($messagee))?>
            <form method="dialog">
                <button type="submit">Ok</button>
    </form>
        </dialog>
    <?php endif; ?>
    
    <p>Rejestrajcja</p>
    <form action="registerAccount.php" method="POST" id="register">
        <label>Email: </label>
        <input type="email" name="email" required>
        <label>Password: </label>
        <input type="password" name="password">
        <button type="submit">Zarejestruj</button>
    </form>
    <p>Masz juz konto? <a href="login.php">Zaloguj sie</a></p>
        
</body>
</html>

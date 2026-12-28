<?php 
$messagee= isset($_GET['message']) ? $_GET['message'] : '';
$passwordMessage= isset($_GET['passwordMessage']) ? $_GET['passwordMessage'] : '';
$reset= $_GET['reset'] ?? '';
$token= $_GET['token'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
       dialog>form {
        display:flex;
        flex-direction:column;
       }
       dialog>form>* {
        margin: 2px;
       }
        


    </style>
</head>
<body>
    <?php $reset = $_GET['reset'] ?? ''; ?>
<?php if($reset === '1'): ?>
    <dialog open>
        <a href="login.php">Wroc</a>
        <form action="resetpassword.php" method="POST"
              onsubmit="const b = this.querySelector('button'); b.disabled = true; b.textContent = 'Wysylanie...';">
            <label>Email: </label>
            <input name="email" type="email" required>
            <button type="submit">Wyslij link</button>
        </form>
    </dialog>
<?php elseif($reset === '2'): ?>
    <dialog open>
        <a href="login.php">Wroc</a>
        <form action="passwordReset.php" method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">
            <label>Haslo: </label>
            <input name="newPassword" type="password" required>
            <label>Potwierdz haslo: </label>
            <input name="newPasswordConfirm" type="password" required>
            <?php echo htmlspecialchars($passwordMessage); ?>
            <button type="submit">Ok</button>
        </form>
    </dialog>
<?php endif; ?>
     <form action="loginAccount.php" method="POST" id="register">
        <p>Logowanie</p>
        <label>Email: </label>
        <input type="email" name="email">
        <label>Password: </label>
        <input type="password" name="password">
        <button type="submit">Zaloguj</button>
    </form>
    <p>Nie masz konta? <a href="register.php">Zarejestruj sie</a></p>
    <p>Zapomniales Hasla?!  <a href="?reset=1">Zresetuj Haslo</a></p>
    <?php 
    echo(htmlspecialchars($messagee))
    ?>
</body>
</html>


<?php 
require_once('db.php');

$message = "Konto juz istnieje";

$userEmail = $_POST['email'];
$userPassword = $_POST['password'];


function Check_For_Length($txt){
    $pattern = "/./";
    $senLength = preg_match_all($pattern,$txt);

    $charsLeft = 8 - $senLength;

    if ( $senLength < 8 ){
        $parametry = http_build_query([
            'message' => "Haslo min. 8 znakow Brakuje: $charsLeft "
        ]);

        header('Location: register.php?' . $parametry, true, 303);
        exit;

    }
}
function Check_For_Caps($txt){
    $pattern = "/[A-Z]/";
    $capsCount = preg_match_all($pattern,$txt);

    $charsLeft = 1 - $capsCount;

    if ( $capsCount < 1 ){
        $parametry = http_build_query([
            'message' => "Haslo min. 1 Duza litera . Brakuje: $charsLeft "
        ]);

        header('Location: register.php?' . $parametry, true, 303);
        exit;

    }
}
function Check_For_Small($txt){
    $pattern = "/[a-z]/";
    $smallCount = preg_match_all($pattern,$txt);
    $charsLeft = 1 - $smallCount;

    if ( $smallCount < 1 ){
        $parametry = http_build_query([
            'message' => "Haslo min. 1 mala litera . Brakuje: $charsLeft "
        ]);

        header('Location: register.php?' . $parametry, true, 303);
        exit;

    }
}
function Check_For_Digit($txt){
    $pattern = "/[0-9]/";
    $digitCount = preg_match_all($pattern,$txt);

    $charsLeft = 1 - $digitCount;

    if ( $digitCount < 1 ){
        $parametry = http_build_query([
            'message' => "Haslo min. 1 Cyfra . Brakuje: $charsLeft "
        ]);

        header('Location: register.php?' . $parametry, true, 303);
        exit;

    }
}

Check_For_Length($userPassword);
Check_For_Caps($userPassword);
Check_For_Small($userPassword);
Check_For_Digit($userPassword);


$userEmail = strtolower(trim($userEmail));
$passwordHash = password_hash($userPassword,PASSWORD_DEFAULT    );

$stmt = $db->prepare('SELECT id FROM users WHERE email=?');
$stmt->bind_param('s',$userEmail);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

$stmt->close();

if(!$row){
    $stmt = $db->prepare('INSERT INTO users(email, password) VALUES (? ,?)');
    $stmt->bind_param('ss',$userEmail, $passwordHash);   
    $stmt->execute();
    $stmt->close();
    $message = "Konto utworzone";

        
    $parametry = http_build_query([
        'message' => $message
    ]);


    header('Location: login.php?' . $parametry, true, 303);
    exit;

    return;
}

$parametry = http_build_query([
    'message' => $message
]);

header('Location: register.php?' . $parametry, true, 303);
exit;



?>

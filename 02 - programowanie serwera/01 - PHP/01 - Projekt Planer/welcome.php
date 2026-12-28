<html>
<body>

<?php 


    $bytes = random_bytes(64);
    $base64 = base64_encode($bytes);
    echo $base64;
    echo '<br>';
    $new = rtrim(strtr($base64, "+/", "_-"), '=');
    echo $new;



    $w = 0;
    function add(int $a = 10){
        $w += $a;
    }
    add();

    
    
?>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "hello" ."<br>";

    //bien $
    $hoten = "a" ;

    
    $diem = 5;
    if ($diem <4){
        echo "F";
    }
    elseif($diem>= 4 && $diem < 5){
        echo "D";
    }

    else{
        echo "A";
    }
    echo "<br>";

    //B. switch case

    $color = "red";
    switch($color){
        case "red":
            echo "<br>";
            echo "IS red";
            break;
        case "blue":
            echo "<br>";
            echo "IS blue";
            break;
        default:
            echo "<br>";
            echo "no color";
            break;    
        
    
     
    }
echo "<br>";
    //vong lap
    for ($i = 0;$i < 5 ;$i++){
        echo $i ."<br>";
    }


    
    
    
    
    
    ?>

</body>
</html>
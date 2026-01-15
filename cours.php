<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
      echo " <h1>hello wolrd!! </h1>";
    echo "<h1>hello wolrd!</h1>";
    $a= 10;
    $b= 20;
    if ($a > $b){
        echo 'a est plus grand que b';
    }
    elseif($b > $a) {
        echo "a est plus petit que b ";
    }
    else {
        echo'a est egale à b';
    }
      for($i=1 ;$i<=10; $i++){
        echo" $a * $i. = ".$a *$i."<br>";
      }
    ?>
</body>
</html>
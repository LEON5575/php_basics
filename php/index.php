<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print</title>
</head>
<body>
    <?php 
    $n= 1;
     for ($i = 1; $i <=3; $i++) {
       for ($j = 1; $j <= $i; $j++) {
       // if ($i == $j) {
           echo $n;
           $n++;
       // }
       }
     }
    ?>
</body>
</html>
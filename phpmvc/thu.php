<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $a=1;
        
        $c=3;
        echo $a+$b+$c;
    }
        
    ?>
    <form action="thu1.php" method="post">
    <input type="text" name="test">
    <input type="submit" value="ok">

    </form>
</body>
</html>
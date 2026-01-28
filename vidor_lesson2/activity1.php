<?php 
    $num1 = 0;
    $num2 = 0;
    $sum = 0;
?>

<!DOCTYPE html>
<html>
    <head>
        <title>PHP ACTIVITY 2</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="content-box"></div>
        <form method="POST" action="">
        <center><h2>PHP 2.3 EXAMPLE</h2></center>

    <?php 
    if(isset($_POST['sum'])){
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $sum = $num1 + $num2;
    }
    ?>

            <p> Num1: <input type="text" name="num1" value="<?=$num1;?>"/></p>
            <p> Num2: <input type="text" name="num2" value="<?=$num2;?>"/></p>
            <center><input type="submit" name="add" value="add"></center>
 </br>
            <p> Sum: <input type="text" name="sum" value="<?=$sum;?>"/></p>
        </form>
        </div>
    </body>
</html>
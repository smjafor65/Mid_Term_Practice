<?php
include_once"logic.class.php";


$number=null;
$result=null;

if (isset($_POST['submit'])) {
    $number=$_POST['number'];

    $result=Logic_of_PHP::facterial($number);
}




?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Factorial</h1>

    <?php 
    echo "<h1>The factor of {$number} is {$result}</h1>";
    
    ?>
    <form action="" method="post">
        <label for="n">Give a number:
            <input type="number" name=number>
        </label>
        <br><br>
        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>
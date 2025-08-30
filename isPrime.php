<?php 
include_once "logic.class.php";

$result=null;
 $number=null;
 if (isset($_POST['submit'])) {
    $number=$_POST['number'];

    $result=Logic_of_PHP::primeNumber($number);

    $result=$result?"Is a Prime Number": "Is not a Prime Number";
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
    <h1>Prime Number</h1>

    <?php 
    echo "<h1> {$number} {$result}</h1>";
    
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
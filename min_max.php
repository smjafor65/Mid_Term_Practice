<?php
include_once"logic.class.php";

$max=null;
$number_One=null;
$number_Two=null;
$number_Three=null;

if(isset($_GET['btn_submit'])){
    $number_One=$_GET['number1'];
    $number_Two=$_GET['number2'];
    $number_Three=$_GET['number3'];

$max=Logic_of_PHP::largeNumber($number_One,$number_Two,$number_Three);

}

$maxx="<h1>{$max} is the largest number among $number_One, $number_Two and  $number_Three</h1>";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php 
echo $maxx;

?>
     <form action="" method="GET">
        <label for="m">Give The 1st Number</label> <br>
        <input type="text" name="number1" ><br> <br>
        <label for="m">Give The 2nd Number</label> <br>
        <input type="text" name="number2" ><br> <br>
        <label for="m">Give The 3rd Number</label> <br>
        <input type="text" name="number3" ><br> <br>

        <button type="submit" name="btn_submit">Submit</button>
    </form>

</body>
</html>
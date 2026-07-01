<!DOCTYPE html>
<html>
<head>
    <title>Calculator using Functions</title>
</head>
<body>

<form method="post">
    Enter First Number:
    <input type="number" name="num1"><br><br>

    Enter Second Number:
    <input type="number" name="num2"><br><br>

    <input type="submit" value="Calculate">
</form>

<?php

function add($a, $b)
{
    return $a + $b;
}

function subtract($a, $b)
{
    return $a - $b;
}

function multiply($a, $b)
{
    return $a * $b;
}

function divide($a, $b)
{
    if($b == 0)
    {
        return "Division by zero is not possible.";
    }
    return $a / $b;
}

if(isset($_POST['num1']) && isset($_POST['num2']))
{
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];

    echo "Addition = " . add($num1,$num2)."<br>";
    echo "Subtraction = " . subtract($num1,$num2)."<br>";
    echo "Multiplication = " . multiply($num1,$num2)."<br>";
    echo "Division = " . divide($num1,$num2)."<br>";
}

?>

</body>
</html>
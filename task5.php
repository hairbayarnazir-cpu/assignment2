<!DOCTYPE html>
<html>
<head>
    <title>Temperature Converter</title>
</head>
<body>

<form method="post">

Temperature:
<input type="number" name="temp"><br><br>

<select name="choice">
    <option value="1">Celsius to Fahrenheit</option>
    <option value="2">Fahrenheit to Celsius</option>
</select>

<br><br>

<input type="submit" value="Convert">

</form>

<?php

function celsiusToFahrenheit($c)
{
    return ($c * 9/5) + 32;
}

function fahrenheitToCelsius($f)
{
    return ($f - 32) * 5/9;
}

if(isset($_POST['temp']))
{
    $temp = $_POST['temp'];
    $choice = $_POST['choice'];

    if($choice == 1)
    {
        echo "Temperature = ".celsiusToFahrenheit($temp)." °F";
    }
    else
    {
        echo "Temperature = ".fahrenheitToCelsius($temp)." °C";
    }
}

?>

</body>
</html>
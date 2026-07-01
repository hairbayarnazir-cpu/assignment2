<!DOCTYPE html>
<html>
<head>
    <title>Area Calculator</title>
</head>
<body>

<?php

function rectangle($length,$width)
{
    return $length * $width;
}

function triangle($base,$height)
{
    return 0.5 * $base * $height;
}

function circle($radius)
{
    return 3.1416 * $radius * $radius;
}

echo "Rectangle Area = ".rectangle(15,5)."<br>";
echo "Triangle Area = ".triangle(8,6)."<br>";
echo "Circle Area = ".circle(4)."<br>";

?>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Reverse String</title>
</head>
<body>

<form method="post">
    Enter String:
    <input type="text" name="text">
    <input type="submit" value="Reverse">
</form>

<?php

function reverseString($text)
{
    return strrev($text);
}

if(isset($_POST['text']))
{
    $text = $_POST['text'];

    echo "Original String = ".$text."<br>";
    echo "Reversed String = ".reverseString($text);
}

?>

</body>
</html>
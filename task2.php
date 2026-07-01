<!DOCTYPE html>
<html>
<head>
    <title>Prime Number</title>
</head>
<body>

<form method="post">
    Enter Number:
    <input type="number" name="number">
    <input type="submit" value="Check">
</form>

<?php

function checkPrime($number)
{
    if($number <= 1)
    {
        return "Not a Prime Number";
    }

    for($i=2; $i<$number; $i++)
    {
        if($number % $i == 0)
        {
            return "Not a Prime Number";
        }
    }

    return "Prime Number";
}

if(isset($_POST['number']))
{
    $number = $_POST['number'];
    echo checkPrime($number);
}

?>

</body>
</html>
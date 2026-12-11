<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">

        Enter a name : <input type="text" name="firstname" id="name"><br><br>
        Enter a phone : <input type="number" name="phone" id="phone"><br>
        <input type="submit" value="Insert" name="submit">

    </form>

</body>
</html>

<?php

if(isset($_POST['submit'])){
    $name = $_POST['firstname'];
    $phone = $_POST['phone'];
    echo "Hello! My Name Is ".$name." and my phone number is ".$phone;
}
?>
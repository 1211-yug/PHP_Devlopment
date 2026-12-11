<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <form method="GET">
        
            <label for="radius">Radius:</label>
            <input type="number" id="radius" name="radius" step="0.01" required>
            
            <button type="submit">Calculate Area</button>
        
        </form>
    </body>
</html>

<?php

if($_GET){

    $radius = $_GET['radius'];
    $area = 3.14 * $radius * $radius;
    echo "The area of the circle with radius $radius is $area.";

}

?>
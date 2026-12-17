
<div style="display: grid; justify-content: center; align-items: center; grid-template-columns: repeat(3, 1fr); gap: 20px; height: 100vh;">

    <form method="GET" style="width: 300px; margin: auto; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.6); padding: 20px; border-radius: 20px; ">
        <h2 style="text-align: center;">Calculate Sum</h2>
        <input type="text" name="a" placeholder="Enter first number" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="text" name="b" placeholder="Enter second number" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="submit" value="Calculate Sum" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;"> <br><br>
    
    <?php
    
    $a = isset($_GET['a']) ? (int)$_GET['a'] : 0;
    $b = isset($_GET['b']) ? (int)$_GET['b'] : 0;
    
    $ans = $a + $b;
    
    echo "<div style=\"background-color: #f8f9fa; border: 1px solid #ccc; padding: 10px; border-radius: 5px;\" >Sum   of $a and $b is: $ans</div>";
    
    ?>
    
    </form>
    
    <form method="GET" style="width: 300px; margin: auto; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.6); padding: 20px; border-radius: 20px; ">
        <h2 style="text-align: center;">Calculate Sum</h2>
        <input type="text" name="c" placeholder="Enter first number" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="text" name="d" placeholder="Enter second number" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="submit" value="Calculate" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;"> <br><br>
    
    <?php
    
    $c = isset($_GET['c']) ? (int)$_GET['c'] : 0;
    $d = isset($_GET['d']) ? (int)$_GET['d'] : 0;
    
    $ans = $c*$c + (2*$c *$d) + $d*$d;
    
    echo "<div style=\"background-color: #f8f9fa; border: 1px solid #ccc; padding: 10px; border-radius: 5px;\" >sum of $c and $d is: $ans</div>";
    
    ?>
    
    </form>
    
    <form method="GET" style="width: 300px; margin: auto; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.6); padding: 20px; border-radius: 20px; ">
        <h2 style="text-align: center;">Calculate Sum</h2>
        <input type="text" name="r" placeholder="Enter radius" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="submit" value="Calculate Area" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;"> <br><br>
    
    <?php
    
    $r = isset($_GET['r']) ? (int)$_GET['r'] : 0;
    $ans = 3.14 * $r * $r;
    
    echo "<div style=\"background-color: #f8f9fa; border: 1px solid #ccc; padding: 10px; border-radius: 5px;\" >Area of circle with radius $r is: $ans</div>";
    
    ?>
    
    </form>

    <form method="GET" style="width: 300px; margin: auto; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.6); padding: 20px; border-radius: 20px; ">
        <h2 style="text-align: center;">Calculate Sum</h2>
        <input type="text" name="l" placeholder="Enter length" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="text" name="h" placeholder="Enter height" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="submit" value="Calculate Area" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;"> <br><br>
    
    <?php
    
    $l = isset($_GET['l']) ? (int)$_GET['l'] : 0;
    $h = isset($_GET['h']) ? (int)$_GET['h'] : 0;
    
    $ans = $l * $h;
    
    echo "<div style=\"background-color: #f8f9fa; border: 1px solid #ccc; padding: 10px; border-radius: 5px;\" >Area of rectangle with length $l and height $h is: $ans</div>";
    
    ?>
    
    </form>

    <form method="GET" style="width: 300px; margin: auto; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.6); padding: 20px; border-radius: 20px; ">
        <h2 style="text-align: center;">Calculate Sum</h2>
        <input type="text" name="l" placeholder="Enter first number" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="text" name="h" placeholder="Enter second number" style="border: 1px solid #ccc; padding: 10px; border-radius: 5px;"><br><br>
        <input type="submit" value="Calculate" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;"> <br><br>
    
    <?php
    
    $l = isset($_GET['l']) ? (int)$_GET['l'] : 0;
    $h = isset($_GET['h']) ? (int)$_GET['h'] : 0;
    
    $ans = ($l*$h)/2;
    
    echo "<div style=\"background-color: #f8f9fa; border: 1px solid #ccc; padding: 10px; border-radius: 5px;\" >Area of triangle with base $l and height $h is: $ans</div>";
    
    ?>
    
    </form>

</div>
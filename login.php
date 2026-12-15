<?php
    require "db.php";
    session_start();
    if (isset($_POST["login"])) {
        $auth_result = authenticate($_POST["username"], $_POST["password"]);
        $auth_result;
        if ($auth_result == 1) {            
            $_SESSION["username"]=$_POST["username"];
            header("LOCATION:emp_main.php");
            return;
        } else if ($auth_result == 2) {
            $_SESSION["username"]=$_POST["username"];
            header("LOCATION:cust_main.php");
            return;
        } else {
            echo '<p style="color:red">incorrect username and password</p>';
        }
    }

    if (isset($_POST["register"])) {
        header("LOCATION:register.php");
        return;
    }
     
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post" action="login.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"> <br>
        
        <label for="password">Password: </label>
        <input type="password" id="password" name="password"> <br>

        <input type= "submit" name="login" value="Log in">

        <br>
        Don't have an Account? <input type="submit" name="register" value="Register">
        <h2>Browse Product by Category:</h2>
        <br>
        <input type="submit" name="category_selected" value="Pokemon">
        <input type="submit" name="category_selected" value="Magic">
        <input type="submit" name="category_selected" value="Disney Lorcana">
        <input type="submit" name="category_selected" value="Yu-Gi-Oh!">
        <br>Login required to purchase items.<br>
    </form>

    <?php
    if (isset($_POST["category_selected"])) {
        $products = getProductList($_POST["category_selected"]);
        echo "<h2>".$_POST["category_selected"]." Products</h2>";
        if (!is_null($products)) {
            foreach ($products as $row) {
                echo "<h3>".$row[1]."</h3>";
                echo "ID: ".$row[0];
                echo "<br>Category: ".$row[4];
                echo "<br>Price: ".$row[2];
                echo "<br>Description: ".$row[3];
                echo "<br>".$row[5];
                if ($row[7] == 0) {
                    echo "<br>Out of Stock!";
                }
            }
        }
    }
    ?>
</body>
</html>
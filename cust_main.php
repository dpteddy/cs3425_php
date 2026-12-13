<?php
    require "db.php";
    session_start();
    if(!isset($_SESSION["username"])){
        header("LOCATION:login.php");
    } else {
        echo '<p align="right"> Welcome '. $_SESSION["username"].'</p>';
?>
        <form method="post" action="login.php">
            <p align="right">
                <input type="submit" value="logout" name="logout">
            </p>
        </form>
<?php    
    }
    if(isset($_POST["logout"])) {
        session_destroy();
    }
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- Add Buttons for Customer actions (See/add products to their cart,view cart, Logging out, etc) -->
    <form method="post" action="cust_main.php">
        <input type="submit" name="view_cart" value="View Cart">
        <input type="submit" name="add_to_cart" value="Add to Cart">
        <br>
<?php
    if (isset($_POST["change_password"])) {
        changePassword($_SESSION["username"], $_POST["old_password"], $_POST["new_password"], $_POST["confirm_password"]);
    }
?>
        <h2>Change Password</h2><br>
        Old Password:<input type="password" name="old_password"><br>
        New Password:<input type="password" name="new_password"><br>
        Confirm New Password: <input type="password" name="confirm_password"><br>
        <input type="submit" name="change_password" value="Change Password">
        <br>
        <br>
        <input type="submit" name="category_selected" value="Pokemon">
        <input type="submit" name="category_selected" value="Magic">
        <input type="submit" name="category_selected" value="Disney Lorcana">
        <input type="submit" name="category_selected" value="Yu-Gi-Oh!">
    </form>

<!-- FOR TESTING PURPOSES, MAY GO ON ANOTHER PAGE AT SOME POINT -->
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
                if ($row[7] == 0) {
                    echo "Out of Stock!";
                } else {
?>

<?php
                }
            }
        }
    }
?>
</body>
</html>
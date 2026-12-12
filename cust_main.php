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
    </form>
</html>
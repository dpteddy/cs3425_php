<?php
// db.php NEEDS TO BE MADE BEFORE THIS CODE WORKS AND NEEDS PROPER CUST CHECK
/*
    session_start();
    if(!isset($_SESSION["username"])){
        header("LOCATION:login.php");
    }else{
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
*/
?>
<html>
<!-- Add Buttons for Customer actions (See/add products to their cart,view cart, Logging out, etc) -->'
    <form method="post" action="cust_main.php">
        <input type="submit" name="view_cart" value="View Cart">
        <input type="submit" name="add_to_cart" value="Add to Cart">
    </form>
</html>
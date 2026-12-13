<?php
// db.php NEEDS TO BE MADE BEFORE THIS CODE WORKS AND NEEDS PROPER EMP CHECK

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
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<!-- Add Buttons for Employee actions (Add new product, update product, Logging out, etc) -->
     <form method="post" action="emp_main.php">
        <input type="submit" name= "logout" value= "Log out">
        <input type="submit" name= "add_product" value= "Add Product">
    </form>
</html>
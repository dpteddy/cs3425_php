<?php
// db.php NEEDS TO BE MADE BEFORE THIS CODE WORKS AND NEEDS PROPER CUST AND EMP CHECKS
/*
    require "db.php";
    session_start();
    if (isset($_POST["login"])) {
        if (authenticate($_POST["username"], $_POST["password"]) ==1) {            
            $_SESSION["username"]=$_POST["username"];
            header("LOCATION:emp_main.php");
            return;
        } else if (authenticate($_POST["username"], $_POST["password"]) ==2) {
            $_SESSION["username"]=$_POST["username"];
            header("LOCATION:cust_main.php");
            return;
        }else{
            echo '<p style="color:red">incorrect username and password</p>';
        }
    }
*/     
?>
<html>
    <form method="post" action="login.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"> <br>
        
        <label for="password">Password: </label>
        <input type="password" id="password" name="password"> <br>

        <input type= "submit" name="login" value="Log in">
    </form>   
</html>
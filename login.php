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
    </form>
</body>
</html>
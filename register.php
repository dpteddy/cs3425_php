<?php
    require "db.php";
    if (isset($_POST["return_to_login"])) {
        header("LOCATION:login.php");
        return;
    }
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post" action="register.php">
        Username: <input type="text" name="username"><br>
        Password: <input type="text" name="password"><br>
        Confirm Password: <input type="text" name="confirm_password"><br>
        First Name: <input type="text" name="first_name"><br>
        Last Name: <input type="text" name="last_name"><br>
        Email: <input type="text" name="email"><br>
        Shipping Address: <input type="text" name="address"><br>
        <input type="submit" name="register_submit" value="Submit Registration"><br><br>

<?php
    if (isset($_POST["register_submit"])) {
        if ($_POST["password"] != $_POST["confirm_password"]) {
            echo "Password does not match confirmation!<br>";
        } else if ($_POST["username"] == "" || $_POST["password"] == "" || $_POST["first_name"] == "" || $_POST["last_name"] == "" || $_POST["email"] == "" || $_POST["address"] == "") {
            echo "Please fill in all fields!<br>";
        } else if (registerUser($_POST["username"], $_POST["password"], $_POST["first_name"], $_POST["last_name"], $_POST["email"], $_POST["address"]) == 0) {
            echo "Successfully registered! Return to the login page to log in.";
        }
    }
?>
        <input type="submit" name="return_to_login" value="Return to Login">
    </form>
</body>
</html>
<?php
function connectDB()
{
    $config = parse_ini_file("./db.ini");
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}

function registerUser($uname, $passwd, $fname, $lname, $email, $addr)
{
    try {
        $dbh = connectDB();
        $statement = $dbp->prepare("insert into Customer values (:uname, :passwd, :fname, :lname, :email, :addr);");
        $statement->bindParam(":uname", $uname);
        $statement->bindParam(":passwd", hash('sha256', $passwd));
        $statement->bindParam(":fname", $fname);
        $statement->bindParam(":lname", $lname);
        $statement->bindParam(":email", $email);
        $statement->bindParam(":addr", $addr);

        $statement->execute();
        
        $dbh=null;
    } catch (PDOException $e) {
        $info = $e->errorInfo();
            if ($info[1] == 1062) //Error code for violating unique constraint
            {
                echo "<p>Username has already been taken! Please choose a different username.</p>";
            }
    }
}

function authenticate($uname, $passwd) {
    $hashed = hash('sha256', $passwd);
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select * from Customer where username = :uname and password = :passwd;");
        $statement->bindParam(":uname", $uname);

        $statement->bindParam(":passwd", $hashed);

        $result = $statement->execute();
        $row = $statement->fetch();

        // if customer found, return flag that this is a customer
        if ($row) {
            $dbh = null;
            return 2;
        }

        //if we make it here, check if login is for employee instead
        $statement = $dbh->prepare("select * from Employee where username = :uname and password = :passwd;");
        $statement->bindParam(":uname", $uname);
        $statement->bindParam(":passwd", $hashed);

        $result = $statement->execute();
        $row = $statement->fetch();

        // if employee found, return flag that this is an employee
        if ($row) {
            $dbh = null;
            return 1;
        }

        //if we make it here, login information is invalid
        return -1;

    } catch (PDOException $e) {
        echo "An error occurred. Info: ";
        echo $e->getMessage();
        return -1;
    }
}

function changePassword($uname, $old, $new, $confirm) {
    if (authenticate($uname, $old) != 2) {
        echo "old password invalid";
        return;
    }
    if ($new != $confirm) {
        echo "confirmation does not match!";
        return;
    }

    //if we make it here, password can be changed
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $new);
        $statement = $dbh->prepare("update Customer set password = :passwd where username = :uname;");
        $statement->bindParam(":passwd", $hashed);
        $statement->bindParam(":uname", $uname);
        $statement->execute();
        echo "Password changed successfully";
    } catch (PDOException $e) {
        echo "Password was not changed because an error occurred";
    }
}

function getProductList($category) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select * from Product where cat_name = :category and suggested_stock >= 0;");
        $statement->bindParam(":category", $category);
        $statement->execute();
        $info_array = [];
        $row = $statement->fetch();
        while ($row) {
            $info_array[] = $row;
            $row = $statement->fetch();
        }
        
        return $info_array;
    } catch (PDOException $e) {
        echo "Error fetching product list:";
        echo $e->getMessage();
        return null;
    }
}

?>
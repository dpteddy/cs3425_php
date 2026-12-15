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
    <?php
    if (checkFlag($_SESSION["username"])) {
        if (!isset($_POST["change_password"]) || ($_POST["new_password"] != $_POST["confirm_password"])) {
    ?>
        <form method="post" action="emp_main.php">
            This is your first login as an employee, so you will need to change your password:<br>
            New Password: <input type="password" name="new_password"><br>
            Confirm New Password: <input type="password" name="confirm_password"><br>
            <input type="submit" name="change_password" value="Change Password">
        </form>
    <?php
            if (isset($_POST["new_password"]) && isset($_POST["confirm_password"])) {
                if ($_POST["new_password"] != $_POST["confirm_password"]) {
                    echo "Password did not match confirmation!";
                }
            }
        } else {
            removeFlag($_SESSION["username"], $_POST["new_password"]);
            echo "Password changed successfully. Log out and log back in to use employee functions.";
        }
    } else {
    ?>
    <form method="post" action="emp_main.php">
        Select a Category to see Products and Update Options<br>
        <input type="submit" name="category_selected" value="Pokemon">
        <input type="submit" name="category_selected" value="Magic">
        <input type="submit" name="category_selected" value="Disney Lorcana">
        <input type="submit" name="category_selected" value="Yu-Gi-Oh!">
    </form>
<?php
    if (isset($_POST["category_selected"])) {
        if (isset($_POST["update_product"])) {
            if ($_POST["update_product"] == "Update Price") {
                changePrice($_POST["product_id"], $_POST["new_price"], getEmpId($_SESSION["username"]));
                echo "<h3>Updated Product Price</h3>";
            }
            if ($_POST["update_product"] == "Update Stock") {
                changeStock($_POST["product_id"], $_POST["new_stock"], getEmpId($_SESSION["username"]));
                echo "<h3>Updated Product Stock</h3>";
            }
        }
        $products = getProductList($_POST["category_selected"]);
        echo "<h2>".$_POST["category_selected"]." Products</h2>";
        if (!is_null($products)) {
            foreach ($products as $row) {
                echo "<h3>".$row[1]."</h3>";
                echo "ID: ".$row[0];
                echo "<br>Category: ".$row[4];
                echo "<br>Price: $".$row[2];
                echo "<br>Description: ".$row[3];
                echo "<br>Suggested Stock: ".$row[6];
                echo "<br>Actual Stock: ".$row[7];
                if ($row[7] < $row[6]) {
                    echo "<br>Needs Restocking!";
                }
?>              
        <form method="post" action="emp_main.php">
            <input type="hidden" name="product_id" value=<?php echo $row[0]; ?>>
            <input type="submit" name="change_stock" value="Restock Product">
            <input type="submit" name="change_price" value="Change Product Price">
            <input type="submit" name="stock_history" value="Stock History">
            <input type="submit" name="price_history" value="Price History">
            <input type="hidden" name="category_selected" value="<?php echo htmlspecialchars($_POST["category_selected"]);?>">
        </form>
<?php

                if (isset($_POST["product_id"]) && isset($_POST["change_price"])) {
                    if ($_POST["product_id"] == $row[0]) {
                        ?>
                        <form method="post" action="emp_main.php">
                            <input type="hidden" name="product_id" value=<?php echo $row[0]; ?>>
                            <input type="hidden" name="category_selected" value="<?php echo htmlspecialchars($_POST["category_selected"]);?>">
                            <br>New Price: <input type="text" name="new_price"><br>
                            <input type="submit" name="update_product" value="Update Price">
                        </form>
                        <?php
                    }
                } else if (isset($_POST["product_id"]) && isset($_POST["change_stock"])) {
                    if ($_POST["product_id"] == $row[0]) {
                        ?>
                        <form method="post" action="emp_main.php">
                            <input type="hidden" name="product_id" value=<?php echo $row[0]; ?>>
                            <input type="hidden" name="category_selected" value="<?php echo htmlspecialchars($_POST["category_selected"]);?>">
                            <br>New Stock: <input type="number" name="new_stock"><br>
                            <input type="submit" name="update_product" value="Update Stock">
                        </form>
                        <?php
                    }
                } else if (isset($_POST["product_id"]) && isset($_POST["price_history"])) {
                    if ($_POST["product_id"] == $row[0]) {
                        $price_history = getPriceHistory($_POST["product_id"]);
                        echo "<h3>Price History</h3>";
                        if (count($price_history) > 0) {
                        ?> 
                        <table>
                            <tr>
                                <th>Timestamp</th>
                                <th>Action</th>
                                <th>Old Price</th>
                                <th>New Price</th>
                                <th>Change</th>
                            </tr>
                        <?php
                            foreach ($price_history as $history) {
                                echo "<tr>";
                                echo "<td>". $history[0] . "</td>";
                                echo "<td>". $history[1] . "</td>";
                                echo "<td>$". $history[2] . "</td>";
                                echo "<td>$". $history[3] . "</td>";
                                echo "<td>". $history[4] . "%</td>";
                                echo "</tr>";
                            }
                            echo "</table>";
                        } else {
                            echo "<p>No price history available for this product.</p>";
                        }
                    }
                } else if (isset($_POST["product_id"]) && isset($_POST["stock_history"])) {
                    if ($_POST["product_id"] == $row[0]) {
                        $stock_history = getStockHistory($_POST["product_id"]);
                        echo "<h3>Stock History</h3>";
                        if (count($stock_history) > 0) {
                        ?>  
                        <table>
                            <tr>
                                <th>Timestamp</th>
                                <th>Action</th>
                                <th>Old Stock</th>
                                <th>New Stock</th>
                                <th>Change</th>
                                <th>Order</th>
                                <th>Customer ID</th>
                                <th>Employee ID</th>
                            </tr>
                        <?php
                            foreach ($stock_history as $history) {
                                echo "<tr>";
                                echo "<td>" . $history[0] . "</td>";
                                echo "<td>" . $history[1]. "</td>";
                                echo "<td>" . $history[2] . "</td>";
                                echo "<td>" . $history[3] . "</td>";
                                echo "<td>" . $history[4] . "</td>";
                                echo "<td>";
                                if (is_null($history[5])) {
                                    echo "N/A";
                                } else {
                                    echo $history[5];
                                }
                                echo "</td>";

                                 echo "<td>";
                                if (is_null($history[6])) {
                                    echo "N/A";
                                } else {
                                    echo $history[6];
                                }
                                echo "</td>";

                                 echo "<td>";
                                if (is_null($history[7])) {
                                    echo "N/A";
                                } else {
                                    echo $history[7];
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                            echo "</table>";
                        } else {
                            echo "<p>No stock history available for this product.</p>";
                        }
                    }
                }
                
            }
        }
    }
    }
?>
</body>
</html>
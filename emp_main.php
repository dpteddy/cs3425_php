<?php
    require "db.php";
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
<body>
    <form method="post" action="emp_main.php">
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
                echo "<br>Price: ".$row[2];
                echo "<br>Description: ".$row[3];
                echo "<br>Suggested Stock: ".$row[6];
                echo "<br>Actual Stock: ".$row[7];
                if ($row[7] < $row[6]) {
                    echo "<br>Needs Restocking!";
                }
?>              
        <form method="post" action="emp_main.php">
            <input type="hidden" name="product_id" value=<?php echo $row[0]; ?>>
            <input type="submit" name="change_price" value="Change Product Price">
            <input type="submit" name="change_stock" value="Change Product Stock">
            <input type="submit" name="view_history" value="View Product History">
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
                } else if (isset($_POST["product_id"]) && isset($_POST["view_history"])) {
                    if ($_POST["product_id"] == $row[0]) {
                        $history = getProductHistory($_POST["product_id"]);
                        echo "<h3>Product History</h3>";
                        if (!is_null($history)) {
                            foreach ($history as $hist_row) {
                                echo "Log ID: ".$hist_row[0];
                                echo "<br>Price: ".$hist_row[6];
                                echo "<br>Stock: ".$hist_row[4];
                                echo "<br>Date: ".$hist_row[1];
                                echo "<br><br>";
                            }
                        } else {
                            echo "No history available for this product.";
                        }
                    }
                }
                
            }
        }
    }
?>
</body>
</html>
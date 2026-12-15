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
    if (isset($_POST["logout"])) {
        session_destroy();
    }
    
    if (isset($_POST["checkout"])) {
        $result = checkout($_SESSION["username"]);
        if ($result[1] < 0) {
            echo "Checkout successful. Order number: ".$result[0];
        } else {
            echo "Insufficient current stock for this product: ".getProduct($result[1]."<br>Please change the quantity in the cart or remove from cart.");
        }
    }
    if (isset($_POST["view_cart"])) {
        // update quantity or remove from cart
        if (isset($_POST["action"])) {
            if ($_POST["action"] == "Remove from Cart") {
                removeFromCart($_SESSION["username"], $_POST["product_id"]);
            } else if ($_POST["action"] == "Update Quantity") {
                updateQuantity($_SESSION["username"], $_POST["product_id"], $_POST["new_quantity"]);
            }
        }

        // display cart contents
        $cart = getCart($_SESSION["username"]);
        $cart_total = 0.00;
        foreach($cart as $row) {
            echo "<h3>".$row[1]."</h3>";
            echo "ID: ".$row[0];
            echo "<br>Price: $".$row[2];
            echo "<br>Quantity: ".$row[3];
            $cart_total = $row[4];

?>
<!--form for removing/changing quantity -->
    <form method="post" action="cust_main.php">
        <input type="submit" name="action" value="Remove from Cart">
        <br>Update Quantity: <input type="number" name="new_quantity" min="0" value=<?php echo $row[3]?>>
        <input type="submit" name="action" value="Update Quantity">
        <input type="hidden" name="product_id" value=<?php echo $row[0];?>>
        <input type="hidden" name="view_cart">
    </form>
<?php
        }

        echo "<h2>Total: ".$cart_total."</h2>";

        // only give option for checkout if there are items in the cart
        if ($cart_total > 0) {

?>
<!--Checkout-->
    <form method="post" action="cust_main.php">
    <input type="submit" name="checkout" value="Check Out">
    </form>
<?php
        }
    }
    if (isset($_POST["view_orders"])) {
        $orders = getOrders($_SESSION["username"]);
        if (count($orders) == 0) {
            echo "You haven't ordered anything yet! Browse products below.<br>";
        }
        foreach($orders as $o) {
            foreach($o as $row) {
                if (count($row) == 5){
                    echo "<h3>Order ".$row[0]."</h3>Order Time: ".$row[1]."<br>Status: ".$row[2]."<br>Total Cost: $".$row[3]."<br>Contents:";
?>
        <table>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Price Per Unit at Order Time</th>
                <th>Quantity</th>
            <tr>
<?php
                } else {
                    echo "<tr>";
                        echo "<td>".$row[0]."</td>";
                        echo "<td>".$row[1]."</td>";
                        echo "<td>$".$row[2]."</td>";
                        echo "<td>".$row[3]."</td>";
                    echo "</tr>";
                }
            }
            echo "</table><br>";
        }
    }
?>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post" action="cust_main.php">
        <input type="submit" name="view_cart" value="View Cart">
        <input type="submit" name="view_orders" value="View Orders">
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
        <h2>Browse Product by Category:</h2>
        <br>
        <input type="submit" name="category_selected" value="Pokemon">
        <input type="submit" name="category_selected" value="Magic">
        <input type="submit" name="category_selected" value="Disney Lorcana">
        <input type="submit" name="category_selected" value="Yu-Gi-Oh!">
    </form>


<?php
    if (isset($_POST["category_selected"])) {
        $products = getProductList($_POST["category_selected"]);
        echo "<h2>".$_POST["category_selected"]." Products</h2>";
        if (!is_null($products)) {
            foreach ($products as $row) {
                echo "<h3>".$row[1]."</h3>";
                echo "ID: ".$row[0];
                echo "<br>Category: ".$row[4];
                echo "<br>Price: $".$row[2];
                echo "<br>Description: ".$row[3];
                echo "<br>Stock: ".$row[7];
                echo "<br>".$row[5];
                if ($row[7] == 0) {
                    echo "<br>Out of Stock!";
                } else {
?>
        <form method="post" action="cust_main.php">
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row[0]); ?>">
            <input type="number" name="quantity" min="1" max="<?php echo htmlspecialchars($row[7]); ?>" value="1">
            <input type="submit" name="add_to_cart" value="Add to Cart">
            <input type="hidden" name="category_selected" value="<?php echo htmlspecialchars($_POST["category_selected"]);?>">
        </form>
<?php
                }

                if (isset($_POST["product_id"])) {
                    if ($_POST["product_id"] == $row[0]) {
                        addToCart($_SESSION["username"], $_POST["product_id"], $_POST["quantity"]);
                        echo "Added to cart";
                    }
                }
                
            }
        }
    }
?>
</body>
</html>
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
        $statement = $dbh->prepare("insert into Customer values (null, :uname, :passwd, :fname, :lname, :email, :addr);");
        $statement->bindParam(":uname", $uname);
        $hashed = hash('sha256', $passwd);
        $statement->bindParam(":passwd", $hashed);
        $statement->bindParam(":fname", $fname);
        $statement->bindParam(":lname", $lname);
        $statement->bindParam(":email", $email);
        $statement->bindParam(":addr", $addr);

        $statement->execute();
        
        $dbh=null;
        return 0;
    } catch (PDOException $e) {
        $code = $e->getCode();
        if ($code == 1062) //Error code for violating unique constraint
        {
            echo "<p style='color:red'>Username has already been taken! Please choose a different username.</p>";
        } else {
            echo "An error occured when trying to register: ". $e->getMessage()."<br>";
        }
        return 1;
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
        echo "Old password invalid";
        return;
    }
    if ($new != $confirm) {
        echo "Confirmation does not match!";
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
        $dbh = null;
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
        $dbh = null;
        return $info_array;
    } catch (PDOException $e) {
        echo "Error fetching product list:";
        echo $e->getMessage();
        return null;
    }
}

function addToCart($uname, $product_id, $quantity) {
    try {
        $dbh = connectDB();

        $dbh->beginTransaction();
        //make sure that the customer has a cart
        $statement = $dbh->prepare("select order_id from Orders,Customer where cus_id = cust_id and username = :uname and status = \"In-Cart\";");
        $statement->bindParam(":uname", $uname);
        $result = $statement->execute();
        $row = $statement->fetch();

        $statement = $dbh->prepare("select cust_id from Customer where username = :uname;");
        $statement->bindParam(":uname", $uname);
        $statement->execute();
        $cust_id = $statement->fetch()[0];

        if ($row == false) {

            $make_cart = $dbh->prepare("insert into Orders values (null, \"In-Cart\", :cust, null, 0.00);");
            $make_cart->bindParam(":cust", $cust_id);
            $make_cart->execute();
            $statement = $dbh->prepare("select order_id from Orders where cus_id = :cust and status = \"In-Cart\";");
            $statement->bindParam(":cust", $cust_id);
            $result = $statement->execute();
            $row = $statement->fetch();
        }
        $order = $row[0];

        // check if product is in cart
        $statement = $dbh->prepare("select * from Contain where product_id = :product and order_id = :cart;");
        $statement->bindParam(":product", $product_id);
        $statement->bindParam(":cart", $order);
        $statement->execute();

        // if it is not in the cart, add it with quantity 1, and if it is in the cart, add 1 to the existing quantity
        if (!$statement->fetch()) {
            $statement = $dbh->prepare("insert into Contain values(:cart, :product, :quantity, 0)");
            $statement->bindParam(":product", $product_id);
            $statement->bindParam(":cart", $order);
            $statement->bindParam(":quantity", $quantity);
            $statement->execute();
        } else {
            $statement = $dbh->prepare("update Contain set quantity = quantity + :quantity where product_id = :product and order_id = :cart;");
            $statement->bindParam(":product", $product_id);
            $statement->bindParam(":cart", $order);
            $statement->bindParam(":quantity", $quantity);
            $statement->execute();
        }

        $dbh->commit();
        $dbh=null;
        //update the cart's total
        updateCartTotals();

    } catch (PDOException $e) {
        echo "Error adding to cart:<br>".$e->getMessage();
        $dbh->rollBack();
    }
}


//updates the total of every cart to make suer that the customer knows what they are paying before they check out
function updateCartTotals() {
    try {
        $dbh = connectDB();
        $dbh->beginTransaction();
        $statement = $dbh->prepare("select order_id, quantity, price from Orders natural join Contain natural join Product where status = \"In-Cart\";");
        $statement->execute();
        $row = $statement->fetch();

        // reset costs to prevent "stacking" costs
        $reset = $dbh->prepare("update Orders set total_cost = 0 where status = \"In-Cart\"");
        $reset->execute();

        // for each type of product in each cart, add the quantity times the price to the cart total
        while ($row) {
            $cart_id = $row[0];
            $quantity = $row[1];
            $price = $row[2];

            $update = $dbh->prepare("update Orders set total_cost = total_cost + (:quant * :price) where order_id = :cart");
            $update->bindParam(":quant", $quantity);
            $update->bindParam(":price", $price);
            $update->bindParam(":cart", $cart_id);

            $update->execute();

            $row = $statement->fetch();
        }

        //make it here with no errors, we are good to go
        $dbh->commit();
        $dbh=null;

    } catch (PDOException $e) {
        echo "Error updating cart";
        $dbh->rollBack();
    }

}

function getCart($uname) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select product_id, name, price, quantity, total_cost from Product natural join Contain natural join (select * from Orders, Customer where cus_id = cust_id) oc where status = \"In-Cart\" and username = :uname;");
        $statement->bindParam(":uname", $uname);
        $statement->execute();
        $cart_array = [];
        $row = $statement->fetch();
        while ($row) {
            $cart_array[] = $row;
            $row = $statement->fetch();
        }
        $dbh=null;
        return $cart_array;
    } catch (PDOException $e) { 
        echo "Error occurred when fetching cart";
    }
}

function removeFromCart($uname, $product_id) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select order_id from Orders, Customer where cus_id = cust_id and username = :uname and status = \"In-Cart\";");
        $statement->bindParam(":uname", $uname);
        $statement->execute();
        $cart_id = $statement->fetch()[0];

        $statement = $dbh->prepare("delete from Contain where product_id = :product and order_id = :cart;");
        $statement->bindParam(":product", $product_id);
        $statement->bindParam(":cart", $cart_id);
        $statement->execute();
        $dbh=null;
        updateCartTotals();

    } catch (PDOException $e) {
        echo "Error occured when removing from cart";
        echo $e->getMessage();
    }
}

function updateQuantity($uname, $product_id, $new_quant) {
    if ($new_quant == 0) {
        removeFromCart($uname, $product_id);
        return;
    }
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select order_id from Orders, Customer where cus_id = cust_id and username = :uname and status = \"In-Cart\";");
        $statement->bindParam(":uname", $uname);
        $statement->execute();
        $cart_id = $statement->fetch()[0];

        $statement = $dbh->prepare("update Contain set quantity = :new_quant where product_id = :product and order_id = :cart;");
        $statement->bindParam(":new_quant", $new_quant);
        $statement->bindParam(":product", $product_id);
        $statement->bindParam(":cart", $cart_id);
        $statement->execute();
        $dbh=null;
        updateCartTotals();

    } catch (PDOException $e) {
        echo "Error when attempting to update quantity";
    }
}

// basically a toString for a product when given an id
function getProduct($product_id) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select name from Product where product_id = :p_id;");
        $statement->bindParam(":p_id", $product_id);
        $statement->execute();
        $row = $statement->fetch();
        if ($row != false) {
            return $row[0]." with ID: ".$product_id;
        } else {
            throw new PDOException("could not find product");
        }
        $dbh=null;
    } catch (PDOException $e) {
        echo "Error when finding product".$e->getMessage();
    }
}

function checkout($uname) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("set @oos = -1;");
        $statement->execute();


        $statement = $dbh->prepare("select cust_id from Customer where username = :uname;");
        $statement->bindParam(":uname", $uname);
        $statement->execute();
        $cust_id = $statement->fetch()[0];

        //checkout already uses a transaction
        $statement = $dbh->prepare("call checkout(:cust, @ord_id, @oos);");
        $statement->bindParam(":cust", $cust_id);
        $statement->execute();

        $statement = $dbh->prepare("select @ord_id, @oos;");
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_NUM);
        $result = [];
        foreach($row as $item) {
            $result[] = $item;
        }
        return $result;

    } catch (PDOException $e) {
        echo "error when checking out";
        return[0, 999999];
    }
}

// 
function changePrice($product_id, $new_price, $emp_id) {
    try {

        $dbh = connectDB();

        $statement = $dbh->prepare("select price, actual_stock from Product where product_id = :product;");
        $statement->bindParam(":product", $product_id);
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_NUM);
        $old_price = $row[0];
        $old_stock = $row[1];

        $statement = $dbh->prepare("update Product set price = :new_price where product_id = :product;");
        $statement->bindParam(":new_price", $new_price);
        $statement->bindParam(":product", $product_id);
        $statement->execute();

        //add to product history
        $history = $dbh->prepare("call log_product_update(:product, \"UPDATE\", :old_stock, null, :old_price, :price, null, :emp);");
        $history->bindParam(":product", $product_id);
        $history->bindParam(":old_stock", $old_stock);
        $history->bindParam(":old_price", $old_price);
        $history->bindParam(":price", $new_price);
        $history->bindParam(":emp", $emp_id);
        $history->execute();

    } catch (PDOException $e) {
        echo "Error changing price";
    }
}

function changeStock($product_id, $new_stock, $emp_id) {
    try {
        $dbh = connectDB();

        $statement = $dbh->prepare("select price, actual_stock from Product where product_id = :product;");
        $statement->bindParam(":product", $product_id);
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_NUM);
        $old_price = $row[0];
        $old_stock = $row[1];

        $statement = $dbh->prepare("update Product set actual_stock = :new_stock where product_id = :product;");
        $statement->bindParam(":new_stock", $new_stock);
        $statement->bindParam(":product", $product_id);
        $statement->execute();

        //add to product history
        $history = $dbh->prepare("call log_product_update(:product, \"UPDATE\", :old_stock, :stock, :old_price, null, null, :emp);");
        $history->bindParam(":product", $product_id);
        $history->bindParam(":old_stock", $old_stock);
        $history->bindParam(":old_price", $old_price);
        $history->bindParam(":stock", $new_stock);
        $history->bindParam(":emp", $emp_id);
        $history->execute();

    } catch (PDOException $e) {
        echo "Error changing stock: ".$e->getMessage();
    }
}

function getEmpID($uname) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select emp_id from Employee where username = :uname;");
        $statement->bindParam(":uname", $uname);
        $statement->execute();
        return $statement->fetch()[0];
    } catch (PDOException $e) {
        echo "Error when getting employee id";
        die();
    }
}


function getStockHistory($product_id) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select timestamp, action, old_stock, new_stock, (new_stock - old_stock) as stock_change, order_id, cust_id, emp_id from ProductLog 
                                    where product_id = :product and old_stock <> new_stock and old_stock is not null and new_stock is not null;");
        $statement->bindParam(":product", $product_id);
        $statement->execute();
        $history_array = [];
        $row = $statement->fetch(PDO::FETCH_NUM);
        while ($row) {
            $history_array[] = $row;
            $row = $statement->fetch(PDO::FETCH_NUM);
        }
        return $history_array;
    } catch (PDOException $e) {
        echo "Error fetching stock history";
        return null;
    }
}
function getPriceHistory($product_id) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select `timestamp`, `action`, old_price, new_price, round((((new_price / old_price) - 1) * 100), 2) as price_change from ProductLog 
                        where product_id = :product and old_price <> new_price and old_price is not null and new_price is not null;");
        $statement->bindParam(":product", $product_id);
        $statement->execute();
        $history_array = [];
        $row = $statement->fetch(PDO::FETCH_NUM);
        while ($row) {
            $history_array[] = $row;
            $row = $statement->fetch(PDO::FETCH_NUM);
        }
        return $history_array;
    } catch (PDOException $e) {
        echo "Error fetching price history";
        return null;
    }
}

function getOrders($uname) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare("select order_id, timestamp, status, total_cost, product_id, name, price_at_order_time, quantity from Product natural join Contain natural join (select * from Customer, Orders where cus_id = cust_id) co where username = :uname and status != \"In-Cart\"");
        $statement->bindParam(":uname", $uname);
        $statement->execute();

        $ordercontents = [];
        $current_index = -1;
        $row = $statement->fetch(PDO::FETCH_NUM);
        while ($row) {
            if (containsID($ordercontents, $row[0])) {
                $ordercontents[$current_index][] = array($row[4], $row[5], $row[6], $row[7]);
                $row = $statement->fetch(PDO::FETCH_NUM);
            } else {
                $current_index++;
                $ordercontents[$current_index] = [];
                $ordercontents[$current_index][] = array($row[0], $row[1], $row[2], $row[3], "headerflag");
            }
            
        }
        return $ordercontents;

    } catch (PDOException $e) {
        echo "Error when fetching orders";
        die();
    }
}

// helper method for above
function containsID($array2d, $id) {
    $found = false;
    foreach($array2d as $order) {
        if ($order[0][0] == $id) {
            $found = true;
        }
    }
    return $found;
}

function checkFlag($uname) {
    try {
        $dbh = connectDB();
        $emp_id = getEmpID($uname);
        $statement = $dbh->prepare("select is_new from Employee where emp_id = :emp;");
        $statement->bindParam(":emp", $emp_id);
        $statement->execute();
        return $statement->fetch()[0];
    } catch (PDOException $e) {
        echo "Error:".$e->getMessage();
    }
}

function removeFLag($uname, $passwd) {
    try {
        $dbh = connectDB();
        $emp_id = getEmpID($uname);
        
        $statement = $dbh->prepare("update Employee set is_new = false, password = :passwd where emp_id = :emp;");
        $hashed = hash('sha256', $passwd);
        $statement->bindParam(":passwd", $hashed);
        $statement->bindParam(":emp", $emp_id);
        $statement->execute();
        
    } catch (PDOException $e) {
        echo "Error:".$e->getMessage();
    }
}
?>
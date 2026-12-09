<html>
<!-- Replace [INSERT CUSTOMER] with actual customer name that has been authenticated -->
    <p>
        Welcome [INSERT CUSTOMER]!
    </p>
<!-- Add Buttons for Customer actions (See/add products to their cart,view cart, Logging out, etc) -->'
    <form method="post" action="cust_main.php">
        <input type="submit" name="view_cart" value="View Cart">
        <input type="submit" name="add_to_cart" value="Add to Cart">
        <input type="submit" name="logout" value="Logout">
    </form>
</html>
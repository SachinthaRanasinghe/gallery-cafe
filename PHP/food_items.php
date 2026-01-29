<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Menu</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../Style/items.css">

    <style>
    /* General Styles */
    body {
        font-family: Arial, sans-serif;
        background-color: #e6f7ff; /* Light blue background */
        margin: 0;
        padding: 0;
    }

    .sub-header {
        background-color: #4da6ff; /* Light blue */
        color: white;
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .nav-links {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        width: 60%;
    }

    .nav-links ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
    }

    .nav-links ul li {
        padding: 10px;
    }

    .nav-links ul li a {
        color: white;
        text-decoration: none;
        font-size: 16px;
        font-weight: bold;
        transition: color 0.3s ease;
    }

    .nav-links ul li a:hover {
        color: #003366; /* Darker blue */
    }

    /* Search Container Styles */
    .search-container {
        flex-grow: 1;
        display: flex;
        justify-content: center;
        margin-right: 20px;
    }

    .search-container form {
        display: flex;
        align-items: center;
        background-color: white;
        border-radius: 25px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 5px 10px;
    }

    .search-container input[type=text],
    .search-container select {
        padding: 10px;
        border: none;
        font-size: 16px;
        border-radius: 25px 0 0 25px;
        outline: none;
        width: 150px;
        transition: width 0.3s ease-in-out;
    }

    .search-container input[type=text]:focus,
    .search-container select:focus {
        width: 200px;
    }

    .search-container button {
        background-color: #4da6ff; /* Light blue */
        color: white;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        border-radius: 0 25px 25px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s ease;
    }

    .search-container button:hover {
        background-color: #66b3ff; /* Slightly darker light blue */
    }

    /* Menu Section */
    .menu {
        padding: 40px 20px;
    }

    .menu h2 {
        font-size: 2.5rem;
        font-weight: 600;
        margin-bottom: 30px;
        text-align: center;
        color: #333;
    }

    .menu-items {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .menu-item {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        text-align: center;
        width: 250px;
        transition: transform 0.3s ease;
    }

    .menu-item:hover {
        transform: translateY(-10px);
    }

    .menu-info {
        padding: 15px;
    }

    .menu-info .menu-cuisine {
        font-size: 14px;
        font-weight: bold;
        color: #4da6ff; /* Light blue color for the cuisine */
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .menu-info .menu-name {
        font-size: 18px;
        font-weight: 600;
        margin: 10px 0;
    }

    .menu-info .menu-price {
        font-size: 16px;
        color: #333;
        margin: 10px 0;
    }

    .menu-info .add-to-cart-btn {
        background-color: #4da6ff; /* Light blue */
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        font-size: 14px;
        padding: 10px 15px;
        transition: background-color 0.3s ease;
    }

    .menu-info .add-to-cart-btn:hover {
        background-color: #66b3ff; /* Slightly darker light blue */
    }

    /* Cart Styles */
    #cart {
        position: fixed;
        top: 20px;
        right: -100%;
        width: 300px;
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        z-index: 1000;
        transition: right 0.3s ease;
        border-radius: 5px;
    }

    #cart.show {
        right: 20px;
    }

    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    .cart-header h3 {
        margin: 0;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
        padding: 10px;
        background: #f2f9ff; /* Very light blue */
        border-radius: 5px;
    }

    .remove-item-btn {
        background: red;
        color: white;
        border: none;
        padding: 5px 10px;
        cursor: pointer;
        border-radius: 5px;
    }

    .cart-item input[type="number"] {
        width: 50px;
        margin-left: 10px;
        text-align: center;
    }

    #order-btn {
        background: #4da6ff; /* Light blue */
        color: white;
        border: none;
        padding: 10px;
        cursor: pointer;
        border-radius: 5px;
        width: 100%;
        margin-top: 20px;
        display: none;
    }

    /* Cart Toggle Button */
    .cart-toggle-btn {
        background-color: #4da6ff; /* Light blue */
        color: white;
        border: none;
        padding: 15px 25px;
        font-size: 18px;
        cursor: pointer;
        border-radius: 5px;
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1001;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, background-color 0.3s ease;
    }

    .cart-toggle-btn:hover {
        background-color: #66b3ff;
        transform: scale(1.05);
    }

    .customer-name-input {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
    }

    .customer-name-input input {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        margin-bottom: 10px;
    }
</style>

</head>
<body>
    <!-- Header Section -->
    <section class="sub-header">
        <a href="index.html" style="color: #fff; text-decoration: none; font-size: 1.5rem; font-weight: bold; text-decoration: underline;">
            Gallery Café
        </a>
        <div class="nav-links" id="navLinks">
            <ul>
                <li><a href="../index.html">HOME</a></li>
                <li><a href="../aboutUs.html">ABOUT</a></li>
                <li><a href="../items.html">MENU</a></li>
                <li><a href="../contactUs.html">CONTACT</a></li>
            </ul>
            
            <div class="search-container">
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
                    <input type="text" placeholder="Search by name..." name="search">
                    <select name="cuisine">
                        <option value="">All Cuisines</option>
                        <option value="Italian">Italian</option>
                        <option value="Chinese">Chinese</option>
                        <option value="Mexican">Mexican</option>
                        <!-- Add more cuisine options as needed -->
                    </select>
                    <button type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="menu" id="menu">
        <div class="menu-category">
            <h2>Main Courses</h2>
            <div class="menu-items">
                <?php
                // Include database configuration
                require_once 'db_config.php';

                // Create connection
                try {
                    $conn = getDBConnection();
                } catch (Exception $e) {
                    die("Connection failed: " . $e->getMessage());
                }

                // Search query processing
                $search_term = "";
                $cuisine_filter = "";

                if (isset($_GET['search'])) {
                    $search_term = $_GET['search'];
                }

                if (isset($_GET['cuisine'])) {
                    $cuisine_filter = $_GET['cuisine'];
                }

                $sql = "SELECT id, name, price, cuisine FROM foods WHERE name LIKE '%$search_term%'";

                if ($cuisine_filter) {
                    $sql .= " AND cuisine = '$cuisine_filter'";
                }

                $result = $conn->query($sql);

                // Close the connection
                $conn->close();

                while ($row = $result->fetch_assoc()) {
                    echo "<div class='menu-item'>
                            <div class='menu-info'>
                                <p class='menu-cuisine'>" . strtoupper($row["cuisine"]) . "</p>
                                <p class='menu-name'>" . $row["name"] . "</p>
                                <p class='menu-price'>$" . $row["price"] . "</p>
                                <button class='add-to-cart-btn' onclick='addToCart(\"" . $row["id"] . "\", \"" . $row["name"] . "\", \"" . $row["price"] . "\")'>Add to Cart</button>
                            </div>
                          </div>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Cart Section -->
    <div id="cart">
        <div class="cart-header">
            <h3>Shopping Cart</h3>
            <button class="cart-toggle-btn" onclick="toggleCart()">Close</button>
        </div>
        <div id="cart-items">
            <!-- Cart items will be injected here -->
        </div>
        <div id="cart-total">
            <p>Total: $<span id="total-price">0.00</span></p>
        </div>
        <div class="customer-name-input">
            <input type="text" id="customer-name" placeholder="Enter your name">
            <button id="order-btn" onclick="placeOrder()">Place Order</button>
        </div>
    </div>

    <button class="cart-toggle-btn" onclick="toggleCart()">Open or Close Cart</button>

    <script>
         let cart = [];

function addToCart(id, name, price) {
    const quantity = prompt("Enter quantity:", "1");
    if (quantity && !isNaN(quantity) && quantity > 0) {
        const existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            existingItem.quantity += parseInt(quantity);
        } else {
            cart.push({ id, name, price, quantity: parseInt(quantity) });
        }
        updateCart();
    }
}

function updateCart() {
    const cartItems = document.getElementById('cart-items');
    let totalPrice = 0;

    cartItems.innerHTML = '';
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        totalPrice += itemTotal;
        cartItems.innerHTML += `<div class="cart-item">
                                    <span>${item.name}</span>
                                    <input type="number" value="${item.quantity}" min="1" onchange="updateQuantity('${item.id}', this.value)">
                                    <span>$${itemTotal.toFixed(2)}</span>
                                    <button class="remove-item-btn" onclick="removeFromCart('${item.id}')">Remove</button>
                                 </div>`;
    });

    document.getElementById('total-price').textContent = totalPrice.toFixed(2);
    document.getElementById('order-btn').style.display = cart.length ? 'block' : 'none';
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    updateCart();
}

function updateQuantity(id, quantity) {
    const item = cart.find(item => item.id === id);
    if (item) {
        item.quantity = parseInt(quantity);
        if (item.quantity <= 0) {
            removeFromCart(id);
        } else {
            updateCart();
        }
    }
}

function toggleCart() {
    const cartElement = document.getElementById('cart');
    if (cartElement.style.right === '20px') {
        cartElement.style.right = '-100%';
    } else {
        cartElement.style.right = '20px';
    }
}

function placeOrder() {
    const customerName = document.getElementById('customer-name').value.trim();
    if (!customerName) {
        alert('Please enter your name.');
        return;
    }

    const orderData = {
        customer_name: customerName,
        items: cart.map(item => ({
            item_name: item.name,
            quantity: item.quantity,
            total_price: item.price * item.quantity
        })),
        total_price: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0)
    };

    fetch('./main_orders.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Order placed successfully!');
            cart = [];
            updateCart();
            toggleCart();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}
    </script>
</body>
</html>

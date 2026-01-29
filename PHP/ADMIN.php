<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href=".\" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #2d3436;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            color: #ffffff;
            margin-top: 0;
            font-size: 1.5rem;
        }

        .sidebar a {
            display: block;
            color: #ffffff;
            text-decoration: none;
            margin: 15px 0;
            font-size: 1rem;
            transition: background-color 0.3s, color 0.3s;
        }

        .sidebar a:hover {
            background-color: #37474f;
            color: #ffffff;
            padding-left: 10px;
        }

        .main-content {
            margin-left: 300px;
            padding: 20px;
        }

        .header {
            background-color: #ffffff;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: center; /* Center-aligns title */
            align-items: center;
            position: relative;
        }

        .header h1 {
            margin: 0;
            font-size: 1.5rem;
            color: #333;
        }

        .header .search-bar {
            position: absolute;
            right: 20px; /* Position search bar to the right */
        }

        .header .search-bar input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            width: 300px;
        }

        .container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .form-container {
            margin-bottom: 20px;
        }

        .form-card {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .form-card h3 {
            margin-top: 0;
            font-size: 1.5rem;
            color: #333;
        }

        .form-card label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-card input[type=text], .form-card select {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
        }

        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .btn-danger {
            background-color: #f44336;
        }

        .btn-danger:hover {
            background-color: #da190b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        th {
            background-color: #f4f4f4;
            color: #555;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .action-forms {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Gallery Café</h2>
    <a href="../admin.html">Dashboard</a>
    <a href="./acount_create.php">Users</a>
    <!-- Add more links as needed -->
</div>

<div class="main-content">
    <div class="header">
        <h1>Admin Dashboard</h1>
        <div class="search-bar">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
                <input type="text" name="search" placeholder="Search for food items..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            </form>
        </div>
    </div>

    <div class="container">
        <!-- Form to add new food item -->
        <div class="form-container">
            <div class="form-card">
                <h3>Add New Food Item</h3>
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                    <label for="price">Price:</label>
                    <input type="text" id="price" name="price" required>
                    <label for="cuisine">Cuisine:</label>
                    <select id="cuisine" name="cuisine" required>
                        <option value="" disabled selected>Select Cuisine</option>
                        <option value="Italian">Italian</option>
                        <option value="Chinese">Chinese</option>
                        <option value="Sri Lankan">Sri Lankan</option>
                    </select>
                    <button type="submit" name="add" class="btn">Add</button>
                </form>
            </div>
        </div>

        <!-- Table to display existing foods -->
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Cuisine</th>
                <th>Actions</th>
            </tr>

            <?php
            // Include database configuration
            require_once 'db_config.php';

            // Create connection
            try {
                $conn = getDBConnection();
            } catch (Exception $e) {
                die("Connection failed: " . $e->getMessage());
            }

            // Handle form submissions
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_POST['add'])) {
                    // Add new item
                    $name = $_POST['name'];
                    $price = $_POST['price'];
                    $cuisine = $_POST['cuisine'];
                    $stmt = $conn->prepare("INSERT INTO foods (name, price, cuisine) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $name, $price, $cuisine);
                    $stmt->execute();
                    $stmt->close();
                } elseif (isset($_POST['update'])) {
                    // Update item
                    $id = $_POST['id_to_update'];
                    $updated_name = $_POST['updated_name'];
                    $updated_price = $_POST['updated_price'];
                    $updated_cuisine = $_POST['updated_cuisine'];
                    $stmt = $conn->prepare("UPDATE foods SET name=?, price=?, cuisine=? WHERE id=?");
                    $stmt->bind_param("sssi", $updated_name, $updated_price, $updated_cuisine, $id);
                    $stmt->execute();
                    $stmt->close();
                } elseif (isset($_POST['delete'])) {
                    // Delete item
                    $id = $_POST['id_to_delete'];
                    $stmt = $conn->prepare("DELETE FROM foods WHERE id=?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $stmt->close();
                }
            }

            // Get search query
            $search_query = isset($_GET['search']) ? $_GET['search'] : '';

            // SQL query to retrieve data from the foods table
            $sql = "SELECT id, name, price, cuisine FROM foods WHERE name LIKE '%$search_query%' OR cuisine LIKE '%$search_query%'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row["id"]."</td>
                            <td>".$row["name"]."</td>
                            <td>$".$row["price"]."</td>
                            <td>".$row["cuisine"]."</td>
                            <td class='action-forms'>
                                <!-- Update form -->
                                <div class='form-card'>
                                    <h3>Update Item</h3>
                                    <form action='' method='post'>
                                        <input type='hidden' name='id_to_update' value='".$row["id"]."'>
                                        <label for='updated_name'>Name:</label>
                                        <input type='text' id='updated_name' name='updated_name' required value='".$row["name"]."'>
                                        <label for='updated_price'>Price:</label>
                                        <input type='text' id='updated_price' name='updated_price' required value='".$row["price"]."'>
                                        <label for='updated_cuisine'>Cuisine:</label>
                                        <select id='updated_cuisine' name='updated_cuisine' required>
                                            <option value='Italian'".($row["cuisine"] == 'Italian' ? ' selected' : '').">Italian</option>
                                            <option value='Chinese'".($row["cuisine"] == 'Chinese' ? ' selected' : '').">Chinese</option>
                                            <option value='Sri Lankan'".($row["cuisine"] == 'Sri Lankan' ? ' selected' : '').">Sri Lankan</option>
                                        </select>
                                        <button type='submit' name='update' class='btn'>Update</button>
                                    </form>
                                </div>

                                <!-- Delete form -->
                                <div class='form-card'>
                                    <h3>Delete Item</h3>
                                    <form action='' method='post'>
                                        <input type='hidden' name='id_to_delete' value='".$row["id"]."'>
                                        <button type='submit' name='delete' class='btn btn-danger'>Delete</button>
                                    </form>
                                </div>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>0 results</td></tr>";
            }
            $conn->close();
            ?>

        </table>
    </div>
</div>

</body>
</html>

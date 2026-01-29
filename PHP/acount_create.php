<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
    <link rel="stylesheet" href="../Style/Account_Create.css" />
    <style>
       
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Gallery Café</h2>
    <a href="../admin.html">Dashboard</a>
    <a href="./ADMIN.php">Manage Foods</a>
    
    <!-- Add more links as needed -->
</div>

<div class="main-content">
    <div class="header">
        <h1>Users List</h1>
        <div class="search-bar">
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="get">
                <input type="text" name="search" placeholder="Search for users..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            </form>
        </div>
    </div>

    <div class="container">
        <!-- Form to add new user -->
        <div class="form-container">
            <div class="form-card">
                <h3>Add New User</h3>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    <label for="user_level">User Level:</label>
                    <select id="user_level" name="user_level">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>
                    <button type="submit" name="add_user" class="btn">Add User</button>
                </form>
            </div>
        </div>

        <!-- Table to display users -->
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>User Level</th>
                <th>Action</th>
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

            // Handle add new user action
            if (isset($_POST['add_user'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $user_level = $_POST['user_level'];

                // Hash the password for security
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // SQL query to insert new record into users table (using prepared statement)
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, user_level) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $email, $hashedPassword, $user_level);
                
                if ($stmt->execute()) {
                    echo "<div class='success-msg'>New user added successfully</div>";
                } else {
                    echo "Error: " . $stmt->error;
                }
                $stmt->close();
            }

            // Handle delete user action
            if (isset($_POST['delete_user'])) {
                $id_to_delete = $_POST['id_to_delete'];
                $sql_delete_user = "DELETE FROM users WHERE id = $id_to_delete";

                if ($conn->query($sql_delete_user) === TRUE) {
                    echo "<div class='success-msg'>User deleted successfully</div>";
                } else {
                    echo "Error deleting user: " . $conn->error;
                }
            }

            // Retrieve search query if set
            $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

            // SQL query to retrieve data from the users table with search functionality
            $sql = "SELECT id, name, email, user_level FROM users";
            if ($search) {
                $sql .= " WHERE name LIKE '%$search%' OR email LIKE '%$search%'";
            }
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row["id"]."</td>
                            <td>".$row["name"]."</td>
                            <td>".$row["email"]."</td>
                            <td>".$row["user_level"]."</td>
                            <td>
                                <!-- Delete form -->
                                <form action='' method='post'>
                                    <input type='hidden' name='id_to_delete' value='".$row["id"]."'>
                                    <button type='submit' name='delete_user' class='btn btn-danger'>Delete</button>
                                </form>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No results found</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>
</div>

</body>
</html>

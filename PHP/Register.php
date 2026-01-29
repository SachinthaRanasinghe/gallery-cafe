<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];
    $userLevel = $_POST['user_level'];

    // Basic validation
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match!');</script>";
        echo "<script>window.location.href='register.html';</script>";
        exit();
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Ensure user level is not null
    if (empty($userLevel)) {
        $userLevel = 'user';
    }

    // Include database configuration
    require_once 'db_config.php';
    
    // Create connection
    try {
        $conn = getDBConnection();
    } catch (Exception $e) {
        die("Connection failed: " . $e->getMessage());
    }

    // Prepare SQL statement
    $sql = "INSERT INTO users (name, email, password, user_level) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Check if prepare() failed
    if ($stmt === false) {
        die("Error preparing the SQL statement: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("ssss", $name, $email, $hashedPassword, $userLevel);

    // Execute SQL statement
    if ($stmt->execute() === TRUE) {
        echo "<script>alert('Registration successful!');</script>";
        echo "<script>window.location.href='../Home.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>

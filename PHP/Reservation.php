<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $reservationDateTime = $_POST['reservation-date-time'];
    $partySize = $_POST['party-size'];
    $specialRequests = $_POST['special-requests'];

    // Validate and sanitize inputs (you can add more validation as per your requirements)

    // Include database configuration
    require_once 'db_config.php';
    
    // Create connection
    try {
        $conn = getDBConnection();
    } catch (Exception $e) {
        die("Connection failed: " . $e->getMessage());
    }

    // Prepare SQL statement
    $sql = "INSERT INTO reservations (name, email, phone, reservation_datetime, party_size, special_requests) 
            VALUES ('$name', '$email', '$phone', '$reservationDateTime', '$partySize', '$specialRequests')";

if ($conn->query($sql) === TRUE) {
    // Redirect to the form with a success flag
    header("Location:../Reservation.html?success=1");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

    // Close connection
    $conn->close();
}
?>

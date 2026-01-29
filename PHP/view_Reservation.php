<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JNTU Hyderabad</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../Style/About.css" />
  <!-- Link your main stylesheet or add CSS directly here -->
  <style>
 body {
  font-family: 'Poppins', sans-serif;
  line-height: 1.6;
  background-color: #f8f9fa;
  margin: 0;
  padding: 0;
}

.container {
  width: 100%; /* Set the container to full width */
  margin: 20px 0;
  padding: 20px;
  background-color: #fff;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  border-radius: 8px;
}

.sub-header {
  background-color: #343a40;
  color: #fff;
  padding: 10px 20px;
  text-align: center;
}

.sub-header h1 {
  margin: 0;
  padding: 20px 0;
  font-size: 2.5rem;
}

table {
  width: 100%; /* Make the table full width */
  border-collapse: collapse;
  margin-top: 20px;
}

table th,
table td {
  padding: 15px;
  text-align: center;
  border-bottom: 1px solid #e9ecef;
  word-wrap: break-word; /* Ensure text wraps within cells */
}

table th {
  background-color: #f2f2f2;
  color: #495057;
  font-weight: bold;
  text-transform: uppercase;
}

table tbody tr:nth-child(even) {
  background-color: #f8f9fa;
}

table tbody tr:hover {
  background-color: #e9ecef;
  transition: background-color 0.3s ease;
}

.btn-update,
.btn-cancel,
.btn-confirm {
  padding: 10px 20px;
  cursor: pointer;
  border: none;
  border-radius: 4px;
  transition: background-color 0.3s ease;
  font-weight: bold;
  text-transform: uppercase;
  margin: 5px 0;
  width: 100%;
  display: block;
}

.btn-update {
  background-color: #007bff;
  color: white;
}

.btn-update:hover {
  background-color: #0056b3;
}

.btn-cancel {
  background-color: #dc3545;
  color: white;
}

.btn-cancel:hover {
  background-color: #c82333;
}

.btn-confirm {
  background-color: #28a745;
  color: white;
}

.btn-confirm:hover {
  background-color: #218838;
}

input[type='datetime-local'] {
  padding: 8px;
  border-radius: 4px;
  border: 1px solid #ced4da;
  width: 100%;
  box-sizing: border-box;
}

input[type='datetime-local']:focus {
  outline: none;
  border-color: #80bdff;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

form {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.icons {
  margin-top: 20px;
}

.icons i {
  font-size: 24px;
  margin: 0 10px;
  color: #495057;
  cursor: pointer;
  transition: color 0.3s ease;
}

.icons i:hover {
  color: #007bff;
}

  
  </style>
</head>
<body>
  <!-- Header Section -->
  <section class="sub-header">
    <nav>
      <a style="color: white" href="staff.html">Gallery Café</a>
      <div class="nav-links" id="navLinks">
        <i class="fa fa-times" onclick="hideMenu()"></i>
        <ul>
          <li><a href="../staff.html">HOME</a></li>
        </ul>
      </div>
      <i class="fa fa-bars" onclick="showMenu()"></i>
    </nav>
    <h1>Reservations</h1>
  </section>

  <!-- Reservation Table Section -->
 <!-- Reservation Table Section -->
<div class="container">
    <table>
        <thead>
            <tr>
                <th>Reservation ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Reservation Date</th>
                <th>Party Size</th>
                <th>Special Requests</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Include database configuration
            require_once 'db_config.php';

            // Create connection
            try {
                $conn = getDBConnection();
            } catch (Exception $e) {
                die("Connection failed: " . $e->getMessage());
            }

            // Function to update reservation date and time
            function updateReservationDateTime($conn, $id, $reservationDateTime)
            {
                $sql = "UPDATE reservations SET reservation_datetime='$reservationDateTime' WHERE id=$id";
                if ($conn->query($sql) === TRUE) {
                    return true;
                } else {
                    echo "Error updating record: " . $conn->error;
                    return false;
                }
            }

            // Function to update reservation status to confirmed
            function confirmReservation($conn, $id, $name)
            {
                $confirmedName = $name . "(Confirmed)";
                $sql = "UPDATE reservations SET name='$confirmedName' WHERE id=$id";
                if ($conn->query($sql) === TRUE) {
                    return true;
                } else {
                    echo "Error updating record: " . $conn->error;
                    return false;
                }
            }

            // Function to delete reservation
            function cancelReservation($conn, $id)
            {
                $sql = "DELETE FROM reservations WHERE id=$id";
                if ($conn->query($sql) === TRUE) {
                    return true;
                } else {
                    echo "Error deleting record: " . $conn->error;
                    return false;
                }
            }

            // Check if form is submitted for cancellation, confirmation, or date/time update
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (isset($_POST["cancel"])) {
                    $reservationId = $_POST["cancel"];
                    if (cancelReservation($conn, $reservationId)) {
                        echo "<script>alert('Reservation cancelled successfully!');</script>";
                    }
                }
                if (isset($_POST["confirm"])) {
                    $reservationId = $_POST["confirm"];
                    $name = $_POST["name_$reservationId"];
                    if (confirmReservation($conn, $reservationId, $name)) {
                        echo "<script>alert('Reservation confirmed successfully!');</script>";
                    }
                }
                if (isset($_POST["update"])) {
                    $reservationId = $_POST["update"];
                    $newDateTime = $_POST["reservation_datetime_$reservationId"];
                    if (updateReservationDateTime($conn, $reservationId, $newDateTime)) {
                        echo "<script>alert('Reservation date and time updated successfully!');</script>";
                    }
                }
            }

            // SQL query to fetch all reservations
            $sql = "SELECT * FROM reservations";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                    echo "<td>" . $row["phone"] . "</td>";
                    echo "<td>" . date('Y-m-d H:i:s', strtotime($row["reservation_datetime"])) . "</td>";
                    echo "<td>" . $row["party_size"] . "</td>";
                    echo "<td>" . htmlspecialchars($row["special_requests"]) . "</td>";
                    echo "<td>" . date('Y-m-d H:i:s', strtotime($row["created_at"])) . "</td>";
                    echo "<td>";
                    echo "<form method='post'>";
                    echo "<input type='datetime-local' name='reservation_datetime_" . $row["id"] . "' value='" . date('Y-m-d\TH:i', strtotime($row["reservation_datetime"])) . "' required>";
                    echo "<button type='submit' class='btn-update' name='update' value='" . $row["id"] . "'>Update</button>";
                    echo "<button type='submit' class='btn-cancel' name='cancel' value='" . $row["id"] . "'>Cancel reservation</button>";
                    echo "<button type='submit' class='btn-confirm' name='confirm' value='" . $row["id"] . "'>Confirm reservation</button>";
                    echo "<input type='hidden' name='name_" . $row["id"] . "' value='" . htmlspecialchars($row["name"]) . "'>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9'>No reservations found</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>
</div>

  <!-- Footer -->
  <section class="footer">
    <h4>ABOUT US</h4>
    <p>NAAC A++</p>
    <p>nirf rank 82</p>
    <div class="icons">
      <i class="fa fa-facebook"></i>
      <i class="fa fa-twitter"></i>
      <i class="fa fa-instagram"></i>
      <i class="fa fa-linkedin"></i>
    </div>
    <p>Made with <i class="fa fa-heart-o"></i></p>
  </section>

  <!-- JavaScript for menu toggle -->
  <script>
    var navLinks = document.getElementById("navLinks");
    function showMenu() {
      navLinks.style.right = "0";
    }
    function hideMenu() {
      navLinks.style.right = "-200px";
    }
  </script>
</body>
</html>

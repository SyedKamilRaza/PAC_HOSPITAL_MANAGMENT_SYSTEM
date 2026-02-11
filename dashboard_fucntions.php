<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prms_database";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$rn = $_POST['rn'];
echo $rn;
// Update query
$sql = "UPDATE self SET DATE_OF_LETTER = CURDATE(), LETTER_GENERATED = 1 WHERE SELF_ID = ?";

// Prepare statement
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $rn);

// Execute statement
if ($stmt->execute()) {
    echo "Record updated successfully";
} else {
    echo "Error updating record: " . $conn->error;
}

// Close connection
$stmt->close();
$conn->close();
?>

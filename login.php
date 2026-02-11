<?php
// Database connection
$servername = "localhost";  // Replace with your server details
$username = "root";         // Replace with your database username
$password = "";             // Replace with your database password
$dbname = "prms_database";        // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$user_input = $_POST['username'];
$pass_input = $_POST['password'];

// Fetch the credentials from the database where id = 1
$stmt = $conn->prepare("SELECT username, password FROM user_management WHERE id = 1");
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($stored_username, $stored_password);
$stmt->fetch();

if ($stmt->num_rows > 0) {
    // Check if the fetched username and password match the input
    if ($user_input === $stored_username && $pass_input === $stored_password) {
        // Redirect to the next page
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: index.html");
        exit();
    }
} else {
    echo "User not found.";
}

$stmt->close();
$conn->close();
?>











<?php
// Establish a PDO connection (replace with your actual database credentials)
$host = 'localhost'; // Your database host
$dbname = 'prms_database'; // Your database name
$username = 'root'; // Your database username
$password = ''; // Your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database $dbname :" . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = 'Admin'; // Replace with the actual username
    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // Check if newPassword and confirmPassword are the same
    if ($newPassword === $confirmPassword) {
        // Prepare the SQL statement
        $stmt = $pdo->prepare("UPDATE user_management SET PASSWORD = :newPassword WHERE username = :username AND PASSWORD = :oldPassword");

        // Bind parameters
        $stmt->bindParam(':newPassword', $newPassword);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':oldPassword', $oldPassword);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Password updated successfully.";
        } else {
            echo "Failed to update the password.";
        }
    } else {
        echo "New password and confirm password do not match.";
    }
}
?>

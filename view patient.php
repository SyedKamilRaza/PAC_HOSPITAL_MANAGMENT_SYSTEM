<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prms_database";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection

$fetchedData = null;
$S_NO = null;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fetch_data'])) {
    $prefix = $_POST['prefix'];
    $service_no = $_POST['service_no'];

    // Prepare and bind
    $stmt = $conn->prepare("SELECT * FROM self WHERE PREFIX = ? AND SERVICE_NO = ?");
    $stmt->bind_param("ss", $prefix, $service_no); // 'ss' means two string parameters

    // Execute the query
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $fetchedData = $result->fetch_assoc();
        $S_NO = $fetchedData['SELF_ID'];
    
    } else {
        $message = "Data does not exist. Please check the prefix and service number.";
    }
    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Wittgenstein:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        .header {
            width: 100%;
            height: 100vh;
            position: relative;
            top: 0;
            left: 0;
            right: 0;
            background-image: url(test-tube.jpg);
            background-position: center;
            background-size: cover;
            overflow: hidden;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 93vh;
        }
        .navbar {
    position: absolute;
    top: 0;
    margin: 0;
    left: 0;
    right: 0;
    width: 100%;
    height: 100px;
    background: rgb(9, 12, 23);
    background: linear-gradient(0deg, rgba(9, 12, 23, 1) 15%, rgba(3, 19, 69, 1) 52%);
    color: rgb(255, 255, 255);
    text-align: center;
    align-content: center;
    font-family:  sans-serif;
    font-optical-sizing: auto;
    transition: background 0.5s ease, transform 0.3s ease;
}
.navbar:hover {
    background: linear-gradient(0deg, rgba(3, 19, 69, 1) 15%, rgba(9, 12, 23, 1) 52%);
    transform: scale(1.05); /* Slightly enlarge the navbar */
}
        .container {
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 900px;
            width: 100%;
            margin-top: 60px;
            text-align: center;
            margin-left: 200px;
            overflow-y: auto; /* Enable vertical scroll */
            max-height: 400px; /* Set maximum height for the container */
        }
        h2 {
            text-align: center;
            color: #dddddd;
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"], input[type="submit"] {
            width: calc(18% - 22px);
            padding: 3px;
            margin: 5px 10px;
            border: 2px solid #dddddd;
            border-radius: 4px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: rgb(7, 12, 44);
            color: #ffffff;
            border: none;
            cursor: pointer;
            padding: 7px;
            width: 84px;
            font-size: 15px;
        }
        input[type="submit"]:hover {
            background-color: #007a5c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
            box-shadow: 0 2px 3px rgba(0,0,0,0.1);
            border: 2px solid #006098; /* Border around the entire table */
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #dddddd; /* Borders around individual cells */
        }
        thead tr {
            background-color: #006098;
            color: #ffffff;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #dddddd; /* Border below the header */
        }
        tbody tr {
            border-bottom: 1px solid #dddddd;
        }
        tbody tr:nth-of-type() {
            background-color: #f1f1f1;
           
        }
        tbody tr:last-of-type {
            border-bottom: 2px solid #006098; /* Strong border at the bottom */
        }
        tbody tr:hover {
            background-color: #f3f3f3;
            
        }
        a {
            color: blue;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .message {
            color: red;
            font-size: 18px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="navbar">
            <h1>MANAGE PATIENT</h1>
        </div>
        <div class="container">
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    Prefix: 
    <select name="prefix" required>
        <option value="" selected>Select</option>
        <option value="ARF">ARF</option>
        <option value="ARF/SSD">ARF/SSD</option>
        <option value="NO">NO</option>
        <option value="SA">SA</option>
        <option value="A/NO">A/NO</option>
        <option value="MCT">MCT</option>
        <option value="MCA">MCA</option>
        <option value="AT">AT</option>
        <option value="T">T</option>
        <option value="ET">ET</option>
        <option value="PRT">PRT</option>
        <option value="TFE">TFE</option>
        <option value="CT">CT</option>
        <option value="PA">PA</option>
        <option value="J">J</option>
        <option value="MCE">MCE</option>
        <option value="AMF/JF-17">AMF/JF-17</option>
        <option value="AMF">AMF</option>
        <option value="PE">PE</option>
        <option value="M">M</option>
        <option value="APF/A">APF/A</option>
        <option value="APF/T">APF/T</option>
        <option value="APF/JF-17/A">APF/JF-17/A</option>
        <option value="APF/JF-17/T">APF/JF-17/T</option>
        <option value="HK">HK</option> 
        <option value="APF/JF-17/E">APF/JF-17/E</option>
        <option value="APF/E">APF/E</option>
    </select>
    Service No: <input type="text" name="service_no" required>
    <input type="submit" name="fetch_data" value="Search">
</form>


            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Relation</th>
                        <th>DOB</th>
                        <th></th>
                        <th>Action</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($fetchedData): ?>
                        <tr>
                            <td><?php echo $fetchedData['NAME']; ?></td>
                            <td>Self</td>
                            <td><?php echo $fetchedData['DOB']; ?></td>
                            <td><a href='update_self.php?self_id=<?php echo $fetchedData['SELF_ID']; ?>'>Update</a></td>
                            <td><a href='Delete.php?self_id=<?php echo $fetchedData['SELF_ID']; ?>' onclick="return confirmDeletion();">Delete</a></td>
                            <td><a href='self_view_full_detail.php?self_id=<?php echo $fetchedData['SELF_ID']; ?>'>Detail</a></td>
                        </tr>

                        <?php
                        // Fetch and display relative data
                        $conn = mysqli_connect($servername, $username, $password, $dbname);
                        $sql = "SELECT * FROM relative WHERE FOREIGN_KEY = " . $S_NO;
                        $result = $conn->query($sql);

                        if (!$result) {
                            die("Invalid query: " . $conn->error);
                        }

                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['NAME']}</td>
                                    <td>{$row['RELATION']}</td>
                                    <td>{$row['DOB']}</td>
                                    <td><a href='update_relative.php?relative_id={$row['RELATIVE_ID']}'>Update</a></td>
                                    <td><a href='Delete.php?relative_id={$row['RELATIVE_ID']}' onclick='return confirmDeletion();'>Delete</a></td>
                                    <td><a href='relative_view_full_detail.php?relative_id={$row['RELATIVE_ID']}'>Detail</a></td>
                                  </tr>";
                        }
                        ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="message"><?php echo $message; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="side-nav">
        <div class="user">
            <img src="images/logo-removebg-preview.png" class="user-img">
            <div>
                <h2>PAKISTAN AIR FORCE</h2>
                <p>PAC HOSPITAL KAMRA</p>
            </div>
        </div>
        <ul id="unordered">
            <li><img src="icons8-dashboard-24.png"><a href="dashboard.php"><p>Main Panel</p></a></li>
            <li><img src="add2.png"><a href="add_patient.html"><p>Enroll Patient</p></a></li>
            <li><img src="view.png"><a href="view patient.php"><p>Manage Patient</p></a></li>
            <li><img src="letter.png"><a href="PREPARE_LETTER.php"><p>Letter Issuance</p></a></li>
            <li><img src="icons8-report-50.png"><a href="report.php"><p>Reports</p></a></li>
            <li><img src="logout2.png"><a onclick="logout()"><p>Exit</p></a></li>
        </ul>
    </div>
</div>
</body>
<script type="text/javascript">
function caca() {
    document.getElementsByTagName('p')[3].style.color = 'rgb(206, 82, 38)';
}

function logout() {
    window.open('index.html');
}

function confirmDeletion() {
    return confirm("Are you sure you want to delete this record?");
}
</script>
</html>

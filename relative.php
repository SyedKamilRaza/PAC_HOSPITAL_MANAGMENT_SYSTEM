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

$fetchedData = null;
$S_NO = null;

// Handle the update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_data'])) {
    $S_NO = $_POST['S_NO'];
    $name = $_POST['name'];
    $relation = $_POST['Relation'];
    $dob = $_POST['DOB'];
    $relative_entitilement = $_POST['relative_entitlement'];
    $mob_no = $_POST['mobile'];
    $cnic = $_POST['cnic_no'];
    $special_remarks = $_POST['special_remarks'];

    // Prepare and bind
    $sql = "INSERT INTO relative(FOREIGN_KEY, NAME, RELATION, DOB, REFERRAL_ENTITLEMENT, MOBILE_NO, CNIC, SPECIAL_REMARKS) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $S_NO, $name, $relation, $dob, $relative_entitilement, $mob_no, $cnic, $special_remarks);

    $stmt->execute();

    // Close the statement
    $stmt->close();
}

// Fetch data when the search form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fetch_data'])) {
    $prefix = $_POST['prefix'];
    $service_no = $_POST['service_no'];

    // Prepare and bind
    $stmt = $conn->prepare("SELECT * FROM self WHERE PREFIX = ? AND SERVICE_NO = ?");
    $stmt->bind_param("ss", $prefix, $service_no);

    // Execute the query
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $fetchedData = $result->fetch_assoc();
        $S_NO = $fetchedData['SELF_ID'];
    } else {
        echo "<script>alert('Data do not exists');</script>";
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
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            
        }

        .container {
            width: 117%;
    max-width: 1115px;
    margin: auto;
    padding: 20px;
    background: #fff0;
    border-radius: 8px;
    margin-bottom: 13px;
    margin-left: 86px;
    margin-top: 38px;
              }
        
    
        .navbar{
width:100%;
height: 100px;
background: rgb(9,12,23);
background: linear-gradient(0deg, rgba(9,12,23,1) 15%, rgba(3,19,69,1) 52%); 
color: rgb(255, 255, 255);
text-align: center;
align-content: center;
font-family: "Oswald", sans-serif;
font-optical-sizing: auto;


 }
        h1, h2 {
            text-align: center;
            color: ##f4f4f9;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 20px;
            justify-content: center;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        
        input[type="text"], input[type="tel"], input[type="date"], select {
            padding: 7px;
            margin-bottom: 13px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 87%;
            box-sizing: border-box;
            margin-left: 18px;
            margin-top: 5px;
        }

        input[type="submit"], button[type="submit"] {
            padding: 10px 20px;
            background-color: #020741;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 16px;
            width: auto;
            margin: 0 auto;
            display: block;
        }

        input[type="submit"]:hover, button[type="submit"]:hover {
            background-color: #218838;
        }

        .tables-container {
            display: flex;
    margin-top: -39px;
    align-content: center;
    flex-wrap: nowrap;
    align-items: flex-start;
    flex-direction: row-reverse;
        
        }

        .table1-container, .table2-container {
            width: 48%;
        }
        .table1-container {
            margin-top: 93px;
        }
        .table2-container {

            margin-top: 92px;
            margin-right: 140px;


        }
        .table2-container input{

            width: 150px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
         
        }

        th, td {
            border: 2px solid #ddd;
          
            text-align: center;
            height: 36px;
            
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child() {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .info-label {
            font-weight: bold;
        }

        .info-value {
            font-weight: normal;
            margin-left: 10px;
        }

        .info-container {
            text-align: center;
            margin-bottom: 20px;
            width: 400px;
        }

        .info-container td {
            width: 200px;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .tables-container {
                flex-direction: column;
            }

            .table1-container, .table2-container {
                width: 100%;
                margin-bottom: 15px;
            }

            input[type="submit"], button[type="submit"] {
                width: 100%;
                margin-top: 15px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }

            input[type="submit"], button[type="submit"] {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
</head>
<body onload="caca()">
<div class="navbar">
   <h1> Relative Form</h1>

</div>
<div class="container">

    <!-- <h2>Relative Form</h2>
    <h2>Search for Relative Data</h2> -->
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <table>
        <tr>
            <td><label for="prefix">Prefix</label></td>
            <td>
                <select name="prefix" required>
                    <option value="" disabled selected>Select</option>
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
            </td>
            <td><label for="service_no">Service No</label></td>
<td>
    <input placeholder="0000"
        type="text" 
        name="service_no" 
        id="service_no"
        required
        oninput="restrictToNumbers(this)"
        style="width: 200px;" 
    >
</td>

            <td><input type="submit" name="fetch_data" value="Search"></td>
        </tr>
    </table>
</form>


    <div class="tables-container">
        <div class="table1-container">
            <!-- <h2>Self Details</h2> -->
            <table class="info-container">
                <tr>
                    <th>Name</th>
                    <td><?php echo $fetchedData ? $fetchedData['NAME'] : ''; ?></td>
                </tr>
                <tr>
                    <th>Service No</th>
                    <td><?php echo $fetchedData ? $fetchedData['SERVICE_NO'] : ''; ?></td>
                </tr>
                <tr>
                    <th>Rank</th>
                    <td><?php echo $fetchedData ? $fetchedData['RANK'] : ''; ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><?php echo $fetchedData ? $fetchedData['STATUS'] : ''; ?></td>
                </tr>
                <tr>
                    <th>Unit</th>
                    <td><?php echo $fetchedData ? $fetchedData['UNIT'] : ''; ?></td>
                </tr>
                <tr>
                    <th>Branch/Trade</th>
                    <td><?php echo $fetchedData ? $fetchedData['BRANCH'] : ''; ?></td>
                </tr>
            </table>
        </div>

        <div class="table2-container">
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <table class="table1">
                    <tr>
                        <td><label for="name">Name:</label></td>
                        <td><input style="text-transform: capitalize;"type="text" id="name" name="name" required></td>
                        <td><label for="mobile">Mobile Number</label></td>
<td>
    <input 
        type="tel" 
        id="mobile" 
        name="mobile" 
        
        placeholder="0000-0000000"
        oninput="formatMobile(this)"
        maxlength="12"  >
</td>
                    </tr>
                    <tr>
                        <td><label for="Relation">Relation:</label></td>
                        <td>
                            <select id="Relation" name="Relation"required>
                                <option value=""disabled selected>Select Relation</option>
                                <option value="F/O">F/O</option>
                                <option value="MOTHER">MOTHER</option>
                                <option value="SPOUSE">SPOUSE</option>
                                <option value="S/O">S/O</option>
                                <option value="D/O">D/O</option>
                            </select>
                        </td>
                        <td><label for="cnic_no">CNIC NO</label></td>
<td>
    <input 
        type="text" 
        id="cnic_no" 
        name="cnic_no" 
        
        placeholder="00000-0000000-0"
        oninput="formatCNIC(this)"
        maxlength="15" 
        
    >
</td>
                    </tr>
                    <tr>
                        <td><label for="DOB">DOB</label></td>
                        <td><input type="date" id="DOB" name="DOB"></td>
                        <td><label for="special_remarks">Special Remarks</label></td>
                        <td>
                            <select id="special_remarks" name="special_remarks"required>
                            <option value="" disabled selected>All</option>
                <option value="Null">Null</option>
                <option value="Course Abroad">Course Abroad</option>
                <option value="Disable (Female)">Disable (Female)</option>
                <option value="Disable (Male)">Disable (Male)</option>
                <option value="LPR(Encashment)">LPR(Encashment)</option>
                <option value="On LPR">On LPR</option>
                <option value="Selected for Deputation">Selected for Deputation</option>
                <option value="Serving">Serving</option>
                <option value="Shifted to Higher Formation">Shifted to Higher Formation</option>
                <option value="Shifted to Lower Formation">Shifted to Lower Formation</option>
                <option value="Suspention">Suspention</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="relative_entitlement">Referral Entitlement</label></td>
                        <td>
                            <select id="relative_entitlement" name="relative_entitlement">
                                <option value="Yes">Yes</option>
                                <!-- Add more options as needed -->
                            </select>
                        </td>
                    </tr>
                </table>
                <input type="hidden" name="S_NO" value="<?php echo $S_NO; ?>">
                <button type="submit" name="update_data" value="Insert Data">Submit</button>
            </form>
        </div>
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

<script>
    function logout() {
        localStorage.clear();
        window.location.href = 'index.html';
    }
   
function caca(){
 document.getElementsByTagName('p')[2].style.color='rgb(206, 82, 38)';


}
function restrictToNumbers(input) {
    // Remove any non-numeric characters
    input.value = input.value.replace(/[^0-9]/g, '');
}
function formatCNIC(input) {
    // Remove all non-numeric characters
    let value = input.value.replace(/\D/g, '');

    // Add dashes as necessary
    if (value.length > 5) {
        value = value.slice(0, 5) + '-' + value.slice(5, 12);
    }
    if (value.length > 13) {
        value = value.slice(0, 13) + '-' + value.slice(13, 14);
    }

    input.value = value;
}
function formatMobile(input) {
    // Remove all non-numeric characters
    let value = input.value.replace(/\D/g, '');

    // Add dashes as necessary
    if (value.length > 4) {
        value = value.slice(0, 4) + '-' + value.slice(4, 11);
    }

    input.value = value;
}





</script>

</body>
</html>
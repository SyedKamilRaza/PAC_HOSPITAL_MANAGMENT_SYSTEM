<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prms_database";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    echo "not connected";
} else {
    echo "";
}
$fetchedData = null;
$S_NO = null;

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
        echo "No data found for the given prefix and service number.";
    }

    // Close the statement
    $stmt->close();
}

// Fetch relative data
$relativeData = [];
if ($S_NO) {
    $stmt = $conn->prepare("SELECT * FROM relative WHERE FOREIGN_KEY = ?");
    $stmt->bind_param("i", $S_NO);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $relativeData[] = $row;
    }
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
       /* General Styles */
       label {
    font-weight: bold;
    font-size: 16px;
    margin-left: 2px;
    color:white;
    font-family: Arial, Helvetica, sans-serif;
}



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
   
}

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100vh;
    position: relative;
    top: 0;
    left: 0;
    right: 0;
    background-image: url(test-tube.jpg);
    background-position: center;
    background-size: cover;
   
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
    /* Slightly enlarge the navbar */
}

.main-content {
    margin-left: 25px; /* Adjust according to your side nav width */
    padding: 20px;
}

.search {
    border: none;
    margin-left: 10px;
    width: 80px;
    border-radius: 30px;
    height: 35px;
    color: #fff;
    background: linear-gradient(135deg, #09227b, #0571d1);
    font-weight: bold;
    transition: background-color 0.3s, width 0.3s, border-radius 0.3s;
}

.search:hover {
    background-color: blue;
    width: 80px;
    border-radius: 35px;
}

.container {
    position: absolute;
    top: 9%;
    height: 83vh;
    display: flex;
    flex-direction: column;
    margin-left: 190px;
    background: linear-gradient(45deg, #1353b3d1, #566883); /* Base background color */
    margin-top: 50px;
    width: 1000px;
    border-radius: 12px; /* Rounded corners */
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Subtle shadow for depth */
    padding: 20px; /* Inner spacing */
    border: 4px solid #f9f9f9; /* Light border color */
    /* Cursor indicates draggable */
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.container:hover {
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.4); /* Enhanced shadow on hover */
    transform: translateY(-10px); /* Lift effect on hover */
}


.tables-container {
    display: flex;
    gap: 20px;
}

.self-table{
    flex: 1;
    margin-top: 20px;
    border: 1px solid #ddd;
    padding: 10px;
    background-color: linear-gradient(45deg, #1353b3d1, #566883);
    height: 423px;
    border-radius: 8px; /* Rounded corners for the tables */
    overflow: hidden; /* Ensure content does not overflow */
}
.details-container  {
    flex: 1;
    margin-top: -53px;
    border: 1px solid #ddd;
    padding: 10px;
    background-color: linear-gradient(45deg, #1353b3d1, #566883);
    border-radius: 8px;
    overflow: hidden;
    height: 497px;
}

/* Styles for the table */
table {
    border-collapse: collapse;
    width: 100%; /* Ensure table takes full width of its container */
    margin: 10px 0;
    border: 1px solid #ddd;
    font-size: 16px; /* Normal font size */
}

table th {
    background:linear-gradient(45deg, #1353b3d1, #566883);
    text-align: left;
    border: 1px solid #f9f9f9;
    padding: 8px 12px;
    font-size: 18px;
    color:white;
}

table td {
    border: 1px solid #f9f9f9;
    font-size: 16px;
    width: 74px;
    padding: 5px;
    background: linear-gradient(45deg, #1353b3d1, #566883);
    color:white;
}

table tr:nth-child(even) {
    background-color:#f1f1f1 ;
}
table tr:nth-child(odd) {
    background-color:#f1f1f1 ;
}

table tr:hover {
    background-color:#f9f9f9 ;
}

.details-container h3 {
    margin-top: 0;
}

.details-container form input[type="text"],
.details-container form input[type="date"] {
    width: 90%;
    padding: 6px;
    margin: 4px 0;
    border: 1px solid #ddd;
    font-size: 14px; /* Normal font size for input fields */
}

.details-container form input[type="submit"] {
    background: linear-gradient(135deg, #09227b, #0571d1);
    color: white;
    border: none;
    padding: 12px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    font-weight: bold;
    margin: 4px 2px;
    cursor: pointer;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
}

/* Hover state */
.details-container form input[type="submit"]:hover {
    background: linear-gradient(135deg, #45a049, #4CAF50);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    transform: translateY(-2px);
}

/* Active state */
.details-container form input[type="submit"]:active {
    background: linear-gradient(135deg, #4CAF50, #45a049);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transform: translateY(0);
}
.details-container form input[type="submit"], .details-container form input[type="reset"] {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    margin: 5px;
    cursor: pointer;
    font-size: 16px;
    width: 90px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.submit-button {
    background-color: #4CAF50; /* Green background for submit button */
    color: white;
}

.submit-button:hover {
    background-color: #45a049; /* Darker green on hover */
    transform: scale(1.05); /* Slightly larger on hover */
}

.reset-button {
    background-color: #f44336; /* Red background for reset button */
    color: white;
}

.reset-button:hover {
    background-color: #e53935; /* Darker red on hover */
    transform: scale(1.05); /* Slightly larger on hover */
}
.back-button-container {
    text-align: right;
    margin-bottom: 10px; /* Adjust spacing from table */
}

.back-button {
    display: inline-block;
    padding: 10px 20px;
    background: linear-gradient(135deg, #09227b, #0571d1);
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    margin-right: 350px;
    margin-top: 9px;
    font-size: 16px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.back-button:hover {
    background-color: #0056b3; /* Darker blue on hover */
    transform: scale(1.05); /* Slightly larger on hover */
}
input, select {
    width: 12px;
}
input[type="text"], select {
    width: 80px;
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

/* Style the dropdown container */
.dropdown {
    position: relative;
    display: inline-block;
}

/* Style the button inside the dropdown */
.dropbtn {
    background: linear-gradient(45deg, #5035bf, #000000b3);
    border-radius: 22px;
    color: white; /* White text */
    padding: 10px; /* Some padding */
    font-size: 16px; /* Font size */
    border: none; /* No border */
    cursor: pointer; /* Pointer cursor on hover */
    transition: transform 0.3s ease, background 0.3s ease, box-shadow 0.3s ease;
}

/* Hover effect */
.dropbtn:hover {
    transform: scale(1.1); /* Slightly increase size */
    background: linear-gradient(45deg, #6a5acd, #1a1a1a); /* Change gradient colors */
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); /* Add shadow */
}

/* Active (clicked) effect */
.dropbtn:active {
    transform: scale(0.95); /* Slightly shrink on click */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2); /* Reduce shadow on click */
}


/* Dropdown content (hidden by default) */
.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9; /* White background */
    min-width: 160px; /* Set width */
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); /* Shadow */
    z-index: 1; /* Make sure it stays on top */
    max-height: 200px; /* Set max height */
    overflow-y: auto; /* Add scrollbar if needed */
}

/* Show the dropdown content on click */
.dropdown-content label {
    display: block;
    font-size: small;
    color: black;
    margin-left: 64px;
    padding: 1px 56px;
}

/* Style for the checkboxes inside the dropdown */
.dropdown-content input[type="checkbox"] {
    margin-right: 10px;
    margin-left: -113px;
    margin-top: 13px;
}

/* Show the dropdown on click */
.show {
    display: block;
    margin-left: -38px;
}
/* Change background color of dropdown button when hovered */
.dropdown:hover .dropbtn {
    background-color: #3e8e41; /* Darker green */
}
a {
    text-decoration: none;
    color: black;
}


    </style>
    <script>
        // Function to set selected person's details in the form
        function addToTable(sn, name) {
            document.getElementById('rn').value = '';
            document.getElementById('sn').value = sn;
            document.getElementById('selected_name').innerText = name;
        }

        function addToTable1(rn, name, refferal_entitlement) {
            if (refferal_entitlement === 'Yes') {
                document.getElementById('sn').value = '';
                document.getElementById('rn').value = rn;
                document.getElementById('selected_name').innerText = name;
            } else {
                alert("Letter can't be generated");
            }
        }
    </script>
</head>
<body onload="caca()">
<div class="navbar">
   <h1> Authority Letter</h1>

</div>

    <div class="main-content">
        <div class="container">
            <!-- <h2>Prepare Letter</h2> -->
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="form-inline">
    <label for="prefix">Prefix:</label>
    <select id="prefix" name="prefix" required>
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

    <label for="service_no">Service No:</label>
<input 
    type="text" 
    id="service_no" 
    name="service_no" 
    required 
    placeholder="Service No"
    oninput="restrictToNumbers(this)">

    <input type="submit" name="fetch_data" value="Search" class="search">
</form>

            <div class="tables-container">
                <div class="self-table">
               
                    <table>
                        <tr>
                            <td><b>Rank</b></td>
                            <td><?php echo $fetchedData ? $fetchedData['RANK'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td><b>Status</b></td>
                            <td><?php echo $fetchedData ? $fetchedData['STATUS'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td><b>Name</b></td>
                            <td><?php echo $fetchedData ? $fetchedData['NAME'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td><b>Unit</b></td>
                            <td><?php echo $fetchedData ? $fetchedData['UNIT'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td><b>Branch/Trade</b></td>
                            <td><?php echo $fetchedData ? $fetchedData['BRANCH'] : ''; ?></td>
                        </tr>
                    </table>

                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Relation</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($fetchedData) {
                                    echo "<tr>
                                        <td>{$fetchedData['NAME']}</td>
                                        <td>Self</td>
                                        <td><a href='#' onclick='addToTable1({$fetchedData['SELF_ID']}, \"{$fetchedData['NAME']}\", \"{$fetchedData['REFERRAL_ENTITLEMENT']}\")'>SELECT</a></td>
                                    </tr>";
                                }

                                foreach ($relativeData as $row) {
                                    echo "<tr>
                                        <td>{$row['NAME']}</td>
                                        <td>{$row['RELATION']}</td>
                                        <td><a href='#' onclick='addToTable({$row['RELATIVE_ID']}, \"{$row['NAME']}\")'>SELECT</a></td>
                                    </tr>";
                                }

                                // Add empty rows if less than 5 rows are retrieved
                                $rowCount = count($relativeData) + ($fetchedData ? 1 : 0);
                                for ($i = $rowCount; $i < 5; $i++) {
                                    echo "<tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="back-button-container">
        <a href="dashboard.php" class="back-button">Back</a>
    </div>
                </div>

                <div class="details-container">
                    <!-- <h3>Details</h3> -->
                    <div style="display: flex; align-items: center; justify-content: center; color: black; margin-bottom: 20px;">
                        <h4 style="margin-right: 10px;background:linear-gradient(45deg, #1353b3d1, #566883);color: white;">Name:</h4>
                        <div id="selected_name" style="font-size: 18px;color: white;">
                            <!-- Selected person's name will appear here -->
                        </div>
                    </div>

                    <form method="post" action="select.php"  onsubmit="return validateForm()">
                        <input type="hidden" id="sn" name="sn" value="">
                        <input type="hidden" id="rn" name="rn" value="">
                        <table>
    <tr>
    <th>Refer to (Hospital)</th>
<td>
    <div class="dropdown">
        <button onclick="toggleDropdown()" class="dropbtn">Select Hospitals</button>
        <div id="dropdownContent" class="dropdown-content">
            <label><input type="checkbox" name="refer_to[]" value="AFIC Rawalpindi"> AFIC Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFIO Rawalpindi"> AFIO Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFIRI Rawalpindi"> AFIRI Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFIRM Rawalpindi"> AFIRM Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFIMH Rawalpindi"> AFIMH Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFID Rawalpindi"> AFID Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFIU Rawalpindi"> AFIU Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFIP Rawalpindi"> AFIP Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFBMTC Rawalpindi"> AFBMTC Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="AFIT Rawalpindi"> AFIT Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="PEMH Rawalpindi"> PEMH Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="CMH Rawalpindi"> CMH Rawalpindi</label>
            <label><input type="checkbox" name="refer_to[]" value="CMH Attock"> CMH Attock</label>
            <label><input type="checkbox" name="refer_to[]" value="CMH Kharian"> CMH Kharian</label>
            <label><input type="checkbox" name="refer_to[]" value="CMH Lahore"> CMH Lahore</label>
            <label><input type="checkbox" name="refer_to[]" value="CMH Multan"> CMH Multan</label>
            <label><input type="checkbox" name="refer_to[]" value="PAF Hospital Islamabad"> PAF Hospital Islamabad</label>
        </div>
    </div>
</td>

    </tr>
    <tr>
        <th>Refer for (Purpose)</th>
        <td><input type="text" name="test" style="width: 200px; 
                text-transform: capitalize;"required></td>
    </tr>
    <tr>
        <th>Sign Offr</th>
        <td><input type="text" name="sign_officer" style="width: 200px; 
                text-transform: capitalize;"  required></td>
    </tr>
    <tr>
        <th>Rank of Sign Offr</th>
        <td>
            <select name="rank_sign_authority" style="width: 200px;" required>
                <option value="" disabled selected>Select</option>
                <option value="Flight Lieutenant">Flight Lieutenant</option>
                <option value="Squadron Leader">Squadron Leader</option>
                <option value="Wing Commander">Wing Commander</option>
                <option value="Group Captain">Group Captain</option>
            </select>
        </td>
    </tr>
        <th>Refer Date</th>
        <td><input type="date" name="refer_date" style="width: 189px;    border-radius: 5px;" required></td>
    </tr>
    <tr>
    <th>Refer By (Doctor)</th>
<td>
    <input 
        type="text" 
        name="refer_by" 
        style="
            width: 200px; 
            text-transform: uppercase;" 
        required
    >
</td>
</tr>
</table>


                        <input type="submit" value="Submit" style="margin: left 127px;">
                        <input type="reset" value="Reset" class="reset-button">
                    </form>
                </div>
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
</body>
<script typ="project.js">
function caca(){
 document.getElementsByTagName('p')[4].style.color='rgb(206, 82, 38)';


}
function logout() {
    // Clear local storage to remove session data
    localStorage.clear();
    
    // Redirect to the login page or homepage
    window.location.href = 'index.php';
    
    // Prevent back navigation to the previous page
    history.pushState(null, null, 'index.php');
    window.addEventListener('popstate', function(event) {
        history.pushState(null, null, 'index.php');
    });
}
function restrictToNumbers(input) {
    // Remove any non-numeric characters
    input.value = input.value.replace(/[^0-9]/g, '');
}

function validateForm() {
            var selectedName = document.getElementById('selected_name').innerText;
            if (selectedName === '') {
                alert("Please select a person before submitting the form.");
                return false; // Prevent form submission
            }
            return true; // Allow form submission
        }

        function toggleDropdown() {
    var dropdownContent = document.getElementById("dropdownContent");
    dropdownContent.classList.toggle("show");
}

// Prevent dropdown from closing when clicking inside it
document.getElementById("dropdownContent").addEventListener('click', function(event) {
    event.stopPropagation();
});

// Close the dropdown if the user clicks outside of it
window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}








</script>

</html>
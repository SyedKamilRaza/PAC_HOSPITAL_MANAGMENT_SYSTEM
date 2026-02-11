<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS</title>
    <link rel="stylesheet" href="./dashboard.css">
    <style>
        .navbar {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: rgb(9,12,23);
            background: linear-gradient(0deg, rgba(9,12,23,1) 15%, rgba(3,19,69,1) 52%);
            color: rgb(255, 255, 255);
            text-align: center;
            align-content: center;
            font-family: "Oswald", sans-serif;
            font-optical-sizing: auto;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        #infoTable {
            width: 100%;
    border-collapse: collapse;
    margin: 18px 0;
    font-size: 16px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    overflow: hidden;
    height: -webkit-fill-available;
    background-color: #ffffff;
    transition: all 0.3s ease-in-out;
        }

        #infoTable th, #infoTable td {
            padding: 10px 15px; /* Decreased padding to reduce height */
            border: none;
            transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out;
        }

        #infoTable th, #infoTable td:first-child, 
        #infoTable td:nth-child(3) { /* First column and every third column (labels) */
            font-weight: bold; /* Make labels bold */
            background-color: #f0f4f8;
        }

        #infoTable td:nth-child(odd):not(:first-child) {
            background-color: #ffffff;
        }

        #infoTable td:nth-child(even) {
            background-color: #f7f9fc;
        }

        #infoTable tr:hover {
            background-color: #e2e8f0;
            transform: scale(1.02);
        }

        .print-button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4b6cb7;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out, transform 0.2s ease-in-out;
        }

        .print-button:hover {
            background-color: #182848;
            transform: scale(1.05);
        }

        .print-button:active {
            transform: scale(0.98);
        }
        .container {
            position: absolute;
    top: 14%;
    height: 83vh;
    border-radius: 4%;
    max-width: 115vw;
    margin: 0 auto;
    padding: 21px;
    display: block;
    vertical-align: middle;
    box-sizing: border-box;
    margin-left: 350px;
    backdrop-filter: blur(5px);
    background: rgba(0, 0, 0, .1);
}
    </style>
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password ="";
$dbname ="prms_database";

// Create connection
$conn =mysqli_connect($servername,$username, $password, $dbname);

// Check connection
if ($conn->connect_error){
   die("connection failed:" . $conn->connect_error);           
}

$self_id=$_GET['self_id'];

$sql="select  * from  self  where 	SELF_ID={$self_id}";

$result=$conn->query($sql);

while ($row=$result->fetch_assoc()){
    $name = $row['NAME'];
    $prefix = $row['PREFIX'];
    $service_no = $row['SERVICE_NO'];
    $cnic = $row['CNIC'];
    $gender = $row['GENDER'];
    $rank = $row['RANK'];
    $s_pay_scale = $row['S_PAY_SCALE'];
    $unit = $row['UNIT'];
    $branch = $row['BRANCH'];
    $service_type = $row['SERVICE_TYPE'];
    $status = $row['STATUS'];
    $special_remarks = $row['SPECIAL_REMARKS'];
    $mobile_no = $row['MOBILE_NO'];
    $dob = $row['DOB'];
    $referral_entititlement = $row['REFERRAL_ENTITLEMENT'];
}
?>

<div class="header">
    <div class="container">
        <table id="infoTable">
            <tr>
                <td>Name</td>
                <td><?php echo $name; ?></td>
                <td>Prefix</td>
                <td><?php echo $prefix; ?></td>
            </tr>
            <tr>
                <td>Service No</td>
                <td><?php echo $service_no; ?></td>
                <td>CNIC</td>
                <td><?php echo $cnic; ?></td>
            </tr>
            <tr>
                <td>Gender</td>
                <td><?php echo $gender; ?></td>
                <td>Rank</td>
                <td><?php echo $rank; ?></td>
            </tr>
            <tr>
                <td>Pay Scale</td>
                <td><?php echo $s_pay_scale; ?></td>
                <td>Unit</td>
                <td><?php echo $unit; ?></td>
            </tr>
            <tr>
                <td>Branch</td>
                <td><?php echo $branch; ?></td>
                <td>Service Type</td>
                <td><?php echo $service_type; ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><?php echo $status; ?></td>
                <td>Special Remarks</td>
                <td><?php echo $special_remarks; ?></td>
            </tr>
            <tr>
                <td>Mobile No</td>
                <td><?php echo $mobile_no; ?></td>
                <td>Date of Birth</td>
                <td><?php echo $dob; ?></td>
            </tr>
            <tr>
                <td>Referral Entitlement</td>
                <td><?php echo $referral_entititlement; ?></td>
            </tr>
        </table>
        <!-- <button class="print-button" onclick="printTable()">Print Table</button> -->
    </div>
</div>
<div class="navbar">
            <h1>Self Details</h1>
        </div>
    <div class="side-nav">
        <div class="user">
            <img src="logo-removebg-preview.png" class="user-img">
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



<script>
        function printTable() {
            var printContents = document.getElementById('infoTable').outerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>




</body>
</html>





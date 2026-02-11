<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS</title>
    <link rel="stylesheet" href="./dashboard.css">
    <style>
        .container {
            position: absolute;
    top: 18%;
    height: 52vh;
    max-width: 75vw;
    margin: 10px auto;
    padding: 36px;
    display: block;
    /* vertical-align: middle; */
    box-sizing: border-box;
    border-radius: 4%;
    margin-left: 254px;
    backdrop-filter: blur(5px);
    background: rgba(0, 0, 0, .1);
}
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
            width: 90%;
    border-collapse: collapse;
    margin: 20px 30px;
    font-size: 18px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    border-radius: 15px;
    overflow: hidden;
    background-color: #ffffff;
    transition: all 0.3s ease-in-out;
        }

        #infoTable th, #infoTable td {
            padding: 15px 20px; /* Increased padding */
            border: none;
            transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out;
        }

        #infoTable td:first-child, 
        #infoTable td:nth-child(odd):not(:first-child) { /* First column and every odd column (labels) */
            font-weight: bold; /* Make labels bold */
            background-color: #f0f4f8;
        }

        #infoTable td:nth-child(even) {
            background-color: #f7f9fc;
            color: #333;
        }

        #infoTable tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        #infoTable tr:hover {
            background-color: #e2e8f0;
            transform: scale(1.02);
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
  
$relative_id=$_GET['relative_id'];

$sql="select  * from  relative where RELATIVE_ID={$relative_id}";

$result=$conn->query($sql);

while ($row=$result->fetch_assoc()){
    $name = $row['NAME'];
    $relation = $row['RELATION'];
    $cnic = $row['CNIC'];
    $special_remarks = $row['SPECIAL_REMARKS'];
    $mobile_no = $row['MOBILE_NO'];
    $dob = $row['DOB'];
    $referral_entiitlement = $row['REFERRAL_ENTITLEMENT'];
}
?>

<div class="header">
    <div class="container">
       
        <table id="infoTable">
            <tr>
                <td>Name</td>
                <td><?php echo $name; ?></td>
                <td>CNIC</td>
                <td><?php echo $cnic; ?></td>
            </tr>
            <tr>
                <td>Mobile No</td>
                <td><?php echo $mobile_no; ?></td>
                <td>Date of Birth</td>
                <td><?php echo $dob; ?></td>
            </tr>
            <tr>
                <td>Special Remarks</td>
                <td><?php echo $special_remarks; ?></td>
                <td>Referral Entitlement</td>
                <td><?php echo $referral_entiitlement; ?></td>
            </tr>
        </table>
    </div>
</div>
<div class="navbar">
            <h1>Relative Details</h1>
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






</body>
</html>





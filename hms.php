<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prms_database";

// Check if the form was submitted

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$prefix = $_POST['prefix'];
$service_no = $_POST['service_no'];
$service_type = $_POST['service_type'];
$cnic_no = $_POST['cnic_no'];
$status = $_POST['status'];
$gender = $_POST['gender'];
$special_remarks = $_POST['special_remarks'];
$name = $_POST['name'];
$rank = $_POST['rank'];
$dob = $_POST['dob'];
$s_pay_scale = $_POST['s_pay_scale'];
$referral_entitlement = $_POST['referral_entitlement'];
$unit = $_POST['unit'];
$branch = $_POST['branch'];
$mobile = $_POST['mobile'];

echo $name;
echo $gender;

$sql = "INSERT INTO `self` (`PREFIX`, `SERVICE_NO`, `CNIC`, `GENDER`, `NAME`, `RANK`, `S_PAY_SCALE`, `UNIT`, `BRANCH`, `SERVICE_TYPE`, `STATUS`, `SPECIAL_REMARKS`, `MOBILE_NO`, `DOB`, `REFERRAL_ENTITLEMENT`) 
        VALUES ('$prefix', '$service_no', '$cnic_no', '$gender', '$name', '$rank', '$s_pay_scale', '$unit', '$branch', '$service_type', '$status', '$special_remarks', '$mobile', '$dob', '$referral_entitlement')";

$conn->query($sql);
?>
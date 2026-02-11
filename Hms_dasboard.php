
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
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_data'])) {
// Get form data
$prefix = $_POST['prefix'];
$service_no = $_POST['service_no'];
$service_type = $_POST['service_type'];
$cnic_no = $_POST['cnic_no'];
$status = $_POST['status'];
$special_remarks = $_POST['special_remarks'];
$name = $_POST['name'];
$rank = $_POST['rank'];
$dob = $_POST['dob'];
$s_pay_scale = $_POST['s_pay_scale'];
$referral_entitlement = $_POST['referral_entitlement'];
$unit = $_POST['unit'];
$branch = $_POST['branch'];
$mobile = $_POST['mobile'];
$sql = "SELECT * FROM self WHERE PREFIX= ? AND SERVICE_NO = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $prefix, $service_no);
$stmt->execute();
$result = $stmt->get_result();
$show="";
if ($result->num_rows > 0) {
     $show="This Prefix and Service Number already exist.";
} 
else{
$sql = "INSERT INTO self (PREFIX, SERVICE_NO, CNIC, NAME, RANK, S_PAY_SCALE, UNIT, BRANCH, SERVICE_TYPE, STATUS, SPECIAL_REMARKS, MOBILE_NO, DOB, REFERRAL_ENTITLEMENT) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";


$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssssssssssss",  // 13 's' for VARCHAR fields, 1 's' for DATE field
    $prefix,
    $service_no,
    $cnic_no,
    $name,
    $rank,
    $s_pay_scale,
    $unit,
    $branch,
    $service_type,
    $status,
    $special_remarks,
    $mobile,
    $dob,  // DATE field as a string in YYYY-MM-DD format
    $referral_entitlement
);

if ($stmt->execute()) {
   $show="Data Submitted";
} else {
    $show="Date is not Submitted";
}
}
$stmt->close();
}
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Oswald:wght@200..700&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Wittgenstein:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
</head>
<body onload="caca()">
 <div class="header">
<style>
    .header {
    width: 100%;
    height: 100vh;
    position: relative;
    top: 0;
    left: 0;
    right: 0;
    /* background-image: url(test-tube.jpg); */
    background-position: center;
    background-size: cover;
    overflow: hidden;
}
 .navbar {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    height: 100px;
    background: linear-gradient(0deg, rgba(10, 14, 26, 1) 0%, rgb(10 21 89) 62%);
    color: rgb(255, 255, 255);
    text-align: center;
    align-content: center;
    font-family: "Roboto", sans-serif;
    font-weight: 100;
    font-style: normal;
    transition: background 0.5s ease, transform 0.3s ease;
 }

 .navbar:hover {
    background: linear-gradient(0deg, rgba(3, 19, 69, 1) 15%, rgba(9, 12, 23, 1) 52%);
    transform: scale(1.05); /* Slightly enlarge the navbar */
 }
 .container {
    position: absolute;
    top: 22%;
    height: 100vh;
    max-width: 80vw;
    margin: 0 auto;
    padding: 20px;
    display: block;
    box-sizing: border-box;
    margin-left: 155px;
    backdrop-filter: blur(5px);
    background: linear-gradient(45deg, #1353b3d1, #566883);
    
    /* Added Styles */
    border-radius: 10px; /* Adds rounded corners */
    box-shadow: 0 4px 15px rgba(0, 0, 0); /* Adds a soft shadow for depth */
    border: 4px solid rgb(243 240 241); /* Adds a subtle border for refinement */
    color: #fff; /* Ensures that the text color contrasts well with the background */
    transition: box-shadow 0.3s ease, transform 0.3s ease; /* Smooth transition for shadow and hover effect */
}

.container:hover {
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); /* Darker and larger shadow on hover */
    transform: translateY(-5px); /* Slight lift effect on hover */
}

  .submit_button {
    display: inline-block;
    font-size: 15px;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    width: 80px;
    height: 30px;
    color: #fff;
    background: #1bd905;
    border: none;
    border-radius: 24px;
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease 0s;
    cursor: pointer;
    font-family: sans-serif;
}
.submit-button {
    display: inline-block;
    font-size: 15px;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    width: 80px;
    height: 30px;
    color: #fff;
    background: linear-gradient(45deg, #c10a0a, #b90606);
    border: none;
    border-radius: 24px;
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease 0s;
    cursor: pointer;
    font-family: sans-serif;
}
.submit-button:hover {
    background: linear-gradient(45deg, #010701, #000000);
    box-shadow: 0 15px 20px rgba(0, 0, 0, 0.3);
    transform: translateY(-2px);
}

.submit-button:active {
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
    transform: translateY(2px);

}
.submit_button:hover {
    background: linear-gradient(45deg, #0ed90e, #0ed90e);

    box-shadow: 0 15px 20px rgba(0, 0, 0, 0.3);
    transform: translateY(-2px);
}

.submit_button:active {
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
    transform: translateY(2px);

}

form {
    width: 100%;
    margin-top: 25px;
}
td {
    padding: 4px;
    border: 1px solid #ccc;
    border: none;
}
input[type="text"], select {
    width: 229px;
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}
.container h2 {
    text-align: center;
    font-weight: bold;
    font-size: 35px;
    margin-top: -67px;
    color: #00ff00;
}

</style>
<div class="navbar">
   <h1> Patient Registration</h1>

</div>
<br>
<br>
<br><br>
<br>
<div class="container">
    <!-- <h2>Patient Registration</h2> -->
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
<table>
    <tr>
        <td>
            <span style="margin-right: 37px;"><label for="prefix">Prefix</label></span>
            <span>
                <select id="prefix" name="prefix" style="width: 120px; no-repeat right center; padding-right: 20px;" required>
                    
                    <option value="">Select</option>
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
            <option value="FDD">FDD</option>


                </select>
            </span>
        </td>
        <td>
            <span style="margin-left: -75px;"><label for="service_no">Service No</label></span>
            <span style="margin-left: 39px;">
                <input placeholder="1234" type="text" id="service_no" name="service_no" required 
                       style="width: 106px;" 
                       oninput="restrictToNumbers(this)"
                       pattern="[0-9]+" 
                       title="Please enter only numbers for the Service No.">
            </span>
        </td>
    </tr>
    <tr>
        <td><label for="rank">Rank</label></td>
        <td>
            <select id="rank" name="rank" required>
                <option value="" disabled selected>Select Rank </option>
                <option value="Abdar">Abdar</option>
                        <option value="Accountant Assistant">Accountant Assistant</option>
    <option value="Accountant Auditor">Accountant Auditor</option>
    <option value="AD AN (Retd)">AD AN (Retd)</option>
    <option value="AFM Rubber Technologist">AFM Rubber Technologist</option>
    <option value="Asst Agronomist">Asst Agronomist</option>
    <option value="Asst Architect">Asst Architect</option>
    <option value="Asst Engineer (B & R)">Asst Engineer (B & R)</option>
    <option value="Asst Executive Eng (E & M)">Asst Executive Eng (E & M)</option>
    <option value="Asst Executive Eng (Civil)">Asst Executive Eng (Civil)</option>
    <option value="Asst Mech Eng">Asst Mech Eng</option>
    <option value="Asst Prof">Asst Prof</option>
    <option value="Asst Stores Officer">Asst Stores Officer</option>
    <option value="Asst Traffic Officer">Asst Traffic Officer</option>
    <option value="Asst Works Manager">Asst Works Manager</option>
    <option value="Audit Officer">Audit Officer</option>
    <option value="AVO">AVO</option>
    <option value="Baker">Baker</option>
    <option value="Barber (F.P.)">Barber (F.P.)</option>
    <option value="Boarding Officer">Boarding Officer</option>
    <option value="Carpenter">Carpenter</option>
    <option value="Carpenter I">Carpenter I</option>
    <option value="Carpenter II">Carpenter II</option>
    <option value="Carpenter III">Carpenter III</option>
    <option value="Catering Officer">Catering Officer</option>
    <option value="Chemist">Chemist</option>
    <option value="Chowkidar">Chowkidar</option>
    <option value="Civilian Med Officer">Civilian Med Officer</option>
    <option value="C & A">C & A</option>
    <option value="D.A.">D.A.</option>
    <option value="D.A. K">D.A. K</option>
    <option value="D.C.A.">D.C.A.</option>
    <option value="D.S.K.">D.S.K.</option>
    <option value="Data Entry Operator">Data Entry Operator</option>
    <option value="Dredger Driver">Dredger Driver</option>
    <option value="Daffadar">Daffadar</option>
    <option value="Daftary">Daftary</option>
    <option value="Deputy Director">Deputy Director</option>
    <option value="Dictation Clerk">Dictation Clerk</option>
    <option value="Director">Director</option>
    <option value="Dock Superintendent">Dock Superintendent</option>
    <option value="Draughtsman">Draughtsman</option>
    <option value="Dredger Driver">Dredger Driver</option>
    <option value="EIA">EIA</option>
    <option value="Electrician">Electrician</option>
    <option value="Engine Driver I">Engine Driver I</option>
    <option value="Engine Driver II">Engine Driver II</option>
    <option value="Engine Driver III">Engine Driver III</option>
    <option value="Exemption Clerk">Exemption Clerk</option>
    <option value="Examiner">Examiner</option>
    <option value="Executive Officer">Executive Officer</option>
    <option value="Farash">Farash</option>
    <option value="Fire Assistant">Fire Assistant</option>
    <option value="Fire Fighting Supr.">Fire Fighting Supr.</option>
    <option value="Fire Officer">Fire Officer</option>
    <option value="Fire Supervisor">Fire Supervisor</option>
    <option value="Fireman">Fireman</option>
    <option value="Foreman">Foreman</option>
    <option value="Foreman (Tech)">Foreman (Tech)</option>
    <option value="Foreman (Misc)">Foreman (Misc)</option>
    <option value="Forman (Tech)">Forman (Tech)</option>
    <option value="Free Supplier">Free Supplier</option>
    <option value="Froment (Tech)">Froment (Tech)</option>
    <option value="FTO">FTO</option>
    <option value="G-II (Civ)">G-II (Civ)</option>
    <option value="G-III (Civ)">G-III (Civ)</option>
    <option value="Generator Operator">Generator Operator</option>
    <option value="Gun Fitter">Gun Fitter</option>
    <option value="Head Clerk">Head Clerk</option>
    <option value="Head Coach">Head Coach</option>
    <option value="Head Cook">Head Cook</option>
    <option value="Head Master (Appts)">Head Master (Appts)</option>
    <option value="Head Typist">Head Typist</option>
    <option value="Head Warder (W)">Head Warder (W)</option>
    <option value="High Skilled I">High Skilled I</option>
    <option value="High Skilled II">High Skilled II</option>
    <option value="Horticulturist">Horticulturist</option>
    <option value="HSW">HSW</option>
    <option value="Instrument Repairer">Instrument Repairer</option>
    <option value="J F Med Asst">J F Med Asst</option>
    <option value="JF Med Asst">JF Med Asst</option>
    <option value="Junior Auditor">Junior Auditor</option>
    <option value="Junior Clerk">Junior Clerk</option>
    <option value="Junior Engineer">Junior Engineer</option>
    <option value="Junior Inspector">Junior Inspector</option>
    <option value="Junior Stores Officer">Junior Stores Officer</option>
    <option value="Junior Surveyor">Junior Surveyor</option>
    <option value="Laboratory Attendant">Laboratory Attendant</option>
    <option value="Laboratory Assistant">Laboratory Assistant</option>
    <option value="LAM">LAM</option>
    <option value="Laskar">Laskar</option>
    <option value="Lascar (Store)">Lascar (Store)</option>
    <option value="Lascar Cleaner">Lascar Cleaner</option>
    <option value="Lascar Fire">Lascar Fire</option>
    <option value="Lascar Fire I">Lascar Fire I</option>
    <option value="Lascar Fire II">Lascar Fire II</option>
    <option value="Lascar Fire III">Lascar Fire III</option>
    <option value="LDC">LDC</option>
    <option value="Library Assistant">Library Assistant</option>
    <option value="Library Asstt">Library Asstt</option>
    <option value="Locs Man">Locs Man</option>
    <option value="Locsman">Locsman</option>
    <option value="Loco Cleaner">Loco Cleaner</option>
    <option value="Loco Fireman">Loco Fireman</option>
    <option value="Lower Division Clerk">Lower Division Clerk</option>
    <option value="Mach (Civil)">Mach (Civil)</option>
    <option value="Mach (MT)">Mach (MT)</option>
    <option value="Machinist">Machinist</option>
    <option value="Machinist Helper">Machinist Helper</option>
    <option value="Male Cleaner">Male Cleaner</option>
    <option value="Manager (Civil)">Manager (Civil)</option>
    <option value="Managing Director">Managing Director</option>
    <option value="Mason">Mason</option>
    <option value="Mate">Mate</option>
    <option value="Matron">Matron</option>
    <option value="MCO (Retd)">MCO (Retd)</option>
    <option value="Mech Engineer">Mech Engineer</option>
    <option value="Mech Fitter">Mech Fitter</option>
    <option value="Mechanic">Mechanic</option>
    <option value="Medical Officer">Medical Officer</option>
    <option value="Midwife">Midwife</option>
    <option value="MT Cleaner">MT Cleaner</option>
    <option value="MT Driver">MT Driver</option>
    <option value="MT Driver Special">MT Driver Special</option>
    <option value="MT Driver III">MT Driver III</option>
    <option value="MT Greaser">MT Greaser</option>
    <option value="MTD">MTD</option>
    <option value="Naib Subedar">Naib Subedar</option>
    <option value="Naval Assistant">Naval Assistant</option>
    <option value="Naval Auxiliary Nurse">Naval Auxiliary Nurse</option>
    <option value="Night Watchman">Night Watchman</option>
    <option value="Nursing Assistant">Nursing Assistant</option>
    <option value="Nursing Sister">Nursing Sister</option>
    <option value="Office Assistant">Office Assistant</option>
    <option value="Office Superintendent">Office Superintendent</option>
    <option value="Officer Incharge">Officer Incharge</option>
    <option value="Overseer">Overseer</option>
    <option value="Pesh Imam">Pesh Imam</option>
    <option value="Pharmacist">Pharmacist</option>
    <option value="Physiotherapist">Physiotherapist</option>
    <option value="Pilot">Pilot</option>
    <option value="Plumber">Plumber</option>
    <option value="PM Electrician">PM Electrician</option>
    <option value="Police Constable">Police Constable</option>
    <option value="Private Secretary">Private Secretary</option>
    <option value="Project Manager">Project Manager</option>
    <option value="Psychologist">Psychologist</option>
    <option value="Radiographer">Radiographer</option>
    <option value="Record Keeper">Record Keeper</option>
    <option value="Research Assistant">Research Assistant</option>
    <option value="Revenue Clerk">Revenue Clerk</option>
    <option value="Security Assistant">Security Assistant</option>
    <option value="Security Guard">Security Guard</option>
    <option value="Security Officer">Security Officer</option>
    <option value="Sepoy">Sepoy</option>
    <option value="Skilled-I">Skilled-I</option>
    <option value="Skilled-II">Skilled-II</option>
    <option value="Skilled-III">Skilled-III</option>
    <option value="Supervisor MT">Supervisor MT</option>
    <option value="Surgeon">Surgeon</option>
    <option value="Surveyor">Surveyor</option>
    <option value="Sweeper">Sweeper</option>
    <option value="Swimming Master">Swimming Master</option>
    <option value="Swimming Supt">Swimming Supt</option>
    <option value="T A">T A</option>
    <option value="Tailor">Tailor</option>
    <option value="Tailor I">Tailor I</option>
    <option value="Tailor II">Tailor II</option>
    <option value="Technical Assistant">Technical Assistant</option>
    <option value="Technical Assistant (Photo)">Technical Assistant (Photo)</option>
    <option value="Technical Assistant (Misc)">Technical Assistant (Misc)</option>
    <option value="Telephone Operator">Telephone Operator</option>
    <option value="Telephone Supervisor">Telephone Supervisor</option>
    <option value="Tennis Coach">Tennis Coach</option>
    <option value="Tennis Marker">Tennis Marker</option>
    <option value="Tracer">Tracer</option>
    <option value="Upper Division Clerk">Upper Division Clerk</option>
    <option value="UDC">UDC</option>
    <option value="Waiter">Waiter</option>
    <option value="Washer Man">Washer Man</option>
    <option value="Watch Man">Watch Man</option>
    <option value="Water Carrier">Water Carrier</option>
    <option value="Welder">Welder</option>
    <option value="Wireless Operator">Wireless Operator</option>
    <option value="Works Manager">Works Manager</option>
                <!-- Add more options as needed -->
            </select>
        </td>
        <td><label for="name">Name</label></td>
        <td>
            <input type="text" id="name" name="name" required 
                   value=""
                   oninput="capitalizeName(this)"
                   placeholder="Enter Name">
        </td>
    </tr>
    <tr>
        <td><label for="branch">Branch/Trade</label></td>
        <td>
            <select id="branch" name="branch">
                <option value="" disabled selected>Select Branch/Trade </option>
                <option value="ARF">ARF</option>
                <option value="MRF">MRF</option>
                <option value="APF">APF</option>
                <option value="PAF BASE MINHAS">PAF BASE MINHAS</option>
                <!-- Add more options as needed -->
            </select>
        </td>
        <td><label for="unit">Unit</label></td>
        <td>
        <select id="unit" name="unit" required>
            <option value="" disabled selected>Select Unit</option>
            <option value="ARF">ARF</option>
            <option value="123 Supply ARF">123 Supply ARF</option>
            <option value="Member Finance Division">Member Finance Division</option>
            <option value="LAO (DP) ARF">LAO (DP) ARF</option>
            <option value="GE (DP) ARF">GE (DP) ARF</option>
            <option value="CMES (DP) ARF">CMES (DP) ARF</option>
            <option value="GE (DP) Const ARF">GE (DP) Const ARF</option>
            <option value="MRF">MRF</option>
            <option value="GE (DP) MRF">GE (DP) MRF</option>
            <option value="AMF/JF-17">AMF/JF-17</option>
            <option value="AMF">AMF</option>
            <option value="3 DSF Bn AMF">3 DSF Bn AMF</option>
            <option value="GE (DP) AMF">GE (DP) AMF</option>
            <option value="AMF (C-VILLAGE)">AMF (C-VILLAGE)</option>
            <option value="APF">APF</option>
            <option value="APF/JF-17">APF/JF-17</option>
            <option value="GE (DP) APF (S&A)">GE (DP) APF (S&A)</option>
            <option value="Hospital">Hospital</option>
            <option value="ARF (SMO)">ARF (SMO)</option>
            <option value="APF (SMO)">APF (SMO)</option>
            <option value="MRF (SMO)">MRF (SMO)</option>
            <option value="AMF (SMO)">AMF (SMO)</option>
            <option value="GE (DP) APF/JF-17">GE (DP) APF/JF-17</option>
        </select>
        </td>
    </tr>
    <tr>
        <td><label for="s_pay_scale">Pay Scale</label></td>
        <td>
            <select id="s_pay_scale" name="s_pay_scale" required>
                <option value="" disabled selected>Pay Scale</option>
                <option value="1-16">1-16</option>
                <option value="17-18">17-18</option>
                <option value="19-22">19-22</option>
                <!-- Add more options as needed -->
            </select>
        </td>
        <td><label for="service_type">Service Type</label></td>
        <td>
            <select id="service_type" name="service_type" required>
                <option value="" disabled selected>Select</option>
                <option value="Permanet">Permanet</option>
                <option value="Contract">Contract</option>
            </select>
        </td>
    </tr>
    <tr>
        <td><label for="status">Status</label></td>
        <td>
            <select id="status" name="status" required>
                <option value="" disabled selected>Select</option>
                <option value="Serving" selected>Serving</option>
                <option value="Retired">Retired</option>
            </select>
        </td>
        <td><label for="mobile">Mobile No</label></td>
<td>
    <input type="tel" id="mobile" name="mobile" placeholder="Number"
           pattern="03[0-9]{2}-[0-9]{7}" 
           title="Please enter a valid mobile number (e.g., 0300-1234567)" 
           oninput="formatMobile(this)" 
           maxlength="12"
           style="
               width: 229px; 
               padding: 5px; 
               font-size: 15px; 
               border-radius: 4px; /* Rounded corners */
               border: 1px solid #ccc; /* Light gray border */
               box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Subtle shadow */
               transition: all 0.3s ease;
               box-sizing: border-box; /* Include padding and border in element's total width and height */
           ">
</td>

    </tr>
    <tr>
        <td><label for="cnic_no">CNIC No</label></td>
        <td>
            <input type="text" id="cnic_no" name="cnic_no" 
                   pattern="\d{5}-\d{7}-\d{1}" 
                   title="Please enter a valid CNIC number in the format 12345-1234567-1"  
                   placeholder="12345-1234567-1"
                   oninput="formatCNIC(this)" 
                   maxlength="15">
        </td>
        <td><label for="dob">Date of Brith</label></td>
    <td>
        <input type="date" id="dob" name="dob"  
               style="
                   width: 202px;
                   padding: 3px 12px;
                   font-size: 16px;
                   transition: all 0.3s ease;
               " 
               onfocus="this.style.boxShadow='0 0 5px #3c8dbc'; this.style.borderColor='#3c8dbc';" 
               onblur="this.style.boxShadow='inset 0 1px 3px rgba(0,0,0,0.12), 0 1px 8px rgba(0,0,0,0.08)'; this.style.borderColor='#3c8dbc';">
    </td>
    </tr>
    <tr>
        <td><label for="referral_entitlement">Referral Entitlement</label></td>
        <td>
            <select id="referral_entitlement" name="referral_entitlement" required>
                <option value="" disabled selected>Select</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
        </td>
        <td><label for="special_remarks">Remarks</label></td>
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
</table>
        <div id="but">

        <button   class="submit_button" name="update_data" value="Insert Data" type="submit">Save</button>
        <button  class="submit-button" ><a  style="color:white" href="add_patient.html">Cancel</a></button>
    </div>
    </form>
    <script>
        // Display the alert with the PHP message
        alert("<?php echo $show; ?>");
    </script>
           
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


<script>
    window.onload = function() {
        // Set the current date in the input field
        const dateInput = document.getElementById("inputDate");
        const today = new Date().toISOString().substr(0, 10);
        dateInput.value = today;

        // Set up the form submission event listener
        const form = document.getElementById("dateForm");
        form.addEventListener("submit", function(event) {
            // event.preventDefault();
            autoFillDate();
        });
    };

    function autoFillDate() {
        const dateInput = document.getElementById("inputDate").value;
        const dateOutput = document.getElementById("dateOutput");

        if (dateInput) {
            const date = new Date(dateInput);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            dateOutput.innerHTML = `Date: ${date.toLocaleDateString(undefined, options)}`;
        } else {
            dateOutput.innerHTML = "Date: Not provided";
        }
    }



    function logout() {
            localStorage.clear();
            window.location.href = 'index.html';
        }


        const h1Element = document.querySelector('h2');

// Check the inner text of the <h1> element
if (h1Element) {
    if (h1Element.innerText === 'This prefix and service number already exist.') {
        // Change the color to red
        h1Element.style.color = 'red';
    } else if (h1Element.innerText === 'data has been submitted') {
        // Change the color to green
        h1Element.style.color = 'green';
    }
}  
function validateCNIC(input) {
    const cnicPattern = /^\d{5}-\d{7}-\d{1}$/;
    if (!cnicPattern.test(input.value)) {
        input.setCustomValidity("Please enter a valid CNIC number in the format 12345-1234567-1.");
    } else {
        input.setCustomValidity(""); // Reset the validation message
    }
}
function formatCNIC(input) {
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

    // Format the value with hyphens
    if (value.length <= 5) {
        input.value = value;
    } else if (value.length <= 12) {
        input.value = value.slice(0, 5) + '-' + value.slice(5);
    } else {
        input.value = value.slice(0, 5) + '-' + value.slice(5, 12) + '-' + value.slice(12, 13);
    }
}
function formatMobile(input) {
    let value = input.value.replace(/\D/g, ''); // Remove non-digit characters
    
    // Format the value with hyphens
    if (value.length <= 4) {
        input.value = value;
    } else {
        input.value = value.slice(0, 4) + '-' + value.slice(4, 11); // Ensures format 0300-1234567
    }
}
function capitalizeName(input) {
    let value = input.value;
    
    // Capitalize first letter of each word
    input.value = value
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
        .join(' ');
}
function restrictToNumbers(input) {
    // Remove any non-numeric characters
    input.value = input.value.replace(/[^0-9]/g, '');
}



   
    

</script>



</body>
<script ty="caca()">
function caca(){
    document.getElementsByTagName('p')[2].style.color='rgb(206, 82, 38)';
   
   
   }
   function logout(){
window.open('index.html');

}
</script>
</html>
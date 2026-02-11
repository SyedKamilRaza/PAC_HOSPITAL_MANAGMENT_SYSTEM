<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prms_database";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

$rows = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    
    $NAME = $_POST['name'] ?? '';
    $CNIC = $_POST['cnic_no'] ?? '';
    $prefix = $_POST['prefix'] ?? '';
    $service_type = $_POST['service-type'] ?? '';
    $rank = $_POST['rank'] ?? '';
    $status = $_POST['status'] ?? '';
    $unit = $_POST['unit'] ?? '';
    $branch = $_POST['branch'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    $mobile_no = $_POST['mobile-no'] ?? '';
    $pay_scale = $_POST['pay-scale'] ?? '';
    $refer_to = $_POST['refer-to'] ?? '';
    $refer_for = $_POST['refer-for'] ?? '';
    $refer_date = $_POST['refer-date'] ?? '';
    $refer_by = $_POST['refer-by'] ?? '';
    $letter_to = $_POST['letter-to'] ?? '';
    $letter_from = $_POST['letter-from'] ?? '';
    $date_from = $_POST['date-from'] ?? '';
    $date_to = $_POST['date-to'] ?? '';

    // Check if any condition is provided
    $has_conditions = !empty($NAME) || !empty($CNIC) || !empty($prefix) || !empty($service_type) ||
                      !empty($rank) || !empty($status) || !empty($unit) || !empty($branch) ||
                      !empty($remarks) || !empty($mobile_no) || !empty($pay_scale) ||
                      !empty($refer_to) || !empty($refer_for) || !empty($refer_by) ||
                      !empty($refer_date) ||
                      (!empty($date_from) && !empty($date_to)) ||
                      (!empty($letter_from) && !empty($letter_to));

    if ($has_conditions) {
        // Construct the SQL query
        if (!empty($letter_from) && !empty($letter_to)) {
            // Apply yearly_id range filter only
            $sql = "SELECT * FROM yourmaintable WHERE yearly_id BETWEEN '$letter_from' AND '$letter_to'";
        } elseif (!empty($date_from) && !empty($date_to)) {
            // Apply date range filter only
            $sql = "SELECT * FROM yourmaintable WHERE REFER_DATE BETWEEN '$date_from' AND '$date_to'";
        } else {
            // Apply other filters if neither date nor yearly_id range is provided
            $sql = "SELECT * FROM yourmaintable WHERE 1=1";
            if (!empty($NAME)) $sql .= " AND NAME = '$NAME'";
            if (!empty($CNIC)) $sql .= " AND CNIC_NO = '$CNIC'";
            if (!empty($prefix)) $sql .= " AND PREFIX = '$prefix'";
            if (!empty($service_type)) $sql .= " AND SERVICE_TYPE = '$service_type'";
            if (!empty($rank)) $sql .= " AND RANK = '$rank'";
            if (!empty($status)) $sql .= " AND STATUS = '$status'";
            if (!empty($unit)) $sql .= " AND UNIT = '$unit'";
            if (!empty($branch)) $sql .= " AND BRANCH = '$branch'";
            if (!empty($remarks)) $sql .= " AND REMARKS = '$remarks'";
            if (!empty($mobile_no)) $sql .= " AND PHONE_NUMBER = '$mobile_no'";
            if (!empty($pay_scale)) $sql .= " AND PAY_SCALE = '$pay_scale'";
            if (!empty($refer_to)) $sql .= " AND REFER_TO = '$refer_to'";
            if (!empty($refer_for)) $sql .= " AND REFER_FOR = '$refer_for'";
            if (!empty($refer_by)) $sql .= " AND REFER_BY = '$refer_by'";
            if (!empty($refer_date)) $sql .= " AND REFER_DATE = '$refer_date'";
        }

        // Execute the query
        $result = mysqli_query($conn, $sql);

        // Fetch data and store it in an array for displaying in the table
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
                $status = $row['STATUS'];
              
                $PREFIX = $row['PREFIX'];
                $display_prefix = $PREFIX; // Use this variable for display purposes

                if ($status === "Retired") {
                    $display_prefix = "EX-$PREFIX"; // Only use this for display
                }
        
                
            }
        }
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./dashboard.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>Document</title>
    <style>
        /* Existing styles */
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
        }

        body {
            background-color: #D3D3D3;
            overflow: hidden;
        }

        .box1 {
            width: 1243px;
            height: 177px;
            background:  linear-gradient(45deg, #1353b3d1, #566883);
            border: 2px solid #000000;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            font-family: "Roboto", sans-serif;
            font-size: 21px;
            color: #000;
            margin-left: 71px;
            margin-top: 100px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .form-group label {
            width: 120px;
            font-size: 14px;
            margin-right: 10px;
        }

        .form-group input {
            width: 100px;
            padding: 8px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .form-group-inline{
    flex: 1;
    display: flex;
    min-width: 200px;
    box-sizing: border-box;
    align-content: stretch;
    align-items: baseline;
    flex-wrap: nowrap;
    justify-content: center;
}

        .form-group-inline label {
            width: 80px;
            margin-right: 5px;
            color: white;
        }

        .form-group-inline input {
            width: 135px;
            padding: 3px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-groupinline{
    flex: 1;
    display: flex;
    min-width: 200px;
    box-sizing: border-box;
    align-content: stretch;
    align-items: baseline;
    flex-wrap: nowrap;
    justify-content: center;
}

        .form-groupinline label {
            width: 80px;
            margin-right: -10px;
        }

        .form-groupinline input {
            width: 135px;
            padding: 3px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-actions {
            margin-top: -32px;
    margin-left: 819px;
    margin-bottom: -18px; /* Centers the button horizontally */
}
.form-actions {
    position: relative; /* Ensure proper stacking context */
    z-index: 10; /* Ensure button is above other elements */
}


.form-actions button {
    padding: 10px 20px;
    font-size: 14px;
    background-color: rgb(16 255 68);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-transform: uppercase;
    width: 128px; 
    letter-spacing: 0.5px;
    outline: none;
}

.form-actions button:hover {
    background-color: #4682B4;
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
    transform: translateY(-2px);
}

.form-actions button:active {
    background-color: #4169E1;
    transform: translateY(0);
}

.form-actions button:focus {
    box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.5);
}
/*     one*/
.formactions {
    margin-top: -37px;
    margin-bottom: -12px;
    margin-left: 110px; /* Fixed the capitalization */
    height: 0px;
}
.formactions {
    position: relative; /* Ensure proper stacking context */
    z-index: 10; /* Ensure button is above other elements */
}

.formactions button {
    padding: 10px 20px; /* Slightly increased padding for a better look */
    font-size: 14px;
    background-color:rgb(16 255 68);
    margin-left: 846px; /* Keeping the existing positioning */
    color: white;
    border: none;
    border-radius: 8px; /* More rounded corners for a modern look */
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Added shadow for depth */
    text-transform: uppercase; /* Capitalized text for a cleaner appearance */
    letter-spacing: 0.5px; /* Slightly increased letter spacing */
    width: 128px; /* Adjusted width to better accommodate text */
    outline: none; /* Removed default focus outline */
}

.formactions button:hover {
    background-color: #4682B4;
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2); /* Larger shadow on hover */
    transform: translateY(-2px); /* Slight lift effect */
}

.formactions button:active {
    background-color: #4169E1; /* Darker color on press */
    transform: translateY(0); /* Removes lift effect */
}

.formactions button:focus {
    box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.5); /* Focus outline for accessibility */
}

.form_actions {
    margin-top: 13px;
    margin-bottom: -17px;
    margin-left: 248px; /* Fixed capitalization */
    height: 0px;
}
.form_actions {
    position: relative; /* Ensure proper stacking context */
    z-index: 10; /* Ensure button is above other elements */
}

.form_actions button {
    padding: 10px 20px; /* Increased padding for a better look */
    font-size: 14px;
    background-color: rgb(16 255 68);
    margin-left: 846px; /* Keeping the existing positioning */
    color: white;
    border: none;
    border-radius: 8px; /* More rounded corners for a modern look */
    cursor: pointer;
    transition: all 0.3s ease;
    width: 128px; /* Adjusted width to better fit the text */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Added shadow for depth */
    text-transform: uppercase; /* Capitalized text for a cleaner appearance */
    letter-spacing: 0.5px; /* Slightly increased letter spacing */
    outline: none; /* Removed default focus outline */
}

.form_actions button:hover {
    background-color: #4682B4;
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2); /* Larger shadow on hover */
    transform: translateY(-2px); /* Slight lift effect */
}

.form_actions button:active {
    background-color: #4169E1; /* Darker color on press */
    transform: translateY(0); /* Removes lift effect */
}

.form_actions button:focus {
    box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.5); /* Focus outline for accessibility */
}


        label {
            font-weight: bold;
            font-size: 13px;
            margin-left: 2px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .form-group_inline {
    flex: 1;
    display: flex;
    align-items: center;
    min-width: 180px;
    margin-left: 305px;
    margin-top: -26px;
    box-sizing: border-box;
}

        .form-group_inline label {
            width: 80px;
            margin-right: 18px;
        }

        .form-group_inline input {
            width: 135px;
            padding: 3px;
            margin-left: -40px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .formgroup-inline {
            flex: 1;
            /* display: flex; */
            align-items: center;
            min-width: 145px;
            margin-left: -398px;
            margin-right: 97px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        .formgroup-inline label {
            width: 80px;
            margin-right: 5px;
        }

        .formgroup-inline input {
            width: 135px;
            padding: 3px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form_group-inline {
            flex: 1;
            display: flex;
            align-items: center;
            min-width: 179px;
            margin-left: -365px;
            margin-top: 9px;
            box-sizing: border-box;
        }

        .form_group-inline label {
            width: 80px;
            margin-right: 5px;
        }

        .form_group-inline input {
            width: 135px;
            padding: 3px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .Refer {
            flex: 1;
            display: flex;
            align-items: center;
            min-width: 200px;
            box-sizing: border-box;
        }

        .Refer{
            width: 80px;
            margin-right: 1px;
        }

        .Refer {
            width: 135px;
            padding: 3px;
            font-size: 14px;
            border: 0px solid #ccc;
            border-radius: 4px;

        }
        .Refer label {
            width: 80px;
            margin-left: 8px;
            
        }
        input[type="text"], select {
    width: 141px;
    padding: 3px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

        .box2 {
            width: 1282px;
    height: 259px;
    color: white;
    padding: 1px;
    position: absolute;
    bottom: 25px;
    top: 50%;
    left: 79px;
    overflow-x: auto;
    overflow-y: auto;
        }

        .table-wrapper {
            overflow-x: auto;
            overflow-y: auto; /* Enables horizontal scrolling */
        }

        table {
       
            position: relative;
            bottom: 51px;
width: 100%;
    border-collapse: collapse;
    font-family: "Roboto", sans-serif;   
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
            background-color: #fff;
}




    th, td {
        padding: 12px 45px;
        border-bottom: 1px solid #ddd;
        border: 1px solid rgb(199, 176, 176);
         color: #0e0909;
         text-align: left;
        
              }

    table th {
    background-color: #00023d;
    color: white;
    position: sticky;
    top: -29px;
    text-transform: uppercase;
    font-weight: bold;
    font-size: 13px;
    padding: 12px;
    /* height: 40px; */
    text-align: center;
   
   /* Higher z-index ensures the header stays on top */
    letter-spacing: 1px;

    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
    animation: thAnimation 1s ease-in-out;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Add hover effect for slight enlargement */
table th:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.25);
}
    td{

        white-space: nowrap; /* Prevents text from wrapping to the next line */
    overflow: hidden; /* Hides overflow text if it exceeds the cell's width */
    text-overflow: ellipsis; 
    text-align: left;
   
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:nth-child(odd) {
        background-color: #e9e9e9;
    }
    tr.selected-row {
    background-color: #658bf5;
}
.side-nav {
    width: 50px;
    height: 100%;
    z-index: 10;
    position: fixed;
    top: 0%;
    left: 0;
    padding: 30px 15px;
    background-color: rgb(7, 12, 44);
    backdrop-filter: blur(5px);
    display: flex;
    justify-content: space-between;
    flex-direction: column;
    transition: 0.5s;
    display: inline-block;
}
.form-actions {
    margin-top: 25px;
    margin-left: 819px;
    margin-bottom: -18px;
}
form {
    width: 100%;
    background: linear-gradient(45deg, #1353b3d1, #566883);
    border-radius: 8px;
    box-shadow: 0 4px 8px rgb(0 0 0 / 76%);
    padding: 10px;
    margin: -9px auto;
    color: #ffffff;
    border: 1px solid #ffffff; /* Static border color */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

form:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgb(0 0 0 / 76%);
}



    </style>
</head>
<body>
<div class="navbar">
        <h1>REPORTS</h1>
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

    <div class="box1">
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <div class="form-row">
                <!-- Form Groups -->
                <div class="form-group-inline">
    <label for="prefix">Prefix</label>
    <select id="prefix" name="prefix">
        <option value="">Select</option>
        <option value="A/NO">A/NO</option>
        <option value="AMF">AMF</option>
        <option value="AMF/JF-17">AMF/JF-17</option>
        <option value="APF/A">APF/A</option>
        <option value="APF/E">APF/E</option>
        <option value="APF/JF-17/A">APF/JF-17/A</option>
        <option value="APF/JF-17/E">APF/JF-17/E</option>
        <option value="APF/JF-17/T">APF/JF-17/T</option>
        <option value="APF/T">APF/T</option>
        <option value="ARF">ARF</option>
        <option value="ARF/SSD">ARF/SSD</option>
        <option value="CT">CT</option>
        <option value="ET">ET</option>
        <option value="FDD">FDD</option>
        <option value="HK">HK</option>
        <option value="J">J</option>
        <option value="M">M</option>
        <option value="MCA">MCA</option>
        <option value="MCE">MCE</option>
        <option value="MCT">MCT</option>
        <option value="NO">NO</option>
        <option value="PA">PA</option>
        <option value="PE">PE</option>
        <option value="PRT">PRT</option>
        <option value="SA">SA</option>
        <option value="T">T</option>
        <option value="TFE">TFE</option>
    </select>
</div>
                <div class="form-group-inline">
                    <label for="service-no">Service No</label>
                    <input type="number" id="service-no" name="service-no" placeholder="Enter Service No">
                </div>
                <div class="form-group-inline">
        <label for="cnic_no">CNIC No</label>
        <input type="text" id="cnic_no" name="cnic_no" placeholder="Enter CNIC No"
               pattern="\d{5}-\d{8}" title="Format: 00000-00000000"
               maxlength="14" oninput="formatCNIC(this)">
    </div>
    <div class="form-group-inline">
    <label for="service-type">Service Type</label>
    <select id="service-type" name="service-type">
        <option value="">Select Service Type</option>
        <option value="Permanet">Permanet</option>
        <option value="Contract">Contract</option>
    </select>
</div>
                <div class="form-group-inline">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name"  placeholder="Enter Name"style="text-transform: capitalize;">
                </div>
                <div class="form-group-inline">
    <label for="rank">Rank</label>
    <select id="rank" name="rank">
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
</div>

<div class="form-group-inline">
    <label for="status">Status</label>
    <select id="status" name="status">
        <option value=""disabled selected>Select Status</option>
        <option value="Serving" selected>Serving</option>
        <option value="Retired">Retired</option>
    </select>
</div>

<div class="form-group-inline">
    <label for="unit">Unit</label>
    <select id="unit" name="unit">
        <option value=""disabled selected>Select Unit</option>
        <option value="3 DSF Bn AMF">3 DSF Bn AMF</option>
        <option value="123 Supply ARF">123 Supply ARF</option>
        <option value="AMF">AMF</option>
        <option value="AMF (C-VILLAGE)">AMF (C-VILLAGE)</option>
        <option value="AMF (SMO)">AMF (SMO)</option>
        <option value="AMF/JF-17">AMF/JF-17</option>
        <option value="APF">APF</option>
        <option value="APF (SMO)">APF (SMO)</option>
        <option value="APF/JF-17">APF/JF-17</option>
        <option value="GE (DP) AMF">GE (DP) AMF</option>
        <option value="GE (DP) APF (S&A)">GE (DP) APF (S&A)</option>
        <option value="GE (DP) APF/JF-17">GE (DP) APF/JF-17</option>
        <option value="GE (DP) ARF">GE (DP) ARF</option>
        <option value="GE (DP) Const ARF">GE (DP) Const ARF</option>
        <option value="GE (DP) MRF">GE (DP) MRF</option>
        <option value="Hospital">Hospital</option>
        <option value="LAO (DP) ARF">LAO (DP) ARF</option>
        <option value="Member Finance Division">Member Finance Division</option>
        <option value="MRF">MRF</option>
        <option value="MRF (SMO)">MRF (SMO)</option>
    </select>
</div>

<div class="form-group-inline">
    <label for="branch">Branch</label>
    <select id="branch" name="branch">
        <option value="" disabled selected>Select Branch/Trade</option>
        <option value="ARF">ARF</option>
        <option value="APF">APF</option>
        <option value="MRF">MRF</option>
        <option value="PAF BASE MINHAS">PAF BASE MINHAS</option>
    </select>
</div>
<div class="form-group-inline">
    <label for="remarks">Remarks</label>
    <select id="remarks" name="remarks">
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
</div>

                <div class="form-group-inline">
                    <label for="mobile-no">Mobile No</label>
                    <input type="text" id="mobile-no" name="mobile-no"  placeholder="Enter Mobile No"
               pattern="\d{4}-\d{7}" title="Format: 0000-0000000"
               maxlength="12" oninput="formatPhoneNumber(this)">
                </div>
                <div class="form-group-inline">
    <label for="pay-scale">Pay Scale</label>
    <select id="pay-scale" name="pay-scale">
        <option value="" disabled selected>Pay Scale</option>
        <option value="1-16">1-16</option>
        <option value="17-18">17-18</option>
        <option value="19-22">19-22</option>
    </select>
</div>

<div class="form-group-inline">
    <label for="refer-to">Refer to (HP)</label>
    <div>
        <select id="refer-to" name="refer-to" onchange="checkCustomOption(this)">
            <option value="custom">Other (please specify)</option>
            <option value="" disabled selected>Select Refer to (HP)</option>
            <option value="AFIC Rawalpindi">AFIC Rawalpindi</option>
            <option value="AFIO Rawalpindi">AFIO Rawalpindi</option>
            <option value="AFIRI Rawalpindi">AFIRI Rawalpindi</option>
            <option value="AFIRM Rawalpindi">AFIRM Rawalpindi</option>
            <option value="AFIMH Rawalpindi">AFIMH Rawalpindi</option>
            <option value="AFID Rawalpindi">AFID Rawalpindi</option>
            <option value="AFIU Rawalpindi">AFIU Rawalpindi</option>
            <option value="AFIP Rawalpindi">AFIP Rawalpindi</option>
            <option value="AFBMTC Rawalpindi">AFBMTC Rawalpindi</option>
            <option value="AFIT Rawalpindi">AFIT Rawalpindi</option>
            <option value="PEMH Rawalpindi">PEMH Rawalpindi</option>
            <option value="CMH Rawalpindi">CMH Rawalpindi</option>
            <option value="CMH Attock">CMH Attock</option>
            <option value="CMH Kharian">CMH Kharian</option>
            <option value="CMH Lahore">CMH Lahore</option>
            <option value="CMH Multan">CMH Multan</option>
            <option value="PAF Hospital Islamabad">PAF Hospital Islamabad</option>
        </select>
        <input type="text" id="custom-refer-to" name="custom-refer-to" placeholder="Enter custom value" style="display: none;">
    </div>
</div>
                <div class="form-group-inline">
                    <label for="refer-for">Refer for</label>
                    <input type="text" id="refer-for" name="refer-for" placeholder="Enter Refer for"style="text-transform: capitalize;">
                </div>
                <div class="form-group-inline">
                    <label for="refer-date">Refer Date</label>
                    <input type="date" id="refer-date" name="refer-date">
                </div>
                <div class="form-group-inline">
                    <label for="refer-by">Refer By</label>
                    <input type="text" id="refer-by" name="refer-by" placeholder="Enter Refer By"style="text-transform: capitalize;">
                </div>
                <div class="form-group-inline">
                    <label for="letter-to">Letter To</label>
                    <input type="number" id="letter-to" name="letter-to" placeholder="1234">
                </div>
                <div class="form-group-inline">
                    <label for="letter-from">Letter From</label>
                    <input type="number" id="letter-from" name="letter-from" placeholder="1234">
                </div>
                <div class="form-group-inline">
                    <label for="date-to">Date To</label>
                    <input type="date" id="date-to" name="date-to">
                </div>
                <div class="form-group-inline">
                    <label for="date-from">Date From</label>
                    <input type="date" id="date-from" name="date-from">
                </div>
            </div>


            <div class="form-actions">
                <button type="submit" name="search">Search <i class="fas fa-search"></i></button>
            </div>
            <!-- <div class="formactions">
                
                <button onclick="printSelectedRows()">Print <i class="fas fa-print"></i> </button>

            </div> -->
            <div class="formactions">
    <button type="button" onclick="submitSelectedRows()">Print <i class="fas fa-print"></i></button>
                </div>
            <div class="form_actions">
                <button onclick="exportSelectedRows()">Export <i class="fas fa-download"></i> </button>
                

            </div>
        </form>
    </div>

    <div class="box2">
        <div class="table-wrapper">
            <table id="myTable">
                <thead>
                   
                </thead>
                <tbody>
                <form id="exportForm" action="check.php" method="POST">
    <table>
        <thead>
        <tr>
                    <th>ALL<input type="checkbox" id="select-all"></th>
                        <th>Letter no</th>
                        <th>Info</th>
                        <th>BRANCH</th>
                        <th>Unit</th>
                        <th>Refer To</th>
                        <th>Refer By</th>
                        <th>Refer For</th>
                        <th>Phone Number</th>
                        <th>Pay Scale</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Service Type</th>
                        <th>CNIC No</th>
                        <th>Refer Date</th>
                        <th>Self Name</th>
                      
                    </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="16" style="text-align: center;">No records found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><input type="checkbox" class="select-row" data-svc-no="<?php echo htmlspecialchars($row['id']); ?>"></td>
                        <td><?php echo htmlspecialchars($row['yearly_id']); ?></td>
                        <td>
    <?php 
        echo htmlspecialchars($row['RELATION']) . ' ' . 
             $display_prefix . '/' . '' .
             htmlspecialchars($row['SVC_NO']) . ' ' . 
             htmlspecialchars($row['RANK']) . ' ' . 
             htmlspecialchars($row['NAME']); 
    ?>
</td>
                        <td><?php echo htmlspecialchars($row['BRANCH']); ?></td>
                        <td><?php echo htmlspecialchars($row['UNIT']); ?></td>
                        <td><?php echo htmlspecialchars($row['REFER_TO']); ?></td>
                        <td><?php echo htmlspecialchars($row['REFER_BY']); ?></td>
                        <td><?php echo htmlspecialchars($row['REFER_FOR']); ?></td>
                        <td><?php echo htmlspecialchars($row['PHONE_NUMBER']); ?></td>
                        <td><?php echo htmlspecialchars($row['PAY_SCALE']); ?></td>
                        <td><?php echo htmlspecialchars($row['STATUS']); ?></td>
                        <td><?php echo htmlspecialchars($row['REMARKS']); ?></td>
                        <td><?php echo htmlspecialchars($row['SERVICE_TYPE']); ?></td>
                        <td><?php echo htmlspecialchars($row['CNIC_NO']); ?></td>
                        <td><?php echo htmlspecialchars($row['REFER_DATE']); ?></td>
                        <td><?php echo htmlspecialchars($row['SELF_NAME']); ?></td>
                        
                       
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
</form>
                </tbody>
            </table>
        </div>
    </div>



    <script>
         function formatCNIC(input) {
            // Remove non-numeric characters
            let value = input.value.replace(/\D/g, '');

            // Insert hyphen at the correct position
            if (value.length > 5) {
                value = value.slice(0, 5) + '-' + value.slice(5, 13);
            }

            // Set the formatted value
            input.value = value;
        }
    document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all');
    const rowCheckboxes = document.querySelectorAll('.select-row');

    selectAllCheckbox.addEventListener('change', function() {
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    });
});
function exportSelectedRows() {
    const selectedRows = [];
    const rowCheckboxes = document.querySelectorAll('.select-row:checked');

    rowCheckboxes.forEach(checkbox => {
        const row = checkbox.closest('tr');
        const rowData = [];
        row.querySelectorAll('td').forEach(cell => {
            rowData.push(cell.innerText);
        });
        selectedRows.push(rowData);
    });

    if (selectedRows.length === 0) {
        alert('No rows selected for export.');
        return;
    }

    // Create a new workbook and add the selected rows
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet(selectedRows);
    XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');

    // Export the workbook to an Excel file
    XLSX.writeFile(wb, 'Letter_Reports.xlsx');
}

document.addEventListener('DOMContentLoaded', function() {
    const rowCheckboxes = document.querySelectorAll('.select-row');

    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (checkbox.checked) {
                checkbox.closest('tr').classList.add('selected-row');
            } else {
                checkbox.closest('tr').classList.remove('selected-row');
            }
        });
    });
});
function submitSelectedRows() {
    const form = document.getElementById('exportForm');
    const selectedRows = new Set(); // Use a Set to handle duplicates
    const rowCheckboxes = document.querySelectorAll('.select-row:checked');

    rowCheckboxes.forEach(checkbox => {
        const svcNo = checkbox.getAttribute('data-svc-no');
        if (svcNo) {
            selectedRows.add(svcNo); // Add to Set (duplicate values will be ignored)
        }
    });

    if (selectedRows.size === 0) {
        alert('No rows selected.');
        return;
    }

    // Clear any existing hidden inputs to avoid duplication
    form.querySelectorAll('input[name="SVC_NO[]"]').forEach(input => input.remove());

    // Create a hidden input field for each unique SVC_NO
    selectedRows.forEach(svcNo => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'SVC_NO[]'; // Use an array notation for multiple values
        input.value = svcNo;
        form.appendChild(input);
    });

    form.submit();
}
function formatPhoneNumber(input) {
            // Remove non-numeric characters
            let value = input.value.replace(/\D/g, '');

            // Insert hyphen at the correct position
            if (value.length > 4) {
                value = value.slice(0, 4) + '-' + value.slice(4, 11);
            }

            // Set the formatted value
            input.value = value;
        }
        function checkCustomOption(selectElement) {
        const customInput = document.getElementById('custom-refer-to');
        if (selectElement.value === 'custom') {
            customInput.style.display = 'inline-block';
            customInput.focus();
        } else {
            customInput.style.display = 'none';
        }
    }
</script>










</body>
</html>
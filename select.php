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

// Get form data
$sn = $_POST['sn'];
$rn = $_POST['rn'];
$test = $_POST['test'];
$sign_officer = $_POST['sign_officer'];
$rank_sign_authority = $_POST['rank_sign_authority'];
$refer_date = $_POST['refer_date'];
$refer_by = $_POST['refer_by'];

$current_date = date('Y-m-d');

if ($sn !== null && $sn !== "") {
    // SQL query to select from 'relative' table
    $sql = "SELECT * FROM relative WHERE RELATIVE_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sn); // 'i' means integer parameter
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch and use data
    while ($row = $result->fetch_assoc()) {
        $NAME = $row['NAME'];
        $RELATION = $row['RELATION'];
        $foreign_key = $row['FOREIGN_KEY'];
        $MOBILE_NO = $row['MOBILE_NO'];
        $SPECIAL_REMARKS = $row['SPECIAL_REMARKS'];
        $CNIC = $row['CNIC'];     
    }

    // Close the statement
    $stmt->close();
}

// Retrieve data from the 'self' table based on foreign_key
$sql = "SELECT * FROM self WHERE SELF_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $foreign_key); // 'i' means integer parameter
$stmt->execute();
$result = $stmt->get_result();

// Fetch and use data
if ($row = $result->fetch_assoc()) {
    $self_name = $row['NAME'];
  
    $status = $row['STATUS'];
    $BRANCH = $row['BRANCH'];
    $PREFIX = $row['PREFIX'];
    $display_prefix = $PREFIX; // Use this variable for display purposes

    if ($status === "Retired") {
        $display_prefix = "EX-$PREFIX"; // Only use this for display
    }
    
    $foreign_key = $row['SELF_ID'];
    $service_no = $row['SERVICE_NO'];
    $RANK = $row['RANK'];    
    $PAY_SCALE = $row['S_PAY_SCALE'];
    $UNIT = $row['UNIT'];
    $MOBILE_NO = $row['MOBILE_NO'];
    $SPECIAL_REMARKS = $row['SPECIAL_REMARKS'];
    $SERVICE_TYPE = $row['SERVICE_TYPE'];
    $CNIC = $row['CNIC'];
} 

// Close the statement
$stmt->close();

// Check if $rn is not null and not an empty string
if ($rn !== null && $rn !== "") {
    // SQL query to select from 'self' table
    $sql = "SELECT * FROM self WHERE SELF_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $rn); // 'i' means integer parameter
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch and use data
    while ($row = $result->fetch_assoc()) {
        $self_name = $row['NAME'];
        $NAME = $row['NAME'];
        $status = $row['STATUS'];
        $BRANCH = $row['BRANCH'];
        $PREFIX = $row['PREFIX'];
        $display_prefix = $PREFIX; // Use this variable for display purposes

        if ($status === "Retired") {
            $display_prefix = "EX-$PREFIX"; // Only use this for display
        }

        $foreign_key = $row['SELF_ID'];
        $service_no = $row['SERVICE_NO'];
        $RANK = $row['RANK'];
        $PAY_SCALE = $row['S_PAY_SCALE'];
        $UNIT = $row['UNIT'];
        $MOBILE_NO = $row['MOBILE_NO'];
        $SPECIAL_REMARKS = $row['SPECIAL_REMARKS'];
        $SERVICE_TYPE = $row['SERVICE_TYPE'];
        $CNIC = $row['CNIC'];
    }
   
    $RELATION = "";
    // Close the statement
    $stmt->close();
}

if ($PAY_SCALE == '1-16') {
    $ENTITLED_FOR = "General Ward";
    $EMPLOYEE_CAT = 'civilian';
} else if ($PAY_SCALE == '17-18') {
    $ENTITLED_FOR = "Officers Ward/Semi Private Room";
    $EMPLOYEE_CAT = 'Officer';
} else {
    $ENTITLED_FOR = "Officers Ward/Private Room";
    $EMPLOYEE_CAT = 'Officer';
}

// Join the array into a comma-separated string for display
$REFER_TO = isset($_POST['refer_to']) ? $_POST['refer_to'] : [];
$REFER_TO_DISPLAY = implode(', ', $REFER_TO);

$sql3 = "INSERT INTO yourmaintable(NAME, PREFIX, SVC_NO, BRANCH, RELATION, UNIT, REFER_TO, REFER_FOR, REFER_BY, PHONE_NUMBER, PAY_SCALE, STATUS, SELF_NAME, REMARKS, SERVICE_TYPE, CNIC_NO, REFER_DATE, FOREIGN_KEY, RANK, SIGN_OFFICER, RANK_OF_SIGN_AUTHORITY, EMPLOYEE_CATEGORY, ENTITLED_FOR)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Prepare the statement
if ($stmt = $conn->prepare($sql3)) {
    // Bind parameters
    $stmt->bind_param("sssssssssssssssssisssss", 
        $NAME, 
        $PREFIX, // Save original $PREFIX in the database
        $service_no, 
        $BRANCH,
        $RELATION,
        $UNIT, 
        $REFER_TO_DISPLAY,
        $test,
        $refer_by, 
        $MOBILE_NO, 
        $PAY_SCALE, 
        $status,
        $self_name, 
        $SPECIAL_REMARKS, 
        $SERVICE_TYPE, 
        $CNIC, 
        $current_date,
        $foreign_key,
        $RANK,
        $sign_officer,
        $rank_sign_authority,
        $EMPLOYEE_CAT,
        $ENTITLED_FOR 
    );

    // Execute the statement
    if ($stmt->execute()) {
        // Success logic here
    } else {
        // Handle errors gracefully
        echo "Error: " . $stmt->error;
        // Log the error or take other appropriate actions
    }

    // Close the statement
    $stmt->close();
} else {
    // Handle errors gracefully
    echo "Error preparing statement: " . $conn->error;
    // Log the error or take other appropriate actions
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
   
    <style>
      body {
    font-family: Arial, sans-serif;
    margin: 82px;
    padding: 0;
    background-color: white;
    font-size: 14px; /* Decreased default font size */
}

.page {
    max-width: 95%;
    margin: auto;
    padding: 20px;
    height: 100vh;
    box-sizing: border-box;
    page-break-after: always;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.restricted {
    text-align: center;
    font-size: 16px; /* Decreased font size */
    font-weight: bold;
    margin-bottom: 10px; /* Decreased margin */
}

.details {
    display: flex;
    justify-content: space-between;
    font-size: 16px; /* Decreased font size */
    margin-bottom: 10px; /* Decreased margin */
}

.content {
    text-align: justify;
    font-size: 16px; /* Decreased font size */
}

.content h1 {
    font-size: 20px; /* Decreased font size */
    text-align: center;
    font-weight: bold;
    text-decoration: underline;
    margin-bottom: 10px; /* Decreased margin */
}

.content p {
    margin: 10px 0; /* Decreased margin */
}

.sign-off {
    text-align: right;
    margin-top: 20px; /* Decreased margin */
    font-size: 16px; /* Decreased font size */
}

.urdu {
    direction: rtl;
    unicode-bidi: embed;
    font-family: 'Noto Nastaliq Urdu', serif;
    text-align: right;
    font-size: 16px; /* Decreased font size */
    margin-top: 20px; /* Decreased margin */
}

.no-print {
    display: inline-block;
    margin: 20px;
    padding: 10px;
    font-size: 14px; /* Decreased font size */
    background-color: #007bff;
    color: white;
    border: none;
    cursor: pointer;
}

.no-print:hover {
    background-color: #0056b3;
}

@media print {
    @page {
        size: A4;
        margin: 7mm;
    }

    body {
        margin: 0;
        padding: 0;

        font-size: 12px; /* Adjusted font size for print */
        -webkit-print-color-adjust: exact;
    }

    .page {
        margin: 7mm;
        padding: 5mm;
        border: none;
        height: 100%;
    }

    .no-print {
        display: none;
    }
}

    </style>
</head>
<body>
<div class="page">
                <p class="restricted">RESTRICTED</p>
                <div class="details">
                    <p>Hosp-Kam/5059/4/<?php echo ($foreign_key); ?>/Stat</p>
                    <p><?php echo date('d-M-Y'); ?></p>
                </div>
                <p class="refer"><b><?php echo htmlspecialchars($REFER_TO_DISPLAY); ?></b></p>
                <div class="content">
                <h1 style="text-transform: uppercase;">
    AUTHORITY LETTER FOR TREATMENT: PAC CNE<br>
    <span><?php echo ($RELATION); ?> <?php echo ($display_prefix ); ?>/<?php echo ($service_no); ?> <?php echo ($RANK); ?> <?php echo ($self_name); ?></span>
</h1>
<br>
            <p>1. <span style="margin-left: 40px;">It is certified that above named <span><?php echo ($EMPLOYEE_CAT); ?></span> of <span><b style="font-size: 22px;text-decoration: underline;"><?php echo ($UNIT); ?></b></span> PAC Kamra is paid from Defence Service Estimate (DP Division).</p>
            <p>2. <span style="margin-left: 40px;">It is requested that <span style="font-weight: bold;text-decoration: underline; font-size: 20px;"><?php echo ($NAME); ?> <?php echo ($RELATION); ?></span> above named <?php echo ($EMPLOYEE_CAT); ?> may please be entertained for indoor / outdoor medical treatment. The bill will be paid by concerned factory <span style="font-weight: bold;"><?php echo ($UNIT); ?> PAC Kamra</span> under (concerned Head) vide Government of Pakistan Ministry of Defence (DP Division) letter No. 259/C/DP-6/87 (Hosp-Kam/4685/Med) dated 25 March, 1987.</span></p>
            <p>3. <span style="margin-left: 40px;">The bill is to be forwarded to this hospital in TRIPLICATE in accordance with Rule 204 of Pay and Allowances (Regs) Vol. II as amended from time to time along with discharge slip and our authority letter in original for authentication and onward submission to factory concerned for direct payment to your unit please.</p>
            <p style="font-weight: bold;">4. <span style="margin-left: 20px;">This letter is not valid for cosmetics treatment.</span></p>
            <p>5. <span style="margin-left: 20px;">This letter is valid up to One month from date of issuance.</span></p>
            <p><b style="font-size: 20px;"><?php echo ($test); ?></p></b>
                </div>
                <div style="text-align: left; margin-left: auto; width: 40%;">
    <p style="margin: 0; font-size: 20px;text-transform: uppercase; font-weight: bold; text-align: center;">
        (<?php echo ($sign_officer); ?>)
    </p>
    <p style="margin: 0; font-size: 20px; text-align: center;">
        <?php echo ($rank_sign_authority); ?>
    </p>
    <p style="margin: 0; font-size: 20px; text-align: center;">
        for Officer Commanding
    </p>
    <p style="margin: 0; font-size: 20px; text-align: center;">
        PAC Hospital Kamra
    </p>
</div>
                <p class="details" style="font-weight: bold;">In case of admission, Entitled for <?php echo ($ENTITLED_FOR); ?></p>
                <div class="urdu">
    <p>(١) اس اتھارٹی لیٹر کی دو سے تین عدد فوٹو کاپیاں کروا کر اپنے پا س محفوظ کر لیں۔</p>
    <p>(٢) پی ڈی میں تجویز کردہ ادویات متعلقہ میڈیکل سکواڈرن ری ایمبرسمنٹ پالیسی کے مطابق مہیا کرے گا۔</p>
    <p>(٣) ادویات متعلقہ ہسپتال سے عدم ِفراہمی کی صورت میں مریض خود خریدے گا اور ان ادویات کی ری ایمبرسمنٹ کے لیے میڈیسن بل متعلقہ ڈاکٹر کی مہر اور دستخط کروانے کے بعد ڈسچارج سلپ، پی اے سی ہسپتال کے ریفر فارم اور اتھارٹی لیٹر کی فوٹو کاپی کے ہمراہ متعلقہ سی پی ایس سے رجوع کریں۔(مذکورہ پالیسی کے مطابق کاسمیٹکس علاج، آلات اور ادویات کے بل کی رقم ادا نہ کی جائے گی)۔</p>
    <p>(٤) کسی مشکل کی صورت میں 5964624-0324 / 3129 -051-9099 پر رابطہ کریں۔</p>
    <p class="restricted">RESTRICTED</p>
</div>
            </div>
    <button class="no-print" onclick="window.print()">Print</button>
    <script>
   
    </script>
</body>
</html>
<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "prms_database";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);



// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['SVC_NO']) && is_array($_POST['SVC_NO'])) {
    $svcNos = $_POST['SVC_NO'];

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    height: 165vh;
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
    <?php

    foreach ($svcNos as $svcNo) {
        $query = "SELECT id, yearly_id, year, NAME, PREFIX, SVC_NO, BRANCH, UNIT, REFER_TO, REFER_BY, REFER_FOR, PHONE_NUMBER, PAY_SCALE, STATUS, REMARKS, SERVICE_TYPE, CNIC_NO, REFER_DATE, SELF_NAME, RELATION, FOREIGN_KEY, RANK, SIGN_OFFICER, RANK_OF_SIGN_AUTHORITY, EMPLOYEE_CATEGORY, ENTITLED_FOR
                  FROM yourmaintable 
                  WHERE id = '" . mysqli_real_escape_string($conn, $svcNo) . "'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            $NAME = $row['NAME'];
            $PREFIX = $row['PREFIX'];
            $status = $row['STATUS'];
  
    $display_prefix = $PREFIX; // Use this variable for display purposes

    if ($status === "Retired") {
        $display_prefix = "EX-$PREFIX"; // Only use this for display
    }
            $SVC_NO = $row['SVC_NO'];
            $UNIT = $row['UNIT'];
            $REFER_TO_DISPLAY = $row['REFER_TO'];
            $REFER_FOR = $row['REFER_FOR'];
            $SELF_NAME = $row['SELF_NAME'];
            $RELATION = $row['RELATION'];
            $sign_officer = $row['SIGN_OFFICER'];
            $rank_sign_authority = $row['RANK_OF_SIGN_AUTHORITY'];
            $EMPLOYEE_CAT = $row['EMPLOYEE_CATEGORY'];
            $foreign_key = $row['FOREIGN_KEY'];
            $RANK = $row['RANK'];
            $ENTITLED_FOR = $row['ENTITLED_FOR'];

            ?>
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
    <span><?php echo ($RELATION); ?> <?php echo ($display_prefix); ?>/<?php echo ($SVC_NO); ?> <?php echo ($RANK); ?> <?php echo ($SELF_NAME); ?></span>
</h1>
<p>1. <span style="margin-left: 40px;">It is certified that above named <span><?php echo ($EMPLOYEE_CAT); ?></span> of <span><b style="font-size: 22px;text-decoration: underline;"><?php echo ($UNIT); ?></b></span> PAC Kamra is paid from Defence Service Estimate (DP Division).</p>
            <p>2. <span style="margin-left: 40px;">It is requested that <span style="font-weight: bold;text-decoration: underline; font-size: 20px;"><?php echo ($NAME); ?> <?php echo ($RELATION); ?></span> above named <?php echo ($EMPLOYEE_CAT); ?> may please be entertained for indoor / outdoor medical treatment. The bill will be paid by concerned factory <span style="font-weight: bold;"><?php echo ($UNIT); ?> PAC Kamra</span> under (concerned Head) vide Government of Pakistan Ministry of Defence (DP Division) letter No. 259/C/DP-6/87 (Hosp-Kam/4685/Med) dated 25 March, 1987.</span></p>
            <p>3. <span style="margin-left: 40px;">The bill is to be forwarded to this hospital in TRIPLICATE in accordance with Rule 204 of Pay and Allowances (Regs) Vol. II as amended from time to time along with discharge slip and our authority letter in original for authentication and onward submission to factory concerned for direct payment to your unit please.</p>
            <p style="font-weight: bold;">4. <span style="margin-left: 20px;">This letter is not valid for cosmetics treatment.</span></p>
            <p>5. <span style="margin-left: 20px;">This letter is valid up to One month from date of issuance.</span></p>
            <p><b style="font-size: 20px;"><?php echo ($REFER_FOR); ?></p></b>
                </div>
                <div style="text-align: left; margin-left: auto; width: 40%;">
    <p style="margin: 0; font-size: 20px; font-weight: bold; text-align: center;text-transform: uppercase;">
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
            <?php
        }
    }
    ?>
    <button class="no-print" onclick="window.print()">Print</button>
    </body>
    </html>
    <?php
}

mysqli_close($conn);

?>

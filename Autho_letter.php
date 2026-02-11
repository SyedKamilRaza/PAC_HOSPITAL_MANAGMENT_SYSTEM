
<?php


$servername = "localhost";
$username = "root";
$password ="";
$dbname ="patient_information";

// Create connection
$conn =mysqli_connect($servername,$username, $password, $dbname);

// Check connection
if ($conn->connect_error){
   die("connection failed:" . $conn->connect_error);           

}
  
$S_NO=$_GET['sn'];

$sql="select  * from  insert_details where 	S_NO={$S_NO}";

$result=$conn->query($sql);

while ($row=$result->fetch_assoc()){

      
   $UNIT= $row['UNIT'];
   $HEAD= $row['HEAD'];  
   $SVC_NO= $row['SVC_NO']; 
   $RANK= $row['RANK']; 
    $NAME =$row['NAME']; 
   $PATIENT_NAME= $row['PATIENT_NAME'];  
   $RELATION= $row['RELATION']; 
   $REFER_TO = $row['REFER_TO']; 
   $TEST = $row['TEST']; 
   $EMPLOYEE_CAT= $row['EMPLOYEE_CAT'];  
    $ENTITLED_FOR=$row['ENTITLED_FOR']; 
    $DATED = $row['DATED']; 
    $MONTH=$row['MONTH']; 
    $EXP_DATE=$row['EXP_DATE'];  
    $SING_OFFCR=$row['SING_OFFCR']; 
    $RANK_OF_SING_AUTHO=$row['RANK_OF_SING_AUTHO']; 
   $REFER_DATE= $row['REFER_DATE'];
    $REFER_BY =$row['REFER_BY']; 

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
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 40px;
            background-color: white;
        }
        .page {
            max-width: 800px;
            margin: auto;
        }
        .restricted {
            text-align: center;
        
        }
        .urdu {
            direction: rtl;
            unicode-bidi: embed;
            font-family: "Nafees Nastaleeq", serif;
        }
        .urdu p {
            margin: 10px 0;
        }
        .details, .content {
            margin-top: 20px;
        }
        .content p {
            margin: 10px 0;
        }
    </style>
    
</head>
<body>


    <div class="page">

    

        <p class="restricted">RESTRICTED</p>

        <div class="details"   style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <p>Hosp-Kam/5059/4/<?php  echo (  $S_NO)  ?>/Stat</p>   <p ><?php  echo (  $DATED)  ?></p>
         
        </div>
        <p style="font-weight: bold;" ><?php  echo (  $REFER_TO)  ?></p>

        <div class="content">
            <h1 style="text-align: center; font-weight: bold;  font-size: 24px;">
                AUTHORITY LETTER FOR TREATMENT : PAC CNE<br>
                <?php  echo (  $RELATION)  ?> <?php  echo (  $SVC_NO)  ?> <?php  echo (  $RANK)  ?><?php  echo (  $NAME)  ?>
            </h1>

            <p    style=" text-align: justify;" >1. It is certified that above named <?php  echo (  $EMPLOYEE_CAT)  ?> of <?php  echo (  $UNIT)  ?> PAC Kamra is paid from Defence Service Estimate (DP Division).</p>
            <p style=" text-align:justify;"   >2. It is requested that <?php  echo (  $PATIENT_NAME)  ?> <?php  echo (  $RELATION)  ?> above named <?php  echo (  $EMPLOYEE_CAT)  ?> may please be entertained for indoor / outdoor medical treatment. The bill will be paid by concerned factory (<?php  echo (  $UNIT)  ?> PAC Kamra) under (concerned Head) vide Government of Pakistan Ministry of Defence (DP Division) letter No. 259/C/DP-6/87 (Hosp-Kam/4685/Med) dated 25 March, 1987.</p>
            <p  style=" text-align:justify;" >3. The bill is to be forwarded to this hospital in TRIPLICATE in accordance with Rule 204 of Pay and Allowances (Regs) Vol. II as amended from time to time along with discharge slip and our authority letter in original for authentication and onward submission to factory concerned for direct payment to your unit please.</p>
            <p   style="font-weight: bold;">4. <span   style="    margin-left: 20px;">This letter is not valid for cosmetics treatment.</span></p>
            <p>5. <span  style="    margin-left: 20px;"> This letter is valid up to One month from date of issuance.</span></p>
            <p><?php  echo (  $TEST)  ?></p>
            <p>«TREATMENT»</p>
            

            <p    style="margin-left: auto;  width: 20%;"  >(<?php  echo (  $SING_OFFCR)  ?>)</p>
            <p  style="margin-left: auto;  width: 20%;" ><?php  echo (  $RANK_OF_SING_AUTHO)  ?></p>
            <p  style="margin-left: auto;  width: 20%;" >for Officer Commanding PAC Hospital Kamra</p>
        </div>




       
        <p class="details"  style="font-weight: bold;">In case of admission, Entitled for <?php  echo (  $ENTITLED_FOR)  ?></p>
        
        <div class="urdu">
            <p> ہدایات برائے مریض / لواحقین</p>
            <p> (1) اس اتھارٹی لیٹر کی دو سے تین عدد فوٹو کاپیاں کروا کر اپنے پا س محفوظ کر لیں۔</p>
            <p> (2) پی ڈی میں تجویز کردہ ادویات متعلقہ میڈیکل سکواڈرن ری ایمبرسمنٹ پالیسی کے مطابق مہیا کرے گا۔</p>
            <p>(3ادویا ت متعلقہ ہسپتال سے عدم ِفراہمی کی ) ہسپتال میں داخلے کی صورت میں تجویزکردہصورت میں مریض خود خریدے گا اور ان ادویا ت کی ری ایمبرسمنٹ کے لیے میڈیسن بل متعلقہ ڈاکٹر کی مہر اوردستخط کروانے کے بعد ڈسچارج سلپ ، پی اے سی ہسپتال کے ریفر فارم اور اتھارٹی لیٹر کی فوٹو کاپی کےہمراہ متعلقہ سی پی ایس سے رجوع کریں۔(مذکورہ پالیسی کے مطابق کاسمیٹکس علاج، آلات اور ادویات کے اخراجات کی ری ایمبرسمنٹ نہیں ہوسکتی )۔</p>

            <p>(4) کسی مشکل کی صورت میں 5964624-0324 / 3129 -051-9099 پر رابطہ کریں۔</p>

                 
            <p class="restricted">RESTRICTED</p>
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
        <li><img src="icons8-dashboard-24.png"><a href="dashboard.html"> <p >DASHBOARD</p></a></li>
           <li><img src="add2.png"><a href="add_patient.html"> <p >ADD PATIENT</p></a></li>
            <li><img src="view.png"><a href="view patient.php"><P>VIEW PATIENT</P></a></li>           
            <li><img src="letter.png"><a href="PREPARE_LETTER.php"><p>LETTER</p></a></li>
    
            <li><img src="logout2.png"><a href="" onclick="logout()"><p>Logout</p></a></li>
        </ul>
    
    </div>
</div>


<script>
    

    function logout() {
            localStorage.clear();
            window.location.href = 'index.html';
        }
</script>



</body>
</html>
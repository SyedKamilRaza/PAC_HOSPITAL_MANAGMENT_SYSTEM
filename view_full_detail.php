
<!DOCTYPE html>



<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS</title>
    <link rel="stylesheet" href="./dashboard.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Wittgenstein:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        .print-button {
            margin: 20px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .print-button:hover {
            background-color: #45a049;
        }

        table {
            margin: 20px;
            border-collapse: collapse;
            width: 80%;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }
    </style>
   
</head>
<body>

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





 <div class="header">


    <div class="container">
        <h2>UPDATE_INFORMATION</h2>
           

        <table id="infoTable">
      
            <tr>
               <td> S No </td>  
               <td><?php  echo ($S_NO)  ?></td>  
               <td>Employee Cat</td>
            <td><?php  echo ($EMPLOYEE_CAT)  ?></td>
               
              
            </tr>
              <tr>   
               <td>UNIT</td>  
               <td><?php  echo( $UNIT)  ?></td> 
               <td>Entitled For</td>
               <td><?php  echo ( $ENTITLED_FOR)  ?></td> 
               

             </tr>
            <tr>
            <td>Head</td>  
            <td><?php  echo ($HEAD)  ?></td>
            <td>DATED</td>
               <td><?php  echo ($DATED)  ?></td>
            
            </tr>
            <tr>
              
            <td>SVC NO </td>  
            <td><?php  echo ( $SVC_NO)  ?></td> 
            <td>Month</td>
            <td><?php  echo ($MONTH)  ?></td>   
                
           
               
            </tr>
           
            <tr>
            <td>RANK</td>  
            <td><?php  echo ($RANK)  ?></td>  
            <td>EXP DATE</td>
            <td><?php  echo($EXP_DATE)  ?></td>      
             
            
            </tr>
             <tr>
             <td>NAME</td>  
            <td><?php  echo ($NAME)  ?></td>
            <td>SING OFFCR</td>
            <td><?php  echo ($SING_OFFCR)  ?></td> 
             
              
            </tr>
            <tr>
            <td>PATIENT NAME</td>  
             <td><?php  echo ( $PATIENT_NAME)  ?></td>
                
               
              <td>RANK OF SING AUTHO</td>
              <td> <?php  echo ($RANK_OF_SING_AUTHO)  ?></td>
            
            
                
                
            </tr>
            <tr>
            <td>RELATION</td>  
            <td><?php  echo ( $RELATION)  ?></td> 
            
            <td>REFER DATE</td>
            <td><?php  echo ($REFER_DATE)  ?></td>
               
            </tr>
            <tr>
            <td>REFER TO</td>  
            <td><?php  echo ($REFER_TO)  ?></td> 
            <td>REFER BY </td> 
              <td> <?php  echo($REFER_BY)  ?></td> 

           
             
             
            </tr>
            <tr>
            <td>TEST</td>  
            <td><?php  echo ($TEST)  ?></td>  
            
             

            </tr> 

            
      
    </table>
    <button class="print-button" onclick="printTable()">Print Table</button>





    </div>
      
    <div class="side-nav">
        <div class="user">
            <img src="images/logo-removebg-preview.png" class="user-img">
            <div>
                <h2>PAKISTAN AIR FORCE</h2>
                <p>PAC HOSPITAL KAMRA</p>
            </div>
        </div>
    <ul>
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
        function logout(){
window.open('index.html');

}
    </script>




</body>
</html>





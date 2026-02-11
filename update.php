
<!DOCTYPE html>



<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS</title>
    <link rel="stylesheet" href="./dashboard.css">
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
        <form id="dateForm" action="" method="POST">
            <table>
                <tr>
                   
                    <td><label for="Relation">Relation:</label></td>
                    <td>
                        <select id="Relation" name="Relation">
                            <option value=""  selected ></option>
                            <option value="father" >father</option>
                            <option value="mother">mother</option>
                            <option value="son">son</option>
                            <option value="daughter">daughter</option>
                            <!-- Add more options as needed -->
                        </select>
                    </td>
                  
                     
                </tr>
                <tr>
                    <td><label for="unit">Unit :</label></td>
                    <td>
                        <select id="unit" name="unit">
                            <option value=""  >Select Unit </option>
                            <option value="ARF" >ARF</option>
                            <option value="MRF">MRF</option>
                            <option value="APF">APF</option>
                            <option value="PAF BASE MINHAS">PAF BASE MINHAS</option>
                            <!-- Add more options as needed -->
                        </select>




                        
                    </td>
                    <td><label for="referTo">REFER TO</label> </td>
                    <td><input type="text" id="referTo" name="referTo" value="<?php  echo ($REFER_TO)  ?>"  > </td>
                     
                </tr>
                <tr>
                    <td><label for="HEAD">HEAD:</label></td>
                    <td>
                        <select id="HEAD" name="HEAD">
                            <option value="">Select HEAD</option>
                            <option value="OFFICER COMMANDING PAC" >OFFICER COMMANDING PAC</option>
                            
                            <!-- Add more options as needed -->
                        </select>
                        <td><label for="TEST ">TEST:</label></td>
                    <td><input type="text" id="TEST " name="TEST" value="<?php  echo ($TEST)  ?>" ></td>
                    </td>
                </tr>
                <tr>
                    <td><label for="RANK">SELECT RANK:</label></td>

                    <td>
                        <select id="RANK" name="RANK">
                            <option value="" >RANK</option>
                            <option value="P/O">P/O</option>
                            <option value="F/O">F/O</option>
                            <option value="F/L">F/L</option>
                            <option value="S/L">S/L</option>
                            <option value="W/C">W/C</option>
                            <option value="G/C">G/C</option>
                            <option value="AIR/CDR">AIR/CDR</option>
                            <option value="AVM">AVM</option>
                            <option value="AM">AM</option>
                            <option value="SAC">SAC</option>
                            <option value="J/T">J/T</option>
                            <option value="CPL/T">CPL/T</option>
                            <option value="S/T">S/T</option>
                            <option value="C/T">C/T</option>
                            <option value="AWO">AWO</option>
                            <option value="WO">WO</option>
                            <option value="CWO">CWO</option>
                            
                            <!-- Add more options as needed -->
                        </select>
                    </td>
                    <td><label for="Employee_cat">Employee cat :</label></td>
                        <td>
                            <select id="Employee_cat" onchange="autoFill()"  name="Employee_cat">
                                <option value="" >Select  Employee cat</option>
                                <option value="option1" >Officer</option>
                                <option value="option2">Civilian</option>
                          
                            </select>
                        </td>
                    
                </tr>
                <tr>
                    <td><label for="name">Name:</label></td>
                    <td><input type="text" id="name" name="name" value="<?php  echo ($NAME)  ?>" ></td>
                    <td><label for="Enititled_for  ">Entitled for:</label></td>
                    <td><input type="text" id="Enititled_for " name="Enititled_for" readonly  value="officer ward"></td>
                        
                    
                    
                </tr>
                <tr>
                    <td><label for="patient_no">Patient No:</label></td>
                    <td><input type="text" id="patient_no" name="patient_no"   value="<?php  echo ($PATIENT_NAME)  ?>" ></td>
          
                  <td><label for="inputDate">Enter a date:</label></td>
                  
                   <td><input type="date" id="inputDate" name="inputDate" value="2024-06-15"></td>
                 

                </tr>
                <tr>
                    <td><label for="svc_no">SVC No:</label></td>
                    <td><input type="text" id="svc_no" name="svc_no"  value="<?php  echo ($SVC_NO)  ?>"  ></td>
                    <td><label for="Month ">Month:</label></td>
                    <td><input type="text" id="Month " name="Month"  value="<?php  echo ($MONTH)  ?>" ></td>
                                        
                </tr>
                 
                 <tr>
                    <td><label for="expiryDate ">Expiry date:</label></td>
                    <td><input type="date" id="expiryDate " name="expiryDate" ></td>

                    <td><label for="rankOfSingAutho ">RANK OF SING AUTHO:</label></td>
                    <td><input type="text" id="rankOfSingAutho " name="rankOfSingAutho"  value="<?php  echo ($RANK_OF_SING_AUTHO)  ?>" ></td>

                 </tr>
                 <tr>
                    <td><label for="singOffcr ">SIGN OFFCR:</label></td>
                    <td><input type="text" id="singOffcr " name="singOffcr"  value="<?php  echo ($SING_OFFCR)  ?>"  ></td>
                    <td><label for="referDate ">REFER DATE:</label></td>
                    <td><input type="date" id="referDate " name="referDate" ></td>

                     
                 </tr>
                 <tr>
                    <td><label for="referBy ">REFER BY:</label></td>
                    <td><input type="text" id="referBy " name="referBy"  value="<?php  echo ($REFER_BY)  ?>"  ></td>

                 </tr>
                

            </table>
            <button type="submit" name="subm">UPDATE</button>
        </form>
      <?php


      
if(isset($_POST['subm'])){

    $unit=$_POST['unit'];
    $head=$_POST['HEAD'];
    $svc_no=$_POST['svc_no'];
    $rank =$_POST['RANK'];
    $name =$_POST['name'];
    $patient_name=$_POST['patient_no'];
    $relation=$_POST['Relation'];
    $refer_to=$_POST['referTo'];
    $test=$_POST['TEST'];
    $employee_cat=$_POST['Employee_cat'];
    $entitled_for=$_POST['Enititled_for'];
    $dated=$_POST['inputDate'];
    $month=$_POST['Month'];
    $exp_date=$_POST['expiryDate'];
    $sing_offcr=$_POST['singOffcr'];
    $rank_of_sing_autho=$_POST['rankOfSingAutho'];
    $refer_date=$_POST['referDate'];
    $refer_by=$_POST['referBy'];
     
     
     
    $sql1=" update  insert_details set UNIT='{$unit}',HEAD='{$head}',SVC_NO='{$svc_no}',RANK='{$rank}',NAME='{$name}',PATIENT_NAME='{$patient_name}',RELATION='{$relation}',REFER_TO='{$refer_to}',TEST='{$test}',EMPLOYEE_CAT='{$employee_cat}',ENTITLED_FOR='{$entitled_for}',DATED='{$dated }',MONTH='{$month}',EXP_DATE='{ $exp_date}',SING_OFFCR='{$sing_offcr}',RANK_OF_SING_AUTHO='{$rank_of_sing_autho}',REFER_DATE='{$refer_date}',REFER_BY='{$refer_by}' where S_NO='{$S_NO}'";
      
    if($conn->query($sql1)===true){
           
      echo "<h1>Updated</h1>";
  
   }
    else{
  
       echo'error occured'.$conn->error;
  
    }
  
  
  }
  
  



   
     

      
   

  
       ?>
      
    </div>
      
    <div class="side-nav">
        <div class="user">
            <img src="images/user.png" class="user-img">
            <div>
                <h2>PAKISTAN AIR FORCE</h2>
                <p>PAC HOSPITAL KAMRA</p>
            </div>
        </div>
        <ul id="unordered">
        <ul id="unordered">
            <li><img src="icons8-dashboard-24.png"><a href="dashboard.php"> <p >Main Panel</p></a></li>
            <li><img src="add2.png"><a href="add_patient.html"> <p >Enroll Patient</p></a></li>
             <li><img src="view.png"><a href="view patient.php"><P>Manage Patient</P></a></li>           
             <li><img src="letter.png"><a href="PREPARE_LETTER.php"><p>Letter Issuance</p></a></li>
             <li><img src="logout2.png"><a href="index.html" onclick="logout()"><p>Exit </p></a></li>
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
    function autoFill() {
        var dropdown = document.getElementById("Employee_cat");
        var selectedValue = Employee_cat.value;
        var Enititled_for  = document.getElementById("Enititled_for ");

        switch (selectedValue) {
            case "option1":
                Enititled_for .value = "Officer ward";
                break;
            case "option2":
                Enititled_for .value = "General ward ";
                break;
            
            default:
                Enititled_for .value = "";
                break;
        }
    }
    function logout(){
window.open('index.html');

}
</script>



</body>
</html>





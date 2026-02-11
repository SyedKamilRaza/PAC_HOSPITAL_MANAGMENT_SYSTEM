<!DOCTYPE html>



<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS</title>
    <link rel="stylesheet" href="./dashboard.css">
    <style>
   .submit-button {
    display: inline-block;
    font-size: 15px;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    width: 80px;
    margin-left: 25px;
    height: 30px;
    color: #fff;
    background: linear-gradient(45deg, #ff0000, #cb0000);
    border: none;
    border-radius: 8px;
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease 0s;
    cursor: pointer;
    font-family: sans-serif;
}

.submit-button:hover {
    background: linear-gradient(45deg, #cb0000, #ff0000); /* Reverse gradient colors */
    box-shadow: 0 12px 20px rgba(0, 0, 0, 0.2); /* Increase shadow on hover */
    transform: translateY(-3px); /* Slightly lift the button */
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
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            background: #fff0;
            border-radius: 8px;
         
            margin-bottom: 20px;
        }

        h1, h2 {
            text-align: center;
            color: #f9f9f9;
            margin-bottom: 20px;
        }

        form {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin-bottom: 11px;
    backdrop-filter: blur(5px);
    background: linear-gradient(45deg, #1353b3d1, #566883);
    width: 680px;
    height: 371px;
    margin-left: 388px;
    border: 4px solid rgb(243 240 241);
    justify-content: center;
    border-radius: 10px; /* Adds rounded corners */
    box-shadow: 0 4px 15px rgba(0, 0, 0);
    color: #fff; /* Ensures that the text color contrasts well with the background */
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
form:hover {
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); /* Darker and larger shadow on hover */
    transform: translateY(-5px); /* Slight lift effect on hover */
}
label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: rgb(243 240 241);
}
        input[type="text"], input[type="tel"], input[type="date"], select {
            padding: 7px;
            margin-bottom: 13px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 87%;
            box-sizing: border-box;
            margin-left: 18px;
            margin-top: 5px;
        }

        input[type="submit"], button[type="submit"] {
            padding: 6px 20px;
            background-color: #020741;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 16px;
            width: auto;
            /* margin: 0 auto; */
            display: block;
        }

        input[type="submit"]:hover, button[type="submit"]:hover {
            background-color: #218838;
        }

        .tables-container {
            display: flex;
            justify-content: space-between;
            margin-top: -51px;
        
        }

        .table1-container, .table2-container {
            width: 48%;
        }
        .table2-container {

            margin-top: 100px;
            margin-right: 140px;


        }
        .table2-container input{

            width: 150px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
         
        }

        th, td {
            /* border: 2px solid #ddd; */
          
            text-align: center;
            height: 36px;
            
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child() {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .info-label {
            font-weight: bold;
        }

        .info-value {
            font-weight: normal;
            margin-left: 10px;
        }

        .info-container {
            text-align: center;
            margin-bottom: 20px;
            width: 400px;
        }

        .info-container td {
            width: 200px;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .tables-container {
                flex-direction: column;
            }

            .table1-container, .table2-container {
                width: 100%;
                margin-bottom: 15px;
            }

            input[type="submit"], button[type="submit"] {
                width: 100%;
                margin-top: 15px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }

            input[type="submit"], button[type="submit"] {
                font-size: 14px;
                padding: 8px;
            }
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
  
// condition ? value_if_true : value_if_false;
// :, its mean else
//The ternary operator is a shorthand for an if-else statement and has the following syntax:
    //The part before the ? is the condition.
//The part after the ? and before the : is what happens if the condition is true.
//The part after the : is what happens if the condition is false.


$relative_id=$_GET['relative_id'];

echo $relative_id;
echo $relative_id;
echo $relative_id;
echo $relative_id;





$sql="select  * from  relative where 	RELATIVE_ID={$relative_id}";

$result=$conn->query($sql);

while ($row=$result->fetch_assoc()){

    $relative_id=$row['RELATIVE_ID'];
    $name = $row['NAME'];
    $relation = $row['RELATION'];
    $cnic = $row['CNIC'];
    $special_remarks = $row['SPECIAL_REMARKS'];
    $mobile_no = $row['MOBILE_NO'];
    $dob = $row['DOB'];
   
}

  
   echo $mobile_no








?>
 <div class="header">


 <div class="table2-container">
    <form  action="update_relative.php?relative_id=<?php echo $relative_id; ?>" method="POST">
                <table class="table1">
                    <tr>
                    <input type="hidden" name="relative_id" value="<?php echo $relative_id; ?>">
                        <td><label for="name">Name:</label></td>
                        <td><input style="text-transform: capitalize;" type="text" id="name" name="name" value="<?php echo$name; ?>"></td>
                        <td><label for="mobile">Mobile Number</label></td>
                        <td><input maxlength="12"
                        pattern="\d{4}-\d{7}"
                        placeholder="0000-0000000"
                        oninput="formatMobile(event)"type="tel" id="mobile" name="mobile" value="<?php echo$mobile_no; ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="Relation">Relation:</label></td>
                        <td>
                            <select id="Relation" name="Relation"required>
                            <option value="<?php echo$relation; ?>">  <?php echo$relation; ?></option>
                                <option value="F/O">F/O</option>
                                <option value="MOTHER">MOTHER</option>
                                <option value="SPOUSE">SPOUSE</option>
                                <option value="S/O">S/O</option>
                                <option value="D/O">D/O</option>
                            </select>
                        </td>
                        <td><label for="cnic_no">CNIC NO</label></td>
                        <td><input maxlength="14"
                        pattern="\d{5}-\d{8}"
                        placeholder="00000-00000000"
                        oninput="formatCNIC(event)"type="text" id="cnic_no" name="cnic_no" value="<?php echo$cnic; ?>"></td>
                    </tr>
                    <tr>
                        <td><label for="DOB">DOB</label></td>
                        <td><input type="date" id="DOB" name="DOB" value="<?php echo$dob; ?>"></td>
                        <td><label for="special_remarks">Special Remarks</label></td>
                        <td>
                            <select id="special_remarks" name="special_remarks"required>
                            <option value="<?php echo$special_remarks; ?>">  <?php echo$special_remarks; ?></option>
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
                    <tr>
                        <td><label for="relative_entitlement">Referral Entitlement</label></td>
                        <td>
                            <select id="relative_entitlement" name="relative_entitlement">
                                <option value="Yes">Yes</option>
                                <!-- Add more options as needed -->
                            </select>
                        </td>
                    </tr>
                </table>
               

                <button   class="submit_button"  name="subm"     type="submit">Submit</button>
                <button  class="submit-button" ><a  style="color:white" href="view patient.php">Cancel</a></button>
            </form>
        </div>
      <?php


      
if (isset($_POST['subm'])) {
    // Retrieve inputs and sanitize them
    $relative_id = !empty($_POST['relative_id']) ? $_POST['relative_id'] : null;
    $relation = !empty($_POST['Relation']) ? $_POST['Relation'] : null;
    $cnic_no = !empty($_POST['cnic_no']) ? $_POST['cnic_no'] : null;
    $special_remarks = !empty($_POST['special_remarks']) ? $_POST['special_remarks'] : null;
    $name = !empty($_POST['name']) ? $_POST['name'] : null;
    $dob = !empty($_POST['DOB']) ? $_POST['DOB'] : null;
    $mobile_no = !empty($_POST['mobile']) ? $_POST['mobile'] : null;

    // Construct the SQL query dynamically
    $updates = [];
    if ($name !== null) $updates[] = "NAME = '{$name}'";
    if ($cnic_no !== null) $updates[] = "CNIC = '{$cnic_no}'";
    if ($relation !== null) $updates[] = "RELATION = '{$relation}'";
    if ($special_remarks !== null) $updates[] = "SPECIAL_REMARKS = '{$special_remarks}'";
    if ($dob !== null) $updates[] = "DOB = '{$dob}'";
    if ($mobile_no !== null) $updates[] = "MOBILE_NO = '{$mobile_no}'";

    if (!empty($updates)) {
        $updates_query = implode(", ", $updates);
        $sql1 = "UPDATE relative SET $updates_query WHERE RELATIVE_ID = '{$relative_id}'";
        
        // Execute the query
        if ($conn->query($sql1) === true) {
            echo "<h1>Updated</h1>";
        } else {
            echo 'Error occurred: ' . $conn->error;
        }
    } else {
        echo 'No fields to update.';
    }
}

  
  



   
     

      
   

  
       ?>
      
    </div>
    <div class="navbar">
            <h1>Update Relative</h1>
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
            dateOutput.innerHTML = Date: ${date.toLocaleDateString(undefined, options)};
        } else {
            dateOutput.innerHTML = "Date: Not provided";
        }
    }
    function formatCNIC(event) {
            var input = event.target;
            var value = input.value.replace(/\D/g, ''); // Remove non-numeric characters

            // Format value as 00000-00000000
            if (value.length > 5) {
                value = value.slice(0, 5) + '-' + value.slice(5, 13);
            }

            input.value = value;
        }
        function formatMobile(event) {
            var input = event.target;
            var value = input.value.replace(/\D/g, ''); // Remove non-numeric characters

            // Format value as 0000-0000000
            if (value.length > 4) {
                value = value.slice(0, 4) + '-' + value.slice(4, 11);
            }

            input.value = value;
        }
    
</script>



</body>
</html>
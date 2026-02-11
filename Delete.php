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
if  (isset($_GET['self_id'])){

  $self_id=$_GET['self_id'];
}
else{
  $self_id=null;
}
if  (isset($_GET['relative_id'])){

  $relative_id=$_GET['relative_id'];
}
else{
  $relative_id=null;
}





if($self_id!==null){
  header("Location: view patient.php");
  $sql = "DELETE FROM self WHERE SELF_ID={$self_id}";
  $sql1 = "DELETE FROM relative WHERE FOREIGN_KEY={$self_id}";

if ($conn->query($sql)===true){
    
  $conn->query($sql1);
    
    
  echo " ";
 
}

else {
    echo "error occured";
}

}


if($relative_id!==null){
  header("Location: view patient.php");
  $sql="delete from relative where  RELATIVE_ID={$relative_id}";
  
  if ($conn->query($sql)===true){
   
      
    echo " ";
   
  }
  
  else {
      echo "error occured";
  }
  
  }





?> 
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

$sql = "SELECT COUNT(*) AS total FROM  self";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Output data of each row
    $row = $result->fetch_assoc();
    $total_no_persons= $row["total"];

} else {
    echo "0 results";
}
$sql1 = "SELECT COUNT(*) AS count_current_month FROM yourmaintable WHERE MONTH(REFER_DATE) = MONTH(CURDATE()) AND YEAR(REFER_DATE) = YEAR(CURDATE())";
$result1 = $conn->query($sql1);
$count_current_month = $result1->fetch_assoc()['count_current_month'];

// Query 2: Count all rows where REFER_DATE year is equal to the current year
$sql2 = "SELECT COUNT(*) AS count_current_year FROM yourmaintable WHERE YEAR(REFER_DATE) = YEAR(CURDATE())";
$result2 = $conn->query($sql2);
$count_current_year = $result2->fetch_assoc()['count_current_year'];

// Query 3: Count all rows in the table
$sql3 = "SELECT COUNT(*) AS total_count FROM yourmaintable";
$result3 = $conn->query($sql3);
$total_count = $result3->fetch_assoc()['total_count'];






?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="dashboardstyle.css">
    <link rel="stylesheet" href="./dashboard.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Wittgenstein:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Wittgenstein:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    


<body onload="clock(), caca()" >
    
      <div class="header">   
        <div class="navbar">
        <h1>
            <span class="remaining-text">WELCOME TO</span> 
            <span class="prms">PRMS</span> 
            <span class="remaining-text">MAIN PANEL</span>
        </h1>

         </div>
  

<div id="container" >


    <div id="patientreg" class="same"><a href=""><i class="fa-solid fa-users fa-beat"></i></a>

        <p>Person Enroll: </p>
        <p id="enroll"><?php   echo $total_no_persons  ?> </p>
        
        </div>
        <div id="letter" class="same">
        <a href="#"><i class="fa-solid fa-envelope fa-bounce"></i></a>
        
        <h3 style="font-size: 15px; margin-top: 12px; margin-left: 134px;font-family: sans-serif; color:rgb(6 6 6 / 87%);">Letter Generated</h3>

<p style="font-size: 15px; margin-top: 6px; margin-left: 0;">
    <span style="display: inline-block; vertical-align: top;    margin-left: 146px;">Month:</span>
    <span id="monthly-count" style="display: inline-block; vertical-align: top; margin-left: 5px;"><?php echo $count_current_month; ?></span>
</p>

<p style="font-size: 15px; margin-top: 6px; margin-left: 0;">
    <span style="display: inline-block; vertical-align: top;    margin-left: 146px;">Year:</span>
    <span id="yearly-count" style="display: inline-block; vertical-align: top; margin-left: 18px;"><?php echo $count_current_year; ?></span>
</p>

<p style="font-size: 15px; margin-top: 6px; margin-left: 0;">
    <span style="display: inline-block; vertical-align: top;    margin-left: 144px;">Total:</span>
    <span id="total-count" style="display: inline-block; vertical-align: top; margin-left: 17px;"><?php echo $total_count; ?></span>
</p>


    </div>
<div id="timer"class="same"> 
    
    <a href=""><i class="fa-regular fa-clock fa-spin"></i></a>
    <p>Time:</p>
 <p id="clock"></p>
</div>


</div>

<div id="about-us" class="about-section">
    <h2>About Us</h2>
    <p>I'm <strong>SHEIKH_OKKASHA</strong>, the founder of this website dedicated to the Pakistan Air Force. I aim to provide insights into the PAF’s legacy and contributions to national and global security.</p>
    <p>For questions or further information, please contact me at <a href="#" id="email-link">My Email</a> or call me at <a href="#" id="phone-link">MY NUMBER</a>.</p>
    <p style="word-spacing: 5px;" id="hidden-info" class="hidden-info">
        Email: <a href="mailto:okkasha0001@gmail.com">okkasha0001@gmail.com</a>
        Phone: <a href="tel:03438923116">03438923116</a>
    </p>
</div>

</div> 
<style>
   #monthly-count {
    font-size: 15px;
    font-weight: normal;
    color: rgb(237 0 0);
    font-family: "Oswald", sans-serif;
    margin-top: 20px;
    margin-top: -4px;
    margin-left: 150px;
    animation: blink 1s infinite; /* Apply the blinking animation */
}

@keyframes blink {
    0%, 100% {
        opacity: 1; /* Fully visible */
    }
    50% {
        opacity: 0; /* Invisible */
    }
}
#yearly-count {
    font-size: 15px;
    font-weight: normal;
    color: rgb(237 0 0);
    font-family: "Oswald", sans-serif;
    margin-top: 20px;
    margin-top: -4px;
    margin-left: 150px;
    animation: blink 1s infinite; /* Apply the blinking animation */
}

@keyframes blink {
    0%, 100% {
        opacity: 1; /* Fully visible */
    }
    50% {
        opacity: 0; /* Invisible */
    }
}

#total-count {
    font-size: 15px;
    font-weight: normal;
    color: rgb(237 0 0);
    font-family: "Oswald", sans-serif;
    margin-top: 20px;
    margin-top: -4px;
    margin-left: 150px;
    animation: blink 1s infinite; /* Apply the blinking animation */
}

@keyframes blink {
    0%, 100% {
        opacity: 1; /* Fully visible */
    }
    50% {
        opacity: 0; /* Invisible */
    }
}
    .header {
    width: 100%;
    height: 100vh;
    position: relative;
    top: 0;
    left: 0;
    right: 0;
    background-image: url(test-tube.jpg);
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
#container {
    width: 82%;
    height: 180px;
    margin: 180px 220px 80px;
    display: flex;
    justify-content: space-around;
    background: rgba(0, 0, 0, .3);
    border-radius: 30px;
    transition: transform 0.3s ease, cursor 0.3s ease; /* Smooth transition for transform and cursor */
    cursor: grab; /* Default cursor */
}

#container:active {
    cursor: grabbing; /* Cursor while clicking */
}


    #timer a i {
        margin-top: 0px;
        color: rgb(16, 114, 21);
        border: 3px solid rgb(16, 138, 46);
       
    }
    #letter a i {
    color: coral;
    border: 3px solid coral;
  
}
#patientreg a i {
    color: rgb(79, 128, 233);
    border: 3px solid rgb(24, 132, 204);
    
    border-radius: 100px;
}
.same {
    height: 120px;
    width: 280px;
    border-radius: 20px;
    margin-top: 30px;
}
.same p {
    margin-left: 135px;
    font-weight: bold;
    margin-top: 19px;
    font-size: 16px;
    font-family: sans-serif;
    color: rgb(6 6 6 / 87%);
}

#clock {
    font-size: 25px;
    font-weight: normal;
    color: rgb(237 0 0);
    font-family: "Oswald", sans-serif;
    margin-top: 20px;
    margin-top: 35px;
    margin-left: 150px;
}
#enroll{
    font-size: 25px;
    font-weight: normal;
    color: rgb(237 0 0);
    font-family: "Oswald", sans-serif;
    margin-top: 20px;
    margin-top: 35px;
    margin-left: 185px; 
    animation: blink 1s infinite; /* Apply the blinking animation */
}

@keyframes blink {
    0%, 100% {
        opacity: 1; /* Fully visible */
    }
    50% {
        opacity: 0; /* Invisible */
    }
}
.same a {
    position: absolute;
    top: 226px;
    margin-left: 30px;
}
#container {
    width: 82%;
    height: 180px;
    margin: 180px 220px 80px; /* Adjusted margin to leave space for the About Us section */
    display: flex;
    justify-content: space-around;
    background: rgba(0, 0, 0, .3);
    border-radius: 30px;
}

/* About Us Section Styles */
.about-section {
    background: rgba(0, 0, 0, .1);
    border-radius: 15px;
    padding: 20px;
    margin: 0 auto;
    width: 80%;
    margin-left: 340px;
    max-width: 800px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    font-family: "Roboto", sans-serif;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.about-section:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.about-section h2 {
    font-size: 28px;
    color: #333;
    margin-bottom: 15px;
}

.about-section p {
    font-size: 18px;
    color: #232020;
    line-height: 1.6;
    margin-bottom: 10px;
}

.about-section a {
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

.about-section a:hover {
    color: #0056b3;
    text-decoration: underline;
}

.about-section strong {
    font-weight: bold;
    color: #333;
}

.hidden-info {
    display: none;
    margin-top: 10px;
    font-size: 18px;
}

.hidden-info a {
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
}

.hidden-info a:hover {
    color: #0056b3;
}
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes textShadow {
    0% {
        text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
    50% {
        text-shadow: 0 0 15px rgba(0, 0, 0, 0.7);
    }
    100% {
        text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
}

/* Apply animations to text elements */
.about-section h2,
.about-section p,
.about-section a,
.hidden-info {
    animation: fadeIn 1s ease-in;
}

.about-section a:hover {
    animation: textShadow 2s infinite;
}
/* Define the keyframes for text color change */
@keyframes colorChange {
    0% {
        color: #007bff;
    }
    50% {
        color: #0056b3;
    }
    100% {
        color: #007bff;
    }
}

/* Apply the animation to text elements on hover */
.about-section a:hover {
    animation: colorChange 1s ease-in-out;
}
/* Define the keyframes for the fade-in animation */
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Apply the animation to the text elements */
.about-section h2,
.about-section p,
.about-section a,
.hidden-info {
    animation: fadeIn 1s ease-in;
}

/* You can also add a hover effect to animate text color or shadow */
.about-section a:hover {
    animation: textGlow 1s ease-in-out infinite;
}

/* Define the keyframes for the text-glow effect */
@keyframes textGlow {
    0% {
        text-shadow: 0 0 5px #007bff;
    }
    50% {
        text-shadow: 0 0 20px #007bff, 0 0 30px #007bff;
    }
    100% {
        text-shadow: 0 0 5px #007bff;
    }
}
Example 2: Text Shadow Animation
CSS
css
Copy code
/* Define the keyframes for the text-shadow animation */
@keyframes textShadow {
    0% {
        text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
    50% {
        text-shadow: 0 0 15px rgba(0, 0, 0, 0.7);
    }
    100% {
        text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
}

/* Apply the animation to text elements */
/* .about-section h2, */
.about-section p,
.about-section a {
    animation: textShadow 2s infinite;
}


/* Define the keyframes for various animations */
@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes textShadow {
    0% {
        text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
    50% {
        text-shadow: 0 0 15px rgba(0, 0, 0, 0.7);
    }
    100% {
        text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-30px);
    }
    60% {
        transform: translateY(-15px);
    }
}

@keyframes colorTransition {
    0% {
        color: #007bff;
    }
    50% {
        color: #ff5722; /* Change to a different color */
    }
    100% {
        color: #007bff;
    }
}

@keyframes textScale {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.2); /* Scale up */
    }
}

@keyframes rotateText {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

/* Apply animations to text elements */
.about-section h2,
.about-section p,
.about-section a,
.hidden-info {
    animation: fadeIn 0s ease-in, textShadow 1s infinite;
    cursor: grab;
}

.about-section h2 {
    animation: bounce 2s infinite, fadeIn 1s ease-in;
}

.about-section a {
    animation: colorTransition 1s infinite, textScale 1s ease-in-out infinite;
}

.hidden-info {
    animation: fadeIn  ease-in;
}

.hidden-info a {
    animation: textShadow 0s infinite;
}
@keyframes blinkAndColorChange {
    0% {
        opacity: 1;
        color: #03e9f4;
    }
    50% {
        opacity: 0;
        color: #03e9f4;
    }
    100% {
        opacity: 1;
        color: #03e9f4;
    }
}

/* Apply the animation to the .prms element */
.prms {
    animation: blinkAndColorChange 1s infinite; /* Adjust duration as needed */
}
.remaining-text {
            transition: transform 0.3s ease, cursor 0.3s ease; /* Smooth transition for transform and cursor */
        }

        .remaining-text:hover {
            transform: scale(6.1); /* Make text slightly larger on hover */
            cursor: grab; /* Change cursor to indicate draggable */
        }









</style>
<script ty="dash.js">
function clock() {
    setInterval(function() {
        var a = new Date();

        // Convert to Pakistani Standard Time (PST)
        var pstTime = new Date(a.getTime() + (5 * 60 * 60 * 1000));

        var h = pstTime.getUTCHours();
        var m = pstTime.getUTCMinutes();
        var s = pstTime.getUTCSeconds();
        var ampm = "AM";

        if (h == 0) {
            h = 12; // Midnight hour
        } else if (h > 12) {
            h = h - 12;
            ampm = "PM";
        } else if (h == 12) {
            ampm = "PM"; // Noon hour
        }

        if (s < 10) {
            s = "0" + s;
        }
        if (m < 10) {
            m = "0" + m;
        }

        document.getElementById('clock').innerHTML = h + ":" + m + ":" + s + " " + ampm;
    }, 1000);
}


function caca(){
 document.getElementsByTagName('p')[1].style.color='rgb(206, 82, 38)';


}
function logout(){
window.open('index.php');

}
document.addEventListener('DOMContentLoaded', function () {
    const emailLink = document.getElementById('email-link');
    const phoneLink = document.getElementById('phone-link');
    const hiddenInfo = document.getElementById('hidden-info');

    emailLink.addEventListener('click', function (event) {
        event.preventDefault();
        hiddenInfo.style.display = hiddenInfo.style.display === 'none' ? 'block' : 'none';
    });

    phoneLink.addEventListener('click', function (event) {
        event.preventDefault();
        hiddenInfo.style.display = hiddenInfo.style.display === 'none' ? 'block' : 'none';
    });
});


 
</script>
    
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

</body>


</html
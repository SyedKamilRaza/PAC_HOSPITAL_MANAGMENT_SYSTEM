
<?php
// Establish a PDO connection (replace with your actual database credentials)
$host = 'localhost'; // Your database host
$dbname = 'prms_database'; // Your database name
$username = 'root'; // Your database username
$password = ''; // Your database password
$conn = new mysqli($host, $username, $password, $dbname);
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database $dbname :" . $e->getMessage());
}
$sql = "SELECT PASSWORD	 FROM user_management";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
       $password=$row["PASSWORD"];
    }

}





if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = 'Admin'; // Replace with the actual username
    $oldPassword = $_POST['oldPassword'];
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['confirmPassword'];

    // Check if newPassword and confirmPassword are the same





    
    if ($oldPassword === $password){

    if ($newPassword === $confirmPassword) {
        // Prepare the SQL statement
        $stmt = $pdo->prepare("UPDATE user_management SET PASSWORD = :newPassword WHERE username = :username AND PASSWORD = :oldPassword");

        // Bind parameters
        $stmt->bindParam(':newPassword', $newPassword);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':oldPassword', $oldPassword);

        // Execute the statement
        if ($stmt->execute()) {
  
            echo "<script>alert('Password updated successfully.');</script>";
        } else {
            echo "<script>alert('Failed to update the password.');</script>";
        }
    } else {
        echo "<script>alert('New password and confirm password do not match');</script>";

    }
}
 else{
    echo "<script>alert('Old password is incorrect');</script>";
   
 }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/weblogo.png">
    <title>Login</title>
    <style>


  .logo {
    display: flex;
    align-items: center;
    margin-top: -1168px;
    margin-bottom: 14px;
    justify-content: center;
    height: 100px;
    padding: 10px;
    border-radius: 10px;
    width: 1018px;
    margin-left: 163px;
    background: rgba(0, 0, 0, 0.5);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    cursor: pointer;
}

.logo:hover {
    transform: scale(1.05); /* Slightly bigger on hover */
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.5); /* Enhanced shadow effect */
    cursor: grab; /* Change cursor to grab on hover */
}

.logo:active {
    cursor: grabbing; /* Change cursor to grabbing when clicked */
}


.logo:hover {
  background: rgba(0, 0, 0, 0.7);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.5);
}

@keyframes blink {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0;
    }
}

.logo-icon {
    font-size: 2rem;
    font-weight: bold;
    font-family: monospace;
    color: #03e9f4;
    margin-right: 10px;
    margin-top: -4px;
    transition: transform 0.3s ease, color 0.3s ease;
    animation: blink 1s infinite;
}

.logo-icon:hover {
    transform: scale(1.1); /* Slightly bigger on hover */
    animation: blink 0.5s infinite; /* Faster blink on hover */
}

.logo-text {
  font-size: 26px;
  color: #fff;
  max-width: 600px;
  font-family: monospace;
  text-align: center;
  line-height: 1.4;
}

.logo_text {
    margin-right: 15px;
    font-size: 2.2rem;
    color: #fff;
    margin-left: -16px;
    font-family: monospace;
    margin-top: 71px;
    text-align: center;
    margin-bottom: 70px;
    line-height: 0.4;
}
.logo-icon, .logo-text, .logo_text {
    transition: transform 0.3s ease, color 0.3s ease;
}

.logo-icon:hover, .logo-text:hover, .logo_text:hover {
    transform: scale(1.1); /* Slightly bigger */
}
.logo-icon:hover {
  color: #fff;
}


   body {
    margin:0;
    padding:0;
    font-family: sans-serif;
    background: rgb(11,39,160);
  background: radial-gradient(circle, rgba(11,39,160,0.6474789744999563) 3%, rgba(18,63,87,1) 100%); 
    overflow: hidden;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  
  
    }
    html {
    height: 100vh;
    width: 100%;
  }
  .pak {
  position: absolute;
  width: 1100px;
  height: 700px;
  background: rgba(0, 0, 0, .5);
  z-index: -1;
  box-shadow: 0 15px 25px rgba(0, 0, 0, .6);
  left: 10%;
  top: 0%;
  border-radius: 20px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: grab;
}

.pak:hover {
  transform: scale(1.05);
  box-shadow: 0 20px 30px rgba(0, 0, 0, .8);
}

.pak:active {
  cursor: grabbing;
}
.login-box {
    position: absolute;
    height: 500px;
    top: 73%;
    left: 37%;
    width: 300px;
    padding: 40px;
    transform: translate(-50%, -50%);
    border-radius: 10px;
    font-family: Arial, Helvetica, sans-serif;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5); /* Adds a shadow effect */
}

.login-box:hover {
    transform: translate(-50%, -50%) scale(1.05); /* Slightly enlarges the box */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Adds a shadow effect */
}

  
.login-box h2 {
    margin: 0 0 30px;
    padding: 0;
    color: #fff;
    text-align: center;
    animation: fadeInSlideDown 3s ease-in-out infinite; /* Applying infinite animation */
}

@keyframes fadeInSlideDown {
    0% {
        opacity: 0;
        transform: translateY(-20px);
    }
    50% {
        opacity: 1;
        transform: translateY(0);
    }
    100% {
        opacity: 0;
        transform: translateY(-20px);
    }
}

  .login-box .user-box {
    position: relative;
    animation: zoomIn 1s ease-in-out;
}

@keyframes zoomIn {
    from {
        opacity: 0;
        transform: scale(0.8);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

  
.login-box .user-box input {
    width: 100%;
    padding: 10px 0;
    font-size: 16px;
    color: #fff;
    margin-bottom: 30px;
    border: none;
    border-bottom: 1px solid #fff;
    outline: none;
    background: transparent;
}

.login-box .user-box label {
    position: absolute;
    top: 0;
    left: 0;
    padding: 10px 0;
    font-size: 16px;
    color: #fff;
    pointer-events: none;
    transition: 0.5s;
}

.login-box .user-box input:focus ~ label,
.login-box .user-box input:valid ~ label {
    top: -20px;
    left: 0;
    color: #03e9f4;
    font-size: 12px;
    animation: blinkLabel 1s infinite alternate;
}

@keyframes blinkLabel {
    0% {
        opacity: 1;
        color: #03e9f4;
    }
    50% {
        opacity: 0.5;
        color: #fff;
    }
    100% {
        opacity: 1;
        color: #03e9f4;
    }
}

  .login-box form a {
    position: relative;
    display: inline-block;
    padding: 10px 20px;
    color: #03e9f4;
    font-size: 16px;
    text-decoration: none;
    text-transform: uppercas;
    overflow: hidden;
    transition: .5s;
    margin-top: 40px;
    letter-spacing: 4px
  }
  
  .login-box a:hover {
    background: #03e9f4;
    color: #fff;
    border-radius: 5px;
    box-shadow: 0 0 5px #03e9f4,
                0 0 25px #03e9f4,
                0 0 50px #03e9f4,
                0 0 100px #03e9f4;
  }
  
  .login-box a span {
    position: absolute;
    display: block;
  }
  
  .login-box a span:nth-child(1) {
    top: 0;
    left: -100%;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, transparent, #03e9f4);
    animation: btn-anim1 1s linear infinite;
  }
  
  @keyframes btn-anim1 {
    0% {
      left: -100%;
    }
    50%,100% {
      left: 100%;
    }
  }
  
  .login-box a span:nth-child(2) {
    top: -100%;
    right: 0;
    width: 2px;
    height: 100%;
    background: linear-gradient(180deg, transparent, #03e9f4);
    animation: btn-anim2 1s linear infinite;
    animation-delay: .25s
  }
  
  @keyframes btn-anim2 {
    0% {
      top: -100%;
    }
    50%,100% {
      top: 100%;
    }
  }
  
  .login-box a span:nth-child(3) {
    bottom: 0;
    right: -100%;
    width: 100%;
    height: 2px;
    background: linear-gradient(270deg, transparent, #03e9f4);
    animation: btn-anim3 1s linear infinite;
    animation-delay: .5s
  }
  
  @keyframes btn-anim3 {
    0% {
      right: -100%;
    }
    50%,100% {
      right: 100%;
    }
  }
  
  .login-box a span:nth-child(4) {
    bottom: -100%;
    left: 0;
    width: 2px;
    height: 100%;
    background: linear-gradient(360deg, transparent, #03e9f4);
    animation: btn-anim4 1s linear infinite;
    animation-delay: .75s
  }
  
  @keyframes btn-anim4 {
    0% {
      bottom: -100%;
    }
    50%,100% {
      bottom: 100%;
    }
  }
  button {
    display: inline;
    padding: 0;
    background-color: transparent;
    color: rgb(0, 255, 242);
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    font-size: large;
    font-family: sans-serif;
  }
  .hospital-pic {
    height: 343px;
    width: 579px;
    margin-left: 138px;
    margin-top: 245px;
    border-radius: 8px;
    /* background-image: url(./whatsapp.jpg); */
    background-repeat: no-repeat;
    background-position: center;
    transition: box-shadow 0.3s ease, transform 0.6s ease;
    /* Changes the cursor to a hand icon */
  }
@keyframes shake {
    0% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    50% { transform: translateX(10px); }
    75% { transform: translateX(-10px); }
    100% { transform: translateX(0); }
}
.log-pic {
    height: 343px;
    width: 579px;
    margin-left: 138px;
    margin-top: 245px;
    border-radius: 8px;
    background-image: url(./whatsapp.jpg);
    background-repeat: no-repeat;
    background-position: center;
    transition: box-shadow 0.3s ease, transform 0.6s ease;
    cursor: pointer; /* Changes the cursor to a hand icon */
}

@keyframes rubber {
    0% { transform: scale(1) translateY(-50%); }
    25% { transform: scale(1.1) translateY(-50%); }
    50% { transform: scale(0.9) translateY(-50%); }
    75% { transform: scale(1.1) translateY(-50%); }
    100% { transform: scale(1) translateY(-50%); }
}

.logo1 {
    position: absolute;
    top: 50%;
    right: 250px;
    transform: translateY(-50%);
    width: 324px;
    height: 287px;
    background-image: url(./PAClogo.jpg);
    
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    z-index: 1;
    border-radius: 93px;
    box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5); /* Adds a shadow effect */
    cursor: grab; /* Indicates draggable */
    transition: box-shadow 0.3s, transform 0.3s; /* Smooth transition for shadow and transformation */
}

.logo1:active {
    cursor: grabbing; /* Indicates the item is being dragged */
    animation: rubber 0.5s; /* Apply rubber animation when clicked */
}

.red-ball {
    position: absolute;
    width: 50px;
    height: 50px;
    box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
    background-color: rgb(0 0 0 / 32%);
    border-radius: 50%;
    top: 60%;
    left:83%;
    cursor: grab; /* Indicates draggable */
    transition: transform 0.3s ease; /* Smooth transition */
    animation: bounce 2s infinite; /* Bouncing effect */
}

.red-ball:active {
    cursor: grabbing; /* Indicates the item is being dragged */
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-30px); /* Bounces up */
    }
    60% {
        transform: translateY(-15px); /* Bounces down */
    }
}


    </style>
</head>
<body>
    <div class="pak"></div>

    <div class="login-box">
        <h2>Login</h2>
        <form action="login.php" method="post" id="loginForm" onsubmit="return validateForm()">
            <!-- Dummy Fields for Autofill Prevention -->
            <input type="text" name="dummy" style="display:none" autocomplete="off">
            <input type="password" name="dummy-password" style="display:none" autocomplete="off">
        
            <div class="user-box">
                <input type="text" name="username" autocomplete="off" id="username">
                <label for="username">Username</label>
            </div>
            <div class="user-box">
                <input type="password" name="password" autocomplete="new-password" id="password">
                <label for="password">Password</label>
            </div>
            <a href="#">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <button type="submit" id="submitButton">Submit</button>
            </a>
            <a href="#" id="forgotPasswordLink">Forgot Password?</a> <!-- Forgot Password Link -->
        </form>
    </div>

    <!-- Forgot Password Modal -->
    <div id="forgotPasswordModal" style="display:none;">
        <div class="login-box">
            <span class="close">&times;</span>
            <h2>Forgot Password</h2>
            <form action="index.php" method="post" id="loginForm">
                <div class="user-box">
                    <input type="password" name="oldPassword" id="oldPassword" required>
                    <label for="oldPassword">Old Password</label>
                </div>
                <div class="user-box">
                    <input type="password" name="newPassword" id="newPassword" required>
                    <label for="newPassword">New Password</label>
                </div>
                <div class="user-box">
                    <input type="password" name="confirmPassword" id="confirmPassword" required>
                    <label for="confirmPassword">Confirm Password</label>
                </div>
                <a href="#">
                  <span></span>
                  <span></span>
                  <span></span>
                  <span></span>
                  <button type="submit" id="submitButton">Reset</button>
              </a>
              <a  href="index.html" id="backButton" class="back-button">Back</a>
            </form>
        </div>
    </div>

    <div class="logo1"></div>
    <div class="red-ball"></div>
    <div class="hospital-pic"></div>
    <div class="log-pic"></div>
    <div class="logo">
      <div class="logo_text">Welcome to</div>
      <div class="logo-icon">PRMS</div>
      <div class="logo-text">PAC Personnel Referral Management System</div>
    </div>

    <script>
  

    // Show Forgot Password Modal
    function showForgotPasswordModal() {
        document.getElementById('forgotPasswordModal').style.display = 'block';
        document.querySelector('.login-box').style.display = 'none'; // Hide login box
    }

    // Hide Forgot Password Modal
    function hideForgotPasswordModal() {
        document.getElementById('forgotPasswordModal').style.display = 'none';
        document.querySelector('.login-box').style.display = 'block'; // Show login box
    }

    // Handle login form submission
    document.getElementById('loginForm').addEventListener('submit', (event) => {
        if (!validateForm()) {
            event.preventDefault(); // Prevent form submission if validation fails
        }
    });

    // Handle Forgot Password link click
    document.getElementById('forgotPasswordLink').addEventListener('click', (event) => {
        event.preventDefault();
        showForgotPasswordModal();
    });

    // Handle modal close button click
    document.querySelector('.forgot-password .close').addEventListener('click', () => {
        hideForgotPasswordModal();
    });

    // Handle Back button click
    document.getElementById('backButton').addEventListener('click', (event) => {
        event.preventDefault();
        hideForgotPasswordModal();
    });

    // Handle clicking outside the modal to close it
    window.addEventListener('click', (event) => {
        if (event.target === document.getElementById('forgotPasswordModal')) {
            hideForgotPasswordModal();
        }
    });

    // Handle Forgot Password form submission
    document.getElementById('forgotPasswordForm').addEventListener('submit', (event) => {
        event.preventDefault();
        const oldPassword = document.getElementById('oldPassword').value;
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        // Basic password validation
        if (newPassword !== confirmPassword) {
            alert('New password and confirmation do not match.');
            return;
        }

        // Logic to handle password reset (e.g., send to server) goes here

        alert('Password reset successful!');
        hideForgotPasswordModal();
    });



        // JavaScript for draggable elements
        const logo1 = document.querySelector('.logo1');
        let isDragging = false;
        let offsetX, offsetY;

        logo1.addEventListener('mousedown', (e) => {
            isDragging = true;
            offsetX = e.clientX - logo1.getBoundingClientRect().left;
            offsetY = e.clientY - logo1.getBoundingClientRect().top;
            logo1.style.transition = 'none'; // Disable transition while dragging
        });

        window.addEventListener('mousemove', (e) => {
            if (isDragging) {
                const x = e.clientX - offsetX;
                const y = e.clientY - offsetY;
                logo1.style.left = `${x}px`;
                logo1.style.top = `${y}px`;
            }
        });

        window.addEventListener('mouseup', () => {
            if (isDragging) {
                isDragging = false;
                logo1.style.transition = 'top 0.5s, left 0.5s'; // Re-enable transition with smooth return
                logo1.style.left = ''; // Reset to original position
                logo1.style.top = '';
            }
        });

        const redBall = document.querySelector('.red-ball');
        let isDraggingBall = false;
        let ballOffsetX, ballOffsetY;

        redBall.addEventListener('mousedown', (e) => {
            isDraggingBall = true;
            ballOffsetX = e.clientX - redBall.getBoundingClientRect().left;
            ballOffsetY = e.clientY - redBall.getBoundingClientRect().top;
            redBall.style.transition = 'none'; // Disable transition while dragging
        });

        window.addEventListener('mousemove', (e) => {
            if (isDraggingBall) {
                const x = e.clientX - ballOffsetX;
                const y = e.clientY - ballOffsetY;
                redBall.style.left = `${x}px`;
                redBall.style.top = `${y}px`;
            }
        });

        window.addEventListener('mouseup', () => {
            if (isDraggingBall) {
                isDraggingBall = false;
                redBall.style.transition = 'top 0.3s ease, left 0.3s ease'; // Re-enable transition with smooth return
            }
        });

        
    </script>
</body>
</html>
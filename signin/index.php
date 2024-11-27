<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "studymatejiit";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showError = $showSuccess = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['login']))
    {
     $username=$_POST['username'];
     $password=$_POST['password'];
     $sql2="SELECT * FROM `users` WHERE username='$username'";
     $result=mysqli_query($conn,$sql2);
     if(mysqli_num_rows($result)>0)
     {
      $row=mysqli_fetch_assoc($result);
      if($password==$row['password'])
      {
        $_SERVER['loggedin']=true;
        $_SERVER['user_id']=$row['id'];
        $_SERVER['username']=$_POST['username'];
        header("Location:../homepage/index.php");
        exit();
      }
     }
    
    } if (isset($_POST['register'])) {
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password'];
        $cpassword = $_POST['cpassword'];
        $graduation = $conn->real_escape_string($_POST['graduation']);

        if ($password !== $cpassword) {
            $showError = "Passwords do not match!";
        } else {
            $sql = "SELECT * FROM users WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $showError = "Username already exists!";
            } else {
                
                $sql = "INSERT INTO users (username, email, password, year_of_graduation) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssi", $username, $email, $password, $graduation);
                
                if ($stmt->execute()) {
                    $showSuccess = "Registration successful! Please login.";
                } else {
                    $showError = "Registration failed. Please try again.";
                }
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyMate - Your Ultimate Study Companion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background-image: linear-gradient(rgba(0,0,0,0.4),rgba(0,0,0,0.4)), url('./image.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .header {
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .logo {
            color: #ff6600;
            font-size: 24px;
            font-weight: bold;
        }
        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        .search-box {
            display: flex;
        }
        .search-box input {
            padding: 5px;
            border: none;
            border-radius: 5px 0 0 5px;
        }
        .search-box button {
            padding: 5px 10px;
            background-color: #ff6600;
            color: white;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }
        .content {
            display: flex;
            justify-content: space-between;
            padding: 50px;
            flex-grow: 1;
        }
        .hero-text {
            max-width: 50%;
            color: white;
        }
        .hero-text h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .hero-text p {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .contact-btn {
            padding: 10px 20px;
            background-color: #ff6600;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .toggle-container {
            position: relative;
            display: flex;
            background: #f0f2f5;
            border-radius: 30px;
            margin-bottom: 2rem;
            padding: 4px;
        }
        .toggle-button {
            flex: 1;
            padding: 10px;
            text-align: center;
            color: #666;
            cursor: pointer;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
            border: none;
            background: none;
            font-size: 16px;
        }
        .toggle-button.active {
            color: white;
        }
        .slider {
            position: absolute;
            top: 4px;
            left: 4px;
            width: calc(50% - 4px);
            height: calc(100% - 8px);
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            border-radius: 25px;
            transition: transform 0.3s ease;
        }
        .slider.right {
            transform: translateX(100%);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: #ff416c;
        }
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.5rem;
        }
        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .submit-button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            border: none;
            border-radius: 25px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.3s ease;
        }
        .submit-button:hover {
            opacity: 0.9;
        }
        .signup-text {
            text-align: center;
            margin-top: 1.5rem;
            color: #666;
        }
        .signup-link {
            color: #ff416c;
            text-decoration: none;
            font-weight: bold;
        }
        .signup-link:hover {
            text-decoration: underline;
        }
        #registerForm {
            display: none;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
        }
        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">StudyMate</div>
        <div class="nav">
            <a href="#">HOME</a>
            <a href="#">ABOUT</a>
            <a href="#">SERVICE</a>
            <a href="#">CONTACT</a>
        </div>
        <div class="search-box">
            <input type="text" placeholder="Type To text">
            <button>Search</button>
        </div>
          
    </div>

    <div class="content">
        <div class="hero-text">
            <h1>Study Mate<br>Your Ultimate<br>Study Companion</h1>
            <p>Study Mate empowers college students in Noida to excel in their academics by providing essential study materials tailored for each semester. With access to lecture notes, previous years' questions (PYQs), and practice questions students can easily find what they need to succeed. The platform allows users to log in, save favorite resources, and quickly retrieve semester-specific materials</p>
            <a href="#" class="contact-btn">CONTACT US</a>
        </div>

        <div class="form-container">
            <?php
            if ($showError) {
                echo "<div class='alert alert-danger'>$showError</div>";
            }
            if ($showSuccess) {
                echo "<div class='alert alert-success'>$showSuccess</div>";
            }
            ?>
            <div class="toggle-container">
                <div class="slider"></div>
                <button type="button" class="toggle-button active" onclick="showLogin()">Login</button>
                <button type="button" class="toggle-button" onclick="showRegister()">Sign Up</button>
            </div>

            <form id="loginForm" method="post">
                <div class="form-group">
                    <input type="text" class="form-input" name="username" placeholder="Enter Your Username" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-input" name="password" placeholder="Enter Your Password" required>
                </div>
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember Me</label>
                </div>
                <button type="submit" name="login" class="submit-button">Login</button>
                <p class="signup-text">
                    Don't have an account? <a href="#" class="signup-link" onclick="showRegister()">Sign up here</a>
                </p>
            </form>

            <form id="registerForm" method="post">
                <div class="form-group">
                    <input type="text" class="form-input" name="username" placeholder="Choose Your Username" required>
                </div>
                <div class="form-group">
                    <input type="email" class="form-input" name="email" placeholder="Enter Your Email" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-input" name="password" placeholder="Create Your Password" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-input" name="cpassword" placeholder="Confirm Your Password" required>
                </div>
                <div class="form-group">
                    <input type="number" class="form-input" name="graduation" placeholder="Year of graduation" required>
                </div>
                <div class="remember-me">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I Agree to the Terms and Conditions</label>
                </div>
                <button type="submit" name="register" class="submit-button">Register</button>
                <p class="signup-text">
                    Already have an account? <a href="#" class="signup-link" onclick="showLogin()">Login here</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function showLogin() {
            document.getElementById('loginForm').style.display = 'block';
            document.getElementById('registerForm').style.display = 'none';
            document.querySelector('.slider').classList.remove('right');
            document.querySelectorAll('.toggle-button')[0].classList.add('active');
            document.querySelectorAll('.toggle-button')[1].classList.remove('active');
        }

        function showRegister() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'block';
            document.querySelector('.slider').classList.add('right');
            document.querySelectorAll('.toggle-button')[0].classList.remove('active');
            document.querySelectorAll('.toggle-button')[1].classList.add('active');
        }
    </script>
</body>
</html>
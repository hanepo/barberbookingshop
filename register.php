<?php
session_start();
require 'connect.php'; // Make sure this path is correct for your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $phone_number = $_POST["phone_number"];
    $client_email = $_POST["client_email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    try {
        // Use your 'clients' table and its column names
        $stmt = $con->prepare("INSERT INTO clients (first_name, last_name, phone_number, client_email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $phone_number, $client_email, $password]);

        $_SESSION['success'] = "Registration successful. Please login.";
        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        // Check for duplicate entry error specifically for the email
        if ($e->getCode() == 23000) { // SQLSTATE for Integrity Constraint Violation
            $_SESSION['error'] = "Registration failed: An account with this email already exists.";
        } else {
            $_SESSION['error'] = "Registration failed: " . $e->getMessage();
        }
        // You might want to redirect back to the register page to show the error
        header("Location: register.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Register</title>
<style>
    /* Your existing CSS styles remain here */
    * {
        box-sizing: border-box;
    }
    body {
        margin: 0;
        height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: url('Design/images/backgroundloginregister.jpg') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #333;
    }
    .container {
        background: rgba(255, 255, 255, 0.88);
        padding: 40px 30px;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        width: 350px;
        text-align: center;
        backdrop-filter: blur(8px);
    }
    h2 {
        margin-bottom: 25px;
        color: #222;
        font-weight: 700;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin: 10px 0 20px 0;
        border: 1.5px solid #ccc;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
        border-color: #6B4226;
        outline: none;
    }
    input[type="submit"] {
        background: #6B4226; /* brown color */
        color: white;
        padding: 12px 0;
        width: 100%;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background 0.3s ease;
        font-weight: 700;
    }
    input[type="submit"]:hover {
        background: #523318;
    }
    .message {
        margin-bottom: 20px;
        font-weight: 600;
    }
    .error {
        color: #e53e3e;
    }
    p {
        font-size: 0.9rem;
        color: #444;
    }
    a {
        color: #6B4226;
        text-decoration: none;
        font-weight: 600;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Register</h2>
    <?php
    if (isset($_SESSION['error'])) {
        echo "<p class='message error'>".$_SESSION['error']."</p>";
        unset($_SESSION['error']);
    }
    ?>
    <form method="post" action="">
        <input type="text" name="first_name" placeholder="First Name" required />
        <input type="text" name="last_name" placeholder="Last Name" required />
        <input type="text" name="phone_number" placeholder="Phone Number" required />
        <input type="email" name="client_email" placeholder="Email Address" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="submit" value="Register" />
    </form>
    <p>Already have an account? <a href="login.php">Login here</a>.</p>
</div>
</body>
</html>

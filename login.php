<?php
session_start(); // Make sure this is at the very top
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_email = $_POST["client_email"];
    $password = $_POST["password"];

    try {
        $stmt = $con->prepare("SELECT * FROM clients WHERE client_email = ?");
        $stmt->execute([$client_email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            // !!! THIS IS THE CRUCIAL LINE !!!
            $_SESSION["client_id"] = $user["client_id"]; // Make sure you are setting 'client_id'

            $_SESSION["first_name"] = $user["first_name"]; // Optional, but good for displaying name
            $_SESSION["last_name"] = $user["last_name"];   // Optional
            $_SESSION["client_email"] = $user["client_email"]; // Optional

            $_SESSION['success'] = "Login successful. Welcome " . $user['first_name'] . "!";
            header("Location: index.php"); // Redirect to your main page
            exit(); // Always exit after header redirect
        } else {
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: login.php"); // Redirect back to login on error
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Login failed: " . $e->getMessage();
        header("Location: login.php"); // Redirect back to login on error
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login</title>
<style>
    /* Your existing CSS styles */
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
    .success {
        color: #38a169;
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
    <h2>Login</h2>
    <?php
    // Display success messages (e.g., from successful registration)
    if (isset($_SESSION['success'])) {
        echo "<p class='message success'>".$_SESSION['success']."</p>";
        unset($_SESSION['success']);
    }
    // Display error messages (e.g., invalid login)
    if (isset($_SESSION['error'])) {
        echo "<p class='message error'>".$_SESSION['error']."</p>";
        unset($_SESSION['error']);
    }
    ?>
    <form method="post" action="">
        <input type="email" name="client_email" placeholder="Email address" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="submit" value="Login" />
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a>.</p>
</div>
</body>
</html>
<?php
session_start();
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $con->prepare("SELECT * FROM employees WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($employee && password_verify($password, $employee['password'])) {
        $_SESSION['employee_id'] = $employee['employee_id'];
        $_SESSION['employee_name'] = $employee['first_name'] . ' ' . $employee['last_name'];
        header("Location: employee_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password.');window.location.href='loginbarber.php';</script>";
    }
}
?>

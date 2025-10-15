<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];

    $stmt = $con->prepare("UPDATE appointments SET paid = 1 WHERE appointment_id = :id");
    $stmt->bindParam(':id', $appointment_id);
    $stmt->execute();

    header("Location: receipt.php?appointment_id=" . $appointment_id);
    exit();
} else {
    header("Location: employee_dashboard.php");
    exit();
}

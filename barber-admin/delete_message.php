<?php
session_start();
if (!isset($_SESSION['username_barbershop_Xw211qAAsq4'])) {
    header("Location: login.php");
    exit();
}

include "connect.php";

if (isset($_POST['message_id'])) {
    $message_id = $_POST['message_id'];

    try {
        $stmt = $con->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$message_id]);
        header("Location: feedbackcust.php?deleted=success");
        exit();
    } catch (Exception $e) {
        header("Location: feedbackcust.php?deleted=fail");
        exit();
    }
} else {
    header("Location: feedbackcust.php");
    exit();
}

<?php
include "../../connect.php";
include "../functions/functions.php";

if (
    isset($_POST['contact_name'], $_POST['contact_email'], $_POST['contact_subject'], $_POST['contact_message'])
) {
    $contact_name = test_input($_POST['contact_name']);
    $contact_email = test_input($_POST['contact_email']);
    $contact_subject = test_input($_POST['contact_subject']);
    $contact_message = test_input($_POST['contact_message']);

    try {
        $stmt = $con->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$contact_name, $contact_email, $contact_subject, $contact_message]);

        header("Location: ../../index.php?status=success#contact_status_message");
        exit();
    } catch (Exception $ex) {
        header("Location: ../../index.php?status=fail#contact_status_message");
        exit();
    }
} else {
    header("Location: ../../index.php");
    exit();
}

<?php
session_start();
session_destroy();
header("Location: loginbarber.php");
exit();
?>


<?php
session_start();
if (!isset($_SESSION['employee_id'])) {
    header("Location: loginbarber.php");
    exit();
}

$dsn = 'mysql:host=localhost;port=3307;dbname=barbershop_db';
$user = 'root';
$pass = '';
$options = [
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $employee_id = $_SESSION['employee_id'];

    // Ambil data pekerja
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE employee_id = ?");
    $stmt->execute([$employee_id]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika form dihantar
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $phone_number = $_POST['phone_number'];
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];

        // Semak old password betul atau tidak
        if (password_verify($old_password, $employee['password'])) {
            // Encrypt new password dan update semua data
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("UPDATE employees SET first_name=?, last_name=?, email=?, phone_number=?, password=? WHERE employee_id=?");
            $stmt->execute([$first_name, $last_name, $email, $phone_number, $hashed_new_password, $employee_id]);

            $message = "Profile updated successfully!";
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM employees WHERE employee_id = ?");
            $stmt->execute([$employee_id]);
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Old password is incorrect. Please try again.";
        }
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Account | NT Barbershop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1c6a2;
            padding: 30px;
        }
        .account-wrapper {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            position: relative;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #9e8a78;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-left: 5px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 15px;
            border-left: 5px solid #dc3545;
        }
        .logo-back {
            position: absolute;
            top: 20px;
            left: 20px;
        }
        .logo-back svg {
            width: 28px;
            height: 28px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="account-wrapper">
        <!-- Back Icon -->
        <div class="logo-back">
            <a href="employee_dashboard.php" title="Back to Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#333" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 1-.5.5H3.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L3.707 7.5H14.5A.5.5 0 0 1 15 8z"/>
                </svg>
            </a>
        </div>

        <h1>MY ACCOUNT</h1>

        <?php if (isset($message)) echo "<div class='message'>$message</div>"; ?>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

        <form method="post">
            <label>First Name:</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($employee['first_name']) ?>" required>

            <label>Last Name:</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($employee['last_name']) ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($employee['email']) ?>" required>

            <label>Phone Number:</label>
            <input type="text" name="phone_number" value="<?= htmlspecialchars($employee['phone_number']) ?>" required>

            <label>Current Password:</label>
            <input type="password" name="old_password" placeholder="Enter your current password" required>

            <label>New Password:</label>
            <input type="password" name="new_password" placeholder="Enter new password" required>

            <button type="submit">Update Profile</button>
        </form>
    </div>
</body>
</html>

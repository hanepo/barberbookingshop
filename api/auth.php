<?php
// --- ERROR HANDLING & BUFFERING ---
ob_start();
date_default_timezone_set('Asia/Kuala_Lumpur');

// --- DEPENDENCIES ---
require_once 'config.php'; // Provides the $pdo database connection.

// --- UTILITY FUNCTION ---
if (!function_exists('send_json_response')) {
    function send_json_response($data) {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

// --- MAIN LOGIC ---
$response = ['status' => 'error', 'message' => 'Invalid request. No action specified.'];
// Check for action in both GET and POST to support both web and mobile app
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    if (!empty($action)) {
        switch ($action) {
            case 'login':
                if (isset($_POST['email'], $_POST['password'])) {
                    $email = $_POST['email'];
                    $password = $_POST['password'];

                    // --- Step 1: Try to log in as a client ---
                    $stmt_client = $pdo->prepare("SELECT client_id, password FROM clients WHERE client_email = ?");
                    $stmt_client->execute([$email]);
                    $client = $stmt_client->fetch();

                    if ($client && password_verify($password, $client['password'])) {
                        $response = [
                            'status' => 'success',
                            'message' => 'Login successful',
                            'user_type' => 'client',
                            'user_id' => $client['client_id'],
                        ];
                    } else {
                        // --- Step 2: If client login fails, try as an employee ---
                        $stmt_employee = $pdo->prepare("SELECT employee_id, first_name, last_name, password FROM employees WHERE email = ?");
                        $stmt_employee->execute([$email]);
                        $employee = $stmt_employee->fetch();

                        if ($employee && password_verify($password, $employee['password'])) {
                            $response = [
                                'status' => 'success',
                                'message' => 'Employee login successful',
                                'user_type' => 'employee',
                                'user_id' => $employee['employee_id'],
                                'employee_name' => $employee['first_name'] . ' ' . $employee['last_name'],
                            ];
                        } else {
                            $response = ['status' => 'error', 'message' => 'Invalid email or password.'];
                        }
                    }
                } else {
                    $response = ['status' => 'error', 'message' => 'Email and password are required.'];
                }
                break;

            case 'register':
                if (isset($_POST['first_name'], $_POST['last_name'], $_POST['phone_number'], $_POST['email'], $_POST['password'])) {
                    $firstName = $_POST['first_name'];
                    $lastName = $_POST['last_name'];
                    $phoneNumber = $_POST['phone_number'];
                    $email = $_POST['email'];
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

                    $stmt_check = $pdo->prepare("SELECT client_id FROM clients WHERE client_email = ?");
                    $stmt_check->execute([$email]);

                    if ($stmt_check->fetch()) {
                        $response = ['status' => 'error', 'message' => 'Email already registered.'];
                    } else {
                        $stmt_insert = $pdo->prepare("INSERT INTO clients (first_name, last_name, phone_number, client_email, password) VALUES (?, ?, ?, ?, ?)");
                        if ($stmt_insert->execute([$firstName, $lastName, $phoneNumber, $email, $password])) {
                            $response = ['status' => 'success', 'message' => 'Registration successful. Please log in.'];
                        } else {
                            $response = ['status' => 'error', 'message' => 'Registration failed. Please try again.'];
                        }
                    }
                } else {
                    $response = ['status' => 'error', 'message' => 'All fields are required.'];
                }
                break;

            default:
                $response = ['status' => 'error', 'message' => 'Invalid action specified.'];
                break;
        }
    }
} catch (PDOException $e) {
    // Catch any database errors and report them as a clean JSON response
    $response = ['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()];
} catch (Exception $e) {
    // Catch any other general errors
    $response = ['status' => 'error', 'message' => 'An unexpected error occurred: ' . $e->getMessage()];
}

// Send the final, clean response
send_json_response($response);
?>


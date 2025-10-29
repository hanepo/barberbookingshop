<?php
// --- ERROR HANDLING & BUFFERING ---
// Start an output buffer to catch any stray warnings or notices.
ob_start();

// Set the timezone to ensure date comparisons are accurate.
date_default_timezone_set('Asia/Kuala_Lumpur');

// --- DEPENDENCIES ---
require_once 'config.php'; // Provides the $pdo database connection.

// --- UTILITY FUNCTION ---
// A self-contained function to send a JSON response and stop the script.
if (!function_exists('send_json_response')) {
    function send_json_response($data) {
        // Clear the buffer to remove any unwanted output (like PHP warnings).
        ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

// --- MAIN LOGIC ---
$response = ['status' => 'error', 'message' => 'Invalid request. No action specified.'];
$action = $_GET['action'] ?? '';

if (!empty($action)) {
    switch ($action) {
        // ... (The rest of your cases)
        case 'home_data':
             try {
                $stmt_services = $pdo->query("
                    SELECT s.service_id, s.service_name, s.service_description, 
                           s.service_price, s.service_duration, sc.category_name 
                    FROM services s 
                    JOIN service_categories sc ON s.category_id = sc.category_id 
                    ORDER BY sc.category_name, s.service_name
                ");
                $services = $stmt_services->fetchAll();

                $stmt_team = $pdo->query("
                    SELECT employee_id, first_name, last_name 
                    FROM employees
                ");
                $team = $stmt_team->fetchAll();

                $response = [
                    'status' => 'success',
                    'data' => [
                        'services' => $services,
                        'team' => $team,
                    ],
                ];
            } catch (PDOException $e) {
                $response = ['status' => 'error', 'message' => 'Failed to fetch home data: ' . $e->getMessage()];
            }
            break;

        case 'my_appointments':
            $client_id = isset($_GET['client_id']) ? intval($_GET['client_id']) : 0;
            if ($client_id > 0) {
                try {
                    $sql = "SELECT
                                a.appointment_id,
                                a.start_time,
                                a.end_time_expected,
                                a.date_created,
                                a.canceled,
                                a.paid,
                                a.appointment_for_name,
                                e.first_name as employee_first_name,
                                e.last_name as employee_last_name,
                                c.first_name as client_first_name,
                                c.last_name as client_last_name,
                                GROUP_CONCAT(s.service_name SEPARATOR ', ') as services_booked,
                                SUM(s.service_price) as total_price
                            FROM appointments a
                            JOIN employees e ON a.employee_id = e.employee_id
                            JOIN clients c ON a.client_id = c.client_id
                            LEFT JOIN services_booked sb ON a.appointment_id = sb.appointment_id
                            LEFT JOIN services s ON sb.service_id = s.service_id
                            WHERE a.client_id = ?
                            GROUP BY a.appointment_id
                            ORDER BY a.start_time DESC";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$client_id]);
                    $appointments = $stmt->fetchAll();
                    $response = ['status' => 'success', 'appointments' => $appointments];
                } catch (PDOException $e) {
                    $response = ['status' => 'error', 'message' => 'Failed to fetch appointments: ' . $e->getMessage()];
                }
            } else {
                $response = ['status' => 'error', 'message' => 'Client ID is required.'];
            }
            break;

        case 'employee_appointments':
            $employee_id = isset($_GET['employee_id']) ? intval($_GET['employee_id']) : 0;
            $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

            if ($employee_id > 0) {
                try {
                    $sql = "SELECT 
                        a.appointment_id, a.start_time, a.end_time_expected, a.paid,
                        c.first_name as client_first_name, c.last_name as client_last_name, c.phone_number,
                        GROUP_CONCAT(s.service_name SEPARATOR ', ') as services_booked
                    FROM appointments a
                    JOIN clients c ON a.client_id = c.client_id
                    LEFT JOIN services_booked sb ON a.appointment_id = sb.appointment_id
                    LEFT JOIN services s ON sb.service_id = s.service_id
                    WHERE a.employee_id = ? AND DATE(a.start_time) = ? AND a.canceled = 0
                    GROUP BY a.appointment_id
                    ORDER BY a.start_time ASC";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$employee_id, $date]);
                    $appointments = $stmt->fetchAll();
                    $response = ['status' => 'success', 'appointments' => $appointments];
                } catch (PDOException $e) {
                    $response = ['status' => 'error', 'message' => 'Failed to fetch employee appointments: ' . $e->getMessage()];
                }
            } else {
                $response = ['status' => 'error', 'message' => 'Employee ID is required.'];
            }
            break;

        default:
            $response = ['status' => 'error', 'message' => 'Invalid action specified.'];
            break;
    }
}

// Send the final response.
send_json_response($response);
?>


<?php
// --- ERROR HANDLING & BUFFERING ---
ob_start();
require_once 'config.php'; // Provides $pdo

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
$appointment_id = isset($_GET['appointment_id']) ? intval($_GET['appointment_id']) : 0;

if (empty($appointment_id)) {
    send_json_response(['status' => 'error', 'message' => 'Appointment ID is required.']);
}

try {
    $sql = "
        SELECT 
            a.appointment_id, 
            a.start_time,
            c.first_name AS client_first_name, 
            c.last_name AS client_last_name,
            e.first_name AS employee_first_name,
            e.last_name AS employee_last_name,
            GROUP_CONCAT(s.service_name SEPARATOR '||') AS service_names,
            GROUP_CONCAT(s.service_price SEPARATOR '||') AS service_prices,
            SUM(s.service_price) AS total_price
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        JOIN employees e ON a.employee_id = e.employee_id
        LEFT JOIN services_booked sb ON a.appointment_id = sb.appointment_id
        LEFT JOIN services s ON sb.service_id = s.service_id
        WHERE a.appointment_id = ?
        GROUP BY a.appointment_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$appointment_id]);
    $receipt_data = $stmt->fetch();

    if ($receipt_data) {
        // Split the concatenated strings back into arrays
        $receipt_data['service_names'] = explode('||', $receipt_data['service_names']);
        $receipt_data['service_prices'] = explode('||', $receipt_data['service_prices']);
        send_json_response(['status' => 'success', 'data' => $receipt_data]);
    } else {
        send_json_response(['status' => 'error', 'message' => 'Receipt data not found.']);
    }

} catch (PDOException $e) {
    send_json_response(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>

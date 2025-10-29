<?php
// ===========================================
// BARBERSHOP APPOINTMENT API (Unified Version)
// ===========================================

// --- INITIAL SETUP ---
ob_start();
require_once 'config.php'; // Provides $pdo

// --- JSON RESPONSE HELPER ---
if (!function_exists('send_json_response')) {
    function send_json_response($data) {
        if (ob_get_level() > 0) ob_end_clean();
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

// Check for action in both GET and POST to support both web and mobile app
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

try {
    // ==========================
    // 1️⃣ POST/GET: Fetch Availability
    // ==========================
    if ($action === 'get_availability') {
        // Accept from both GET and POST
        $employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : (isset($_GET['employee_id']) ? intval($_GET['employee_id']) : 0);
        $date = $_POST['date'] ?? $_GET['date'] ?? '';

        if (empty($employee_id) || empty($date)) {
            send_json_response(['status' => 'error', 'message' => 'Employee ID and date are required.']);
        }

        $day_of_week = date('N', strtotime($date)); // Monday=1, Sunday=7

        $stmt_schedule = $pdo->prepare("SELECT from_hour, to_hour FROM employees_schedule WHERE employee_id = ? AND day_id = ?");
        $stmt_schedule->execute([$employee_id, $day_of_week]);
        $schedule = $stmt_schedule->fetch();

        if (!$schedule) {
            send_json_response(['status' => 'success', 'available_slots' => []]); // Off day
        }

        // Existing appointments (non-canceled)
        $stmt_appts = $pdo->prepare("SELECT start_time, end_time_expected FROM appointments WHERE employee_id = ? AND DATE(start_time) = ? AND canceled = 0");
        $stmt_appts->execute([$employee_id, $date]);
        $appointments = $stmt_appts->fetchAll();

        // Generate available 15-minute slots
        $available_slots = [];
        $start_time = new DateTime("$date {$schedule['from_hour']}");
        $end_time = new DateTime("$date {$schedule['to_hour']}");
        $interval = new DateInterval('PT15M');
        $period = new DatePeriod($start_time, $interval, $end_time);

        foreach ($period as $slot_start) {
            $is_available = true;
            foreach ($appointments as $appt) {
                $appt_start = new DateTime($appt['start_time']);
                $appt_end = new DateTime($appt['end_time_expected']);
                if ($slot_start >= $appt_start && $slot_start < $appt_end) {
                    $is_available = false;
                    break;
                }
            }
            if ($is_available) $available_slots[] = $slot_start->format('H:i');
        }

        send_json_response(['status' => 'success', 'available_slots' => $available_slots]);
    }

    // ==========================
    // 2️⃣ POST: Create Appointment
    // ==========================
    elseif ($action === 'create_appointment') {
        $client_id = $_POST['client_id'] ?? 0;
        $employee_id = $_POST['employee_id'] ?? 0;
        $start_time = $_POST['start_time'] ?? '';
        $end_time_expected = $_POST['end_time_expected'] ?? '';
        $service_ids = json_decode($_POST['service_ids'] ?? '[]', true);
        $appointment_for_name = $_POST['appointment_for_name'] ?? '';

        if (empty($client_id) || empty($employee_id) || empty($start_time) || empty($end_time_expected) || empty($service_ids)) {
            send_json_response(['status' => 'error', 'message' => 'Missing or invalid required fields.']);
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO appointments (client_id, employee_id, start_time, end_time_expected, appointment_for_name) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$client_id, $employee_id, $start_time, $end_time_expected, $appointment_for_name]);
        $appointment_id = $pdo->lastInsertId();

        $stmt_services = $pdo->prepare("INSERT INTO services_booked (appointment_id, service_id) VALUES (?, ?)");
        foreach ($service_ids as $service_id) {
            $stmt_services->execute([$appointment_id, $service_id]);
        }

        $pdo->commit();
        send_json_response(['status' => 'success', 'message' => 'Appointment booked successfully!']);
    }

    // ==========================
    // 3️⃣ POST: Cancel Appointment
    // ==========================
    elseif ($method === 'POST' && $action === 'cancel_appointment') {
        $appointment_id = $_POST['appointment_id'] ?? 0;
        $client_id = $_POST['client_id'] ?? 0;

        if (empty($appointment_id) || empty($client_id)) {
            send_json_response(['status' => 'error', 'message' => 'Appointment ID and Client ID are required.']);
        }

        $stmt = $pdo->prepare("UPDATE appointments SET canceled = 1 WHERE appointment_id = ? AND client_id = ?");
        $stmt->execute([$appointment_id, $client_id]);

        if ($stmt->rowCount() > 0) {
            send_json_response(['status' => 'success', 'message' => 'Appointment canceled successfully.']);
        } else {
            send_json_response(['status' => 'error', 'message' => 'Could not cancel appointment. It may not exist or you may not have permission.']);
        }
    }

    // ==========================
    // 4️⃣ POST: Mark as Paid
    // ==========================
    elseif ($method === 'POST' && $action === 'mark_as_paid') {
        $appointment_id = $_POST['appointment_id'] ?? 0;

        if (empty($appointment_id)) {
            send_json_response(['status' => 'error', 'message' => 'Appointment ID is required.']);
        }

        $stmt = $pdo->prepare("UPDATE appointments SET paid = 1 WHERE appointment_id = ?");
        $stmt->execute([$appointment_id]);

        if ($stmt->rowCount() > 0) {
            send_json_response(['status' => 'success', 'message' => 'Appointment marked as paid.']);
        } else {
            send_json_response(['status' => 'error', 'message' => 'Appointment not found or already paid.']);
        }
    }

    // ==========================
    // ❌ INVALID ACTION
    // ==========================
    else {
        send_json_response(['status' => 'error', 'message' => 'Invalid request method or action.']);
    }

} catch (Exception $e) {
    send_json_response(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}

ob_end_flush();
?>

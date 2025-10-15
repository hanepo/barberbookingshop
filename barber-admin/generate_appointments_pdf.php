<?php
// Include the FPDF library
require('FPDF-master/fpdf.php');

// Include your database connection file
include 'connect.php'; // Ensure this file defines the $con PDO object

// Create a new PDF instance and set orientation to Landscape ('L')
// A4 Landscape dimensions are approximately 297mm x 210mm
$pdf = new FPDF('L'); // 'L' for Landscape orientation
$pdf->AddPage(); // Add a page to the document

// Set font for the title
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'NT Barbershop Dashboard Report', 0, 1, 'C');
$pdf->Ln(10); // Add a line break

// --- Upcoming Bookings ---
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Upcoming Bookings', 0, 1, 'L');
$pdf->Ln(2);

// Table Header for Upcoming Bookings (Adjusted widths for landscape)
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230); // Light gray background for headers
$pdf->Cell(20, 8, 'Queue', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Start Time', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Booked Services', 1, 0, 'C', true); // Increased width
$pdf->Cell(30, 8, 'End Time', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Client', 1, 0, 'C', true);     // Increased width
$pdf->Cell(60, 8, 'Employee', 1, 1, 'C', true);   // Increased width

// Fetch Upcoming Bookings data
$stmt = $con->prepare("SELECT a.*, c.first_name as client_first_name, c.last_name as client_last_name, e.first_name as employee_first_name, e.last_name as employee_last_name
                      FROM appointments a
                      JOIN clients c ON a.client_id = c.client_id
                      JOIN employees e ON a.employee_id = e.employee_id
                      WHERE start_time >= ? AND canceled = 0
                      ORDER BY start_time;");
$stmt->execute(array(date('Y-m-d H:i:s')));
$upcoming_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Table Data for Upcoming Bookings
$pdf->SetFont('Arial', '', 9);
if (count($upcoming_rows) == 0) {
    $pdf->Cell(0, 8, 'No upcoming bookings.', 1, 1, 'C');
} else {
    foreach ($upcoming_rows as $row) {
        $pdf->Cell(20, 8, '#' . $row['appointment_id'], 1, 0, 'C');
        $pdf->Cell(40, 8, date("Y-m-d H:i", strtotime($row['start_time'])), 1, 0, 'C');

        // Fetch booked services for the current appointment
        $stmtServices = $con->prepare("SELECT service_name FROM services s, services_booked sb WHERE s.service_id = sb.service_id AND appointment_id = ?");
        $stmtServices->execute(array($row['appointment_id']));
        $services = $stmtServices->fetchAll(PDO::FETCH_COLUMN);
        $services_str = implode(', ', $services); // Join services with a comma

        // MultiCell for services to handle long strings (Adjusted width)
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell(60, 8, $services_str, 1, 'L', false); // Updated width to 60
        $pdf->SetXY($x + 60, $y); // Reset X and Y to the right of the MultiCell

        $pdf->Cell(30, 8, date("H:i", strtotime($row['end_time_expected'])), 1, 0, 'C');
        $pdf->Cell(60, 8, $row['client_first_name'] . ' ' . $row['client_last_name'], 1, 0, 'L'); // Updated width to 60
        $pdf->Cell(60, 8, $row['employee_first_name'] . ' ' . $row['employee_last_name'], 1, 1, 'L'); // Updated width to 60
    }
}
$pdf->Ln(10); // Add a line break after the table

// --- All Bookings ---
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'All Bookings', 0, 1, 'L');
$pdf->Ln(2);

// Table Header for All Bookings (Adjusted widths for landscape)
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230); // Light gray background for headers
$pdf->Cell(20, 8, 'Queue', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Start Time', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Booked Services', 1, 0, 'C', true); // Increased width
$pdf->Cell(25, 8, 'End Time', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Client', 1, 0, 'C', true);     // Increased width
$pdf->Cell(50, 8, 'Employee', 1, 0, 'C', true);   // Increased width
$pdf->Cell(20, 8, 'Status', 1, 1, 'C', true);

// Fetch All Bookings data
$stmt = $con->prepare("SELECT a.*, c.first_name AS client_first_name, c.last_name AS client_last_name, e.first_name AS employee_first_name, e.last_name AS employee_last_name
                      FROM appointments a
                      JOIN clients c ON a.client_id = c.client_id
                      JOIN employees e ON a.employee_id = e.employee_id
                      ORDER BY start_time DESC;");
$stmt->execute();
$all_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Table Data for All Bookings
$pdf->SetFont('Arial', '', 9);
if (count($all_rows) == 0) {
    $pdf->Cell(0, 8, 'No bookings found.', 1, 1, 'C');
} else {
    foreach ($all_rows as $row) {
        $pdf->Cell(20, 8, '#' . $row['appointment_id'], 1, 0, 'C');
        $pdf->Cell(40, 8, date("Y-m-d H:i", strtotime($row['start_time'])), 1, 0, 'C');

        // Fetch booked services for the current appointment
        $stmtServices = $con->prepare("SELECT service_name FROM services s, services_booked sb WHERE s.service_id = sb.service_id AND appointment_id = ?");
        $stmtServices->execute(array($row['appointment_id']));
        $services = $stmtServices->fetchAll(PDO::FETCH_COLUMN);
        $services_str = implode(', ', $services);

        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell(50, 8, $services_str, 1, 'L', false); // Updated width to 50
        $pdf->SetXY($x + 50, $y);

        $pdf->Cell(25, 8, date("H:i", strtotime($row['end_time_expected'])), 1, 0, 'C');
        $pdf->Cell(60, 8, $row['client_first_name'] . ' ' . $row['client_last_name'], 1, 0, 'L'); // Updated width to 60
        $pdf->Cell(50, 8, $row['employee_first_name'] . ' ' . $row['employee_last_name'], 1, 0, 'L'); // Updated width to 50
        $pdf->Cell(20, 8, ($row['canceled'] ? 'Canceled' : 'Active'), 1, 1, 'C');
    }
}
$pdf->Ln(10);

// --- Canceled Bookings ---
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Canceled Bookings', 0, 1, 'L');
$pdf->Ln(2);

// Table Header for Canceled Bookings (Adjusted widths for landscape)
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 230, 230); // Light gray background for headers
$pdf->Cell(20, 8, 'Queue', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Start Time', 1, 0, 'C', true);
$pdf->Cell(60, 8, 'Client', 1, 0, 'C', true);     // Increased width
$pdf->Cell(150, 8, 'Cancellation Reason', 1, 1, 'C', true); // Increased width

// Fetch Canceled Bookings data
$stmt = $con->prepare("SELECT a.*, c.first_name AS client_first_name, c.last_name AS client_last_name
                      FROM appointments a, clients c
                      WHERE canceled = 1 AND a.client_id = c.client_id
                      ORDER BY start_time DESC;");
$stmt->execute();
$canceled_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Table Data for Canceled Bookings
$pdf->SetFont('Arial', '', 9);
if (count($canceled_rows) == 0) {
    $pdf->Cell(0, 8, 'No canceled bookings found.', 1, 1, 'C');
} else {
    foreach ($canceled_rows as $row) {
        $pdf->Cell(20, 8, '#' . $row['appointment_id'], 1, 0, 'C');
        $pdf->Cell(40, 8, date("Y-m-d H:i", strtotime($row['start_time'])), 1, 0, 'C');
        $pdf->Cell(60, 8, $row['client_first_name'] . ' ' . $row['client_last_name'], 1, 0, 'L'); // Updated width to 60
        
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell(150, 8, $row['cancellation_reason'], 1, 'L', false); // Updated width to 150
        $pdf->SetXY($x + 150, $y);
    }
}


// Output the PDF to the browser
$pdf->Output('I', 'barbershop_appointments_report.pdf'); // 'I' for inline display in browser, 'D' for forced download
?>
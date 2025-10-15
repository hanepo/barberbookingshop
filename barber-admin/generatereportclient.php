<?php
session_start();
if (!isset($_SESSION['username_barbershop_Xw211qAAsq4'])) {
    header('Location: login.php');
    exit();
}

require('FPDF-master/fpdf.php');
include 'connect.php';

class PDF extends FPDF
{
    // Header
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Clients Report', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, 'Generated on: ' . date('Y-m-d'), 0, 1, 'C');
        $this->Ln(5);
    }

    // Footer
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    // Table Header
    function TableHeader()
    {
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(10, 8, 'ID', 1);
        $this->Cell(25, 8, 'First Name', 1);
        $this->Cell(25, 8, 'Last Name', 1);
        $this->Cell(30, 8, 'Phone', 1);
        $this->Cell(45, 8, 'Email', 1);
        $this->Cell(35, 8, 'Employee', 1);
        $this->Ln();
    }

    // Table Rows
    function TableRows($rows)
    {
        $this->SetFont('Arial', '', 9);
        foreach ($rows as $row) {
            $employee = $row['employee_first_name'] 
                ? $row['employee_first_name'] . ' ' . $row['employee_last_name'] 
                : 'No Employee';
            $services = $row['services_booked'] ?: 'No Services';

            $this->Cell(10, 8, $row['client_id'], 1);
            $this->Cell(25, 8, $row['first_name'], 1);
            $this->Cell(25, 8, $row['last_name'], 1);
            $this->Cell(30, 8, $row['phone_number'], 1);
            $this->Cell(45, 8, $row['client_email'], 1);
            $this->Cell(35, 8, $employee, 1);
            $this->Ln();

            $this->SetFont('Arial', 'I', 8);
            $this->Cell(170, 8, 'Services: ' . $services, 1);
            $this->Ln();
            $this->SetFont('Arial', '', 9);
        }
    }
}

// Fetch client data
$stmt = $con->prepare("
    SELECT c.client_id, c.first_name, c.last_name, c.phone_number, c.client_email,
           e.first_name AS employee_first_name, e.last_name AS employee_last_name,
           GROUP_CONCAT(s.service_name SEPARATOR ', ') AS services_booked
    FROM clients c
    LEFT JOIN appointments a ON c.client_id = a.client_id
    LEFT JOIN employees e ON a.employee_id = e.employee_id
    LEFT JOIN services_booked sb ON a.appointment_id = sb.appointment_id
    LEFT JOIN services s ON sb.service_id = s.service_id
    GROUP BY c.client_id
");
$stmt->execute();
$rows = $stmt->fetchAll();

// Create PDF
$pdf = new PDF();
$pdf->AddPage();
$pdf->TableHeader();
$pdf->TableRows($rows);
$pdf->Output('I', 'clients_report.pdf');
exit();
?>

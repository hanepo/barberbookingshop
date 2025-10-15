<?php
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set PHP's default timezone to Malaysia
session_start();
include "connect.php";
include "Includes/functions/functions.php";
include "Includes/templates/header.php";
include "Includes/templates/navbar.php";

// Check if the client is logged in by verifying the 'client_id' in session
$client_id = $_SESSION['client_id'] ?? null;
$client_email = $_SESSION['client_email'] ?? null;

// Get client's first and last name from session for display
$client_first_name = $_SESSION['first_name'] ?? '';
$client_last_name = $_SESSION['last_name'] ?? '';

if (!$client_id) {
    echo "<div class='alert alert-warning text-center' style='padding:20px;'>Please log in to view your appointments.</div>";
    include "Includes/templates/footer.php";
    exit();
}

// Fetch appointments for the client using the client_id from session
// Ensure appointment_for_name is also fetched
$stmt = $con->prepare("
    SELECT a.*, e.first_name AS emp_first, e.last_name AS emp_last
    FROM appointments a
    JOIN employees e ON a.employee_id = e.employee_id
    WHERE a.client_id = ?
    ORDER BY a.start_time DESC
");
$stmt->execute([$client_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <style>
        /* Styles for the print receipt (unchanged) */
        @media print {
            body * {
                visibility: hidden; /* Hide everything by default */
            }
            #receipt-container, #receipt-container * {
                visibility: visible; /* Show only the receipt container and its content */
            }
            #receipt-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                font-family: 'Inter', sans-serif; /* Using Inter font as recommended */
                font-size: 14px;
                color: #333;
                background-color: white;
                padding: 20px;
                box-sizing: border-box;
            }
            .receipt-header {
                text-align: center;
                margin-bottom: 20px;
            }
            .receipt-header img { /* Style for the logo */
                max-width: 150px; /* Adjust as needed */
                height: auto;
                margin-bottom: 10px;
            }
            .receipt-footer {
                text-align: center;
                margin-bottom: 20px;
            }
            .receipt-details, .receipt-services {
                margin-bottom: 15px;
            }
            .receipt-details div, .receipt-services div {
                margin-bottom: 5px;
            }
            .receipt-services table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }
            .receipt-services th, .receipt-services td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            .receipt-services th {
                background-color: #f2f2f2;
            }
            .receipt-total {
                text-align: right;
                font-size: 1.2em;
                font-weight: bold;
                margin-top: 20px;
            }
            .receipt-thankyou {
                text-align: center;
                margin-top: 30px;
                font-style: italic;
            }
        }

        /* General table styling (unchanged) */
        .table {
            border-radius: 8px;
            overflow: hidden; /* Ensures rounded corners apply to content */
        }
        .table th, .table td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        .table tbody tr:nth-of-type(even) {
            background-color: #f2f2f2;
        }
        .table tbody tr:hover {
            background-color: #e9ecef;
        }
        .btn-primary {
            background-color: #9e8a78;
            border-color: #9e8a78;
            border-radius: 5px;
            padding: 8px 15px;
            font-size: 0.9em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #000000;
            border-color: #9e8a78;
        }

        
        .add-appointment-button-style {
            background-color: #9e8a78; 
            color: white;
            font-size: 2rem; /* Large '+' sign */
            width: 55px; 
            height: 55px; 
            border-radius: 50%; /* Circular shape */
            text-align: center;
            line-height: 55px; /* Vertically center the '+' */
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); /* Shadow from the image */
            transition: background-color 0.3s ease, transform 0.2s;
            display: inline-block; /* Essential to allow centering in its container */
        }

        .add-appointment-button-style:hover {
            background-color: #9e8a78; /* Stays the same or a slightly darker shade if preferred */
            transform: scale(1.1); /* Slight enlarge on hover */
        }

        /* Container to center the button and add spacing */
        .button-before-footer-container {
            text-align: center; /* Centers the inline-block button */
            margin-top: 40px; /* Space above the button */
            margin-bottom: 40px; /* Space below the button, before the footer */
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center" >
        <?php
        // Display personalized greeting if name is available
        if ($client_first_name || $client_last_name) {
            echo htmlspecialchars($client_first_name . ' ' . $client_last_name) . "'s Appointments";
        } else {
            echo "My Appointments";
        }
        ?>
    </h2>
    <br>
    <?php if (count($appointments) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Queue</th>
                        <th>Booked By</th>
                        <th>Appointment For</th>
                        <th>Date Booked</th>
                        <th>Appointment Time</th>
                        <th>Barber</th>
                        <th>Services</th>
                        <th>Total (RM)</th>
                        <th>Status</th>
                        <th>Payment</th> <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                        <?php
                        // Fetch services for the current appointment
                        $stmtServices = $con->prepare("
                            SELECT s.service_name, s.service_price
                            FROM services_booked sb
                            JOIN services s ON sb.service_id = s.service_id
                            WHERE sb.appointment_id = ?
                        ");
                        $stmtServices->execute([$appt['appointment_id']]);
                        $services = $stmtServices->fetchAll(PDO::FETCH_ASSOC);

                        $service_names_display = [];
                        $total_price = 0;

                        foreach ($services as $srv) {
                            $service_names_display[] = htmlspecialchars($srv['service_name']);
                            $total_price += $srv['service_price'];
                        }

                        // Determine the name to display for "Appointment For"
                        // If appointment_for_name is empty, default to the client's name
                        $display_appointment_for_name = !empty($appt['appointment_for_name']) ? htmlspecialchars($appt['appointment_for_name']) : htmlspecialchars($client_first_name . ' ' . $client_last_name);

                        // Determine payment status using 'Done' or 'Not Yet'
                        $payment_status = $appt['paid'] ? 'Done' : 'Not Yet';

                        // Prepare data for JavaScript
                        $appointment_data = [
                            'appointment_id' => $appt['appointment_id'],
                            'client_name' => htmlspecialchars($client_first_name . ' ' . $client_last_name),
                            'appointment_for_name' => $display_appointment_for_name, // Pass the chosen name
                            'date_booked' => date("Y-m-d H:i", strtotime($appt['date_created'])), // Will be in Malaysia time due to date_default_timezone_set
                            'appointment_start_time' => date("Y-m-d H:i", strtotime($appt['start_time'])), // Will be in Malaysia time
                            'appointment_end_time_expected' => date("H:i", strtotime($appt['end_time_expected'])), // Will be in Malaysia time
                            'barber_name' => htmlspecialchars($appt['emp_first'] . ' ' . $appt['emp_last']),
                            'services' => $services, // Pass the full services array
                            'total_price' => number_format($total_price, 2),
                            'status' => $appt['canceled'] ? 'Canceled' : 'Active',
                            'payment_status' => $payment_status // Pass payment status
                        ];
                        ?>
                        <tr>
                            <td>NT00<?= $appt['appointment_id'] ?></td>
                            <td><?= htmlspecialchars($client_first_name . ' ' . $client_last_name) ?></td>
                            <td><?= $display_appointment_for_name ?></td>
                            <td><?= date("Y-m-d H:i", strtotime($appt['date_created'])) ?></td>
                            <td><?= date("Y-m-d H:i", strtotime($appt['start_time'])) ?> - <?= date("H:i", strtotime($appt['end_time_expected'])) ?></td>
                            <td><?= htmlspecialchars($appt['emp_first'] . ' ' . $appt['emp_last']) ?></td>
                            <td><?= implode(", ", $service_names_display) ?></td>
                            <td>RM <?= number_format($total_price, 2) ?></td>
                            <td><?= $appt['canceled'] ? 'Canceled' : 'Active' ?></td>
                            <td><?= $payment_status ?></td> <td>
                                <button class="btn btn-primary btn-sm" onclick='printAppointmentReceipt(<?php echo json_encode($appointment_data); ?>)'>
                                    PDF
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class='alert alert-info text-center' style='padding:20px;'>You have no appointments yet.</div>
    <?php endif; ?>
</div>

<div class="button-before-footer-container">

    <a href="appointment.php" class="add-appointment-button-style">
        +
    </a><br><br>
    <b><h5>Add Appointment</h5><b>
</div>

<div id="receipt-container" style="display: none;"></div>

<script>
    function printAppointmentReceipt(apptData) {
        // Construct the receipt HTML
        let receiptHtml = `
            <div class="receipt-header">
                <img src="Design/images/biglogo.png" alt="Barbershop Logo"> <h2>NT BarberShop || 23 Hair Salon</h2>
                <p> KLSC, No. 23, Jalan Wangsa Delima 5, Pusat Bandar Wangsa Maju, 53300 Kuala Lumpur. </p>
                <p>Phone: (+03) 2444544812 | Email: ntbarbershop23@gmail.com</p>
                <hr>
                <h3>Appointment Receipt</h3>
                <p><strong>Receipt No:</strong> #RC${apptData.appointment_id}</p>
                <p><strong>Date Issued:</strong> ${new Date().toLocaleString('en-MY', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Kuala_Lumpur' // Explicitly setting for Malaysia time
                })}</p>
            </div>

            <div class="receipt-details">
                <div><strong>Booked By:</strong> ${apptData.client_name}</div>
                <div><strong>Appointment For:</strong> ${apptData.appointment_for_name}</div>
                <div><strong>Barber:</strong> ${apptData.barber_name}</div>
                <div><strong>Appointment Date:</strong> ${apptData.appointment_start_time.split(' ')[0]}</div>
                <div><strong>Appointment Time:</strong> ${apptData.appointment_start_time.split(' ')[1]} - ${apptData.appointment_end_time_expected}</div>
                <div><strong>Status:</strong> ${apptData.status}</div>
                <div><strong>Payment:</strong> ${apptData.payment_status}</div> </div>

            <div class="receipt-services">
                <h4>Services Rendered:</h4>
                <table>
                    <thead>
                        <tr>
                            <th>Service Name</th>
                            <th>Price (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${apptData.services.map(service => `
                            <tr>
                                <td>${service.service_name}</td>
                                <td>${parseFloat(service.service_price).toFixed(2)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>

            <div class="receipt-total">
                <strong>TOTAL: RM ${apptData.total_price}</strong>
            </div>

            <div class="receipt-thankyou">
                <p>Thank you for choosing NT BarberShop || 23 Hair Salon!</p>
                <p>We look forward to seeing you again.</p>
            </div>
        `;

        // Get the receipt container and populate it
        const receiptContainer = document.getElementById('receipt-container');
        receiptContainer.innerHTML = receiptHtml;

        // Show the receipt container and trigger print
        receiptContainer.style.display = 'block';

        // Save original body overflow style to restore later
        const originalBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden'; // Hide scrollbars during print preview

        // Print the content
        window.print();

        // After printing (or after print dialog is closed), restore original view
        receiptContainer.style.display = 'none';
        document.body.style.overflow = originalBodyOverflow;
    }
</script>

</body>
</html>

<?php include "Includes/templates/footer.php"; ?>
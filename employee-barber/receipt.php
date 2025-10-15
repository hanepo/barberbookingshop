<?php
require 'connect.php';

if (!isset($_GET['appointment_id'])) {
    echo "Invalid receipt.";
    exit();
}

$appointment_id = $_GET['appointment_id'];

// Get appointment and client info along with barber name
$stmt = $con->prepare("
    SELECT a.*, 
           c.first_name AS client_first_name, 
           c.last_name AS client_last_name, 
           CONCAT(e.first_name, ' ', e.last_name) AS barber_name
    FROM appointments a
    JOIN clients c ON a.client_id = c.client_id
    JOIN employees e ON a.employee_id = e.employee_id
    WHERE a.appointment_id = :id
");
$stmt->bindParam(':id', $appointment_id);
$stmt->execute();
$appt = $stmt->fetch(PDO::FETCH_ASSOC);

// Get service details
$services_stmt = $con->prepare("
    SELECT s.service_name, s.service_price
    FROM services_booked sb
    JOIN services s ON sb.service_id = s.service_id
    WHERE sb.appointment_id = :id
");
$services_stmt->bindParam(':id', $appointment_id);
$services_stmt->execute();
$services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);

$total = array_sum(array_column($services, 'service_price'));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt #<?= $appointment_id ?></title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
            background-color: #f5f5f5;
        }
        .receipt-box {
            max-width: 800px;
            margin: auto;
            padding: 30px 40px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
        }
        .header img {
            width: 100px;
            margin-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .info, .thankyou {
            margin-top: 25px;
        }
        .info p, .thankyou p {
            font-size: 14px;
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        .total-row td {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .btn-print {
            margin-top: 30px;
            background: #9e8a78;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-print:hover {
            background: #7a6b5c;
        }
        .thankyou{
          text-align: center;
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
    <div class="receipt-box">
                <!-- Back Icon -->
                <div class="logo-back">
            <a href="employee_dashboard.php" title="Back to Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#333" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 1-.5.5H3.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L3.707 7.5H14.5A.5.5 0 0 1 15 8z"/>
                </svg>
            </a>
        </div>

        <div class="header">
            <img src="Includes/images/biglogo.png" alt="Barbershop Logo">
            <h2>NT BarberShop || 23 Hair Salon</h2>
            <p>KLSC, No. 23, Jalan Wangsa Delima 5, Pusat Bandar Wangsa Maju, 53300 Kuala Lumpur</p>
            <p>Phone: (+03) 2444544812 | Email: ntbarbershop23@gmail.com</p>
            <hr>
            <h3>Appointment Receipt</h3>
        </div>

        <div class="info">
            <p><strong>Receipt No:</strong> #RC<?= $appointment_id ?></p>
            <p><strong>Date Issued:</strong> <?= date('d-m-Y H:i:s') ?></p>
            <p><strong>Booked By:</strong> <?= htmlspecialchars($appt['client_first_name'] . ' ' . $appt['client_last_name']) ?></p>
            <p><strong>Appointment For:</strong> <?= htmlspecialchars($appt['appointment_for_name'] ?? '-') ?></p>
            <p><strong>Barber:</strong> <?= htmlspecialchars($appt['barber_name']) ?></p>
            <p><strong>Appointment Time:</strong> <?= htmlspecialchars($appt['start_time']) ?> - <?= htmlspecialchars($appt['end_time_expected'] ?? '-') ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Price (RM)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($services as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['service_name']) ?></td>
                        <td><?= number_format($s['service_price'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td>Total</td>
                    <td>RM <?= number_format($total, 2) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="thankyou">
            <p>Thank you for choosing NT BarberShop || 23 Hair Salon!</p>
            <p>We look forward to serving you again.</p>
        </div>

        <button class="btn-print" onclick="window.print()">Print Receipt</button>
    </div>
</body>
</html>

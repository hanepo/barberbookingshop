<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['employee_id'])) {
    header("Location: loginbarber.php");
    exit();
}

$employee_id = $_SESSION['employee_id'];

// Ambil semua janji temu bersama info pelanggan
$stmt = $con->prepare("
    SELECT 
        a.*, c.first_name, c.last_name
    FROM 
        appointments a
    JOIN 
        clients c ON a.client_id = c.client_id
    WHERE 
        a.employee_id = :eid
    ORDER BY 
        a.date_created DESC
");
$stmt->bindParam(':eid', $employee_id);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil semua servis untuk setiap janji temu
$service_stmt = $con->prepare("
    SELECT sb.appointment_id, s.service_name, sc.category_name
    FROM services_booked sb
    JOIN services s ON sb.service_id = s.service_id
    JOIN service_categories sc ON s.category_id = sc.category_id
    WHERE sb.appointment_id = :aid
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard | NT Barbershop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f7f5f2;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 10px;
            color: #4a4a4a;
        }

        h3 {
            margin-top: 25px;
            color: #6e6e6e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        th {
            background-color: #eee;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        ul {
            padding-left: 20px;
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #9e8a78;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #7a6b5c;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #aaa;
            font-size: 14px;
        }

        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header-bar .btn i {
            margin-right: 6px;
        }

        .no-appointments {
            font-style: italic;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-bar">
        <h2>Welcome, Barber <?php echo htmlspecialchars($_SESSION['employee_name']); ?>!</h2>
        <div>
            <a href="account.php" class="btn" style="margin-right: 10px;">
                <i class="fas fa-user"></i> My Profile
            </a>
            <a href="logout.php" class="btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <h3>Your Appointments</h3>

    <?php if (count($appointments) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Queue</th>
                    <th>Date Booked</th>
                    <th>Client Name</th>
                    <th>Booked For</th>
                    <th>Booked Services</th>
                    <th>Start Time</th>
                    <th>Expected End</th>
                    <th>Canceled</th>
                    <th>Reason</th>
                    <th>Payment</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appt): ?>
                    <tr>
                        <td>NT00<?= htmlspecialchars($appt['appointment_id']) ?></td>
                        <td><?= htmlspecialchars($appt['date_created']) ?></td>
                        <td><?= htmlspecialchars($appt['first_name'] . ' ' . $appt['last_name']) ?></td>
                        <td><?= $appt['appointment_for_name'] ?? '-' ?></td>
                        <td>
                            <ul>
                                <?php
                                    $service_stmt->bindParam(':aid', $appt['appointment_id']);
                                    $service_stmt->execute();
                                    $services = $service_stmt->fetchAll(PDO::FETCH_ASSOC);
                                    if (count($services) > 0) {
                                        foreach ($services as $s) {
                                            echo '<li>' . htmlspecialchars($s['service_name']) . ' <small>(' . htmlspecialchars($s['category_name']) . ')</small></li>';
                                        }
                                    } else {
                                        echo '<li>-</li>';
                                    }
                                ?>
                            </ul>
                        </td>
                        <td><?= htmlspecialchars($appt['start_time']) ?></td>
                        <td><?= $appt['end_time_expected'] ?? '-' ?></td>
                        <td><?= $appt['canceled'] ? 'Yes' : 'No' ?></td>
                        <td><?= $appt['cancellation_reason'] ?? '-' ?></td>
                        <td>
                        <?php if ($appt['paid']): ?>
                                <span style="color: green; font-weight: bold;">Paid</span><br>
                                <a href="receipt.php?appointment_id=<?= $appt['appointment_id'] ?>" target="_blank" class="btn" style="margin-top: 5px;">Print Receipt</a>
                            <?php elseif (!$appt['canceled']): ?> <form method="post" action="mark_paid.php">
                                    <input type="hidden" name="appointment_id" value="<?= $appt['appointment_id'] ?>">
                                    <button type="submit" class="btn">Mark as Paid & Print</button>
                                </form>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-appointments">No appointments found for you.</p>
    <?php endif; ?>

    <div class="footer">
        &copy; <?= date("Y") ?> NT Barbershop System | Group 23 SDI
    </div>
</div>

</body>
</html>

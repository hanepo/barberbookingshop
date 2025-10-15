<?php
session_start();

if (!isset($_SESSION['username_barbershop_Xw211qAAsq4']) || !isset($_SESSION['password_barbershop_Xw211qAAsq4'])) {
    header('Location: login.php');
    exit();
}

include 'connect.php';
include 'Includes/functions/functions.php';

// Handle Delete BEFORE output
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $con->prepare("DELETE FROM clients WHERE client_id = ?");
    $stmt->execute([$delete_id]);
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Handle Update BEFORE output
if (isset($_POST['update_client'])) {
    $client_id = intval($_POST['client_id']);
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone_number = $_POST['phone_number'];
    $client_email = $_POST['client_email'];

    $stmt = $con->prepare("UPDATE clients SET first_name=?, last_name=?, phone_number=?, client_email=? WHERE client_id=?");
    $stmt->execute([$first_name, $last_name, $phone_number, $client_email, $client_id]);
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Ambil client_id yg diedit dari query string
$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;

$pageTitle = 'Clients';
include 'Includes/templates/header.php';

// Ambil data clients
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
$rows_clients = $stmt->fetchAll();
?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Clients</h1>
        <a href="generatereportclient.php" target="_blank" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-file-pdf fa-sm text-white-50"></i> Generate Report
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Clients</h6>
        </div>
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID#</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone Number</th>
                            <th>Email</th>
                            <th>Employee Chosen</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows_clients as $client): ?>
                            <tr>
                                <?php if ($client['client_id'] == $edit_id): ?>
                                    <!-- Mode edit -->
                                    <form method="post" action="">
                                        <td><?= htmlspecialchars($client['client_id']) ?></td>
                                        <td><input type="text" name="first_name" value="<?= htmlspecialchars($client['first_name']) ?>" required></td>
                                        <td><input type="text" name="last_name" value="<?= htmlspecialchars($client['last_name']) ?>" required></td>
                                        <td><input type="text" name="phone_number" value="<?= htmlspecialchars($client['phone_number']) ?>" required></td>
                                        <td><input type="email" name="client_email" value="<?= htmlspecialchars($client['client_email']) ?>" required></td>
                                        <td>
                                            <?php 
                                                if (!empty($client['employee_first_name'])) {
                                                    echo htmlspecialchars($client['employee_first_name'] . ' ' . $client['employee_last_name']);
                                                } else {
                                                    echo "<span class='text-muted'>No Employee</span>";
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <input type="hidden" name="client_id" value="<?= htmlspecialchars($client['client_id']) ?>">
                                            <button type="submit" name="update_client" class="btn btn-sm btn-success mb-1">Update</button>
                                            <a href="<?= strtok($_SERVER["REQUEST_URI"], '?') ?>" class="btn btn-sm btn-secondary">Cancel</a>
                                        </td>
                                    </form>
                                <?php else: ?>
                                    <!-- Mode tampilan biasa (readonly) -->
                                    <td><?= htmlspecialchars($client['client_id']) ?></td>
                                    <td><?= htmlspecialchars($client['first_name']) ?></td>
                                    <td><?= htmlspecialchars($client['last_name']) ?></td>
                                    <td><?= htmlspecialchars($client['phone_number']) ?></td>
                                    <td><?= htmlspecialchars($client['client_email']) ?></td>
                                    <td>
                                        <?php 
                                            if (!empty($client['employee_first_name'])) {
                                                echo htmlspecialchars($client['employee_first_name'] . ' ' . $client['employee_last_name']);
                                            } else {
                                                echo "<span class='text-muted'>No Employee</span>";
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="?edit=<?= $client['client_id'] ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
                                        <a href="?delete=<?= $client['client_id'] ?>" onclick="return confirm('Are you sure to delete this client?');" class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?php include 'Includes/templates/footer.php'; ?>

<?php
session_start();

// Check login session
if (!isset($_SESSION['username_barbershop_Xw211qAAsq4'])) {
    header('Location: login.php');
    exit();
}

include "connect.php";

// Fetch messages from DB
try {
    $stmt = $con->prepare("SELECT * FROM contact_messages ORDER BY id DESC");
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

$pageTitle = 'Customer Messages';
include 'Includes/templates/header.php'; // Must contain Bootstrap & Font Awesome
?>

<div class="container-fluid mt-4">

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert <?= $_GET['deleted'] === 'success' ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
            <?= $_GET['deleted'] === 'success' ? 'Message deleted successfully.' : 'Failed to delete message.' ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Customer Contact Messages</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Messages</h6>
        </div>
        <div class="card-body">

            <?php if (count($messages) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th class="text-start">Message</th>
                                <th>Received At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td><?= htmlspecialchars($msg['id']) ?></td>
                                    <td><?= htmlspecialchars($msg['name']) ?></td>
                                    <td><?= htmlspecialchars($msg['email']) ?></td>
                                    <td><?= htmlspecialchars($msg['subject']) ?></td>
                                    <td class="text-start" style="max-width: 300px; white-space: pre-wrap; word-wrap: break-word;">
                                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                    </td>
                                    <td><?= htmlspecialchars(date("d M Y, g:i A", strtotime($msg['created_at'] ?? ''))) ?></td>
                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($msg['email']) ?>?subject=Reply: <?= urlencode($msg['subject']) ?>" class="btn btn-sm btn-secondary mb-1">
                                            <i class="fas fa-reply"></i> Reply
                                        </a>
                                        <form method="POST" action="delete_message.php" onsubmit="return confirm('Are you sure you want to delete this message?');" style="display:inline;">
                                            <input type="hidden" name="message_id" value="<?= $msg['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No messages found.</div>
            <?php endif; ?>

        </div>
    </div>

</div>

<?php include 'Includes/templates/footer.php'; ?>

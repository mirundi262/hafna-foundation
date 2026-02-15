<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// DB connection
$conn = new mysqli('localhost', 'root', '', 'hafna_db');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM messages WHERE id=$id");
    header("Location: manage_messages.php");
    exit;
}

// Fetch all messages safely
$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Messages - Hafna Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Contact Messages</h3>
    <a href="dashboard.php" class="btn btn-secondary mb-3"><i class="fa fa-arrow-left me-1"></i> Back to Dashboard</a>

    <?php if ($result->num_rows > 0): ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Received</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($msg = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($msg['name']) ?></td>
                <td><?= htmlspecialchars($msg['email']) ?></td>
                <td><?= htmlspecialchars($msg['subject']) ?></td>
                <td><?= htmlspecialchars(substr($msg['message'], 0, 50)) ?>...</td>
                <td><?= $msg['created_at'] ?></td>
                <td>
                    <!-- Reply via mailto -->
                    <a href="mailto:<?= $msg['email'] ?>?subject=Re: <?= urlencode($msg['subject']) ?>" class="btn btn-sm btn-primary mb-1">
                        <i class="fa fa-reply"></i> Reply
                    </a>
                    <!-- View full message in modal -->
                    <button class="btn btn-sm btn-info mb-1" data-bs-toggle="modal" data-bs-target="#viewModal<?= $msg['id'] ?>">
                        <i class="fa fa-eye"></i> View
                    </button>
                    <!-- Delete -->
                    <a href="?delete=<?= $msg['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this message?')">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </td>
            </tr>

            <!-- Modal for viewing full message -->
            <div class="modal fade" id="viewModal<?= $msg['id'] ?>" tabindex="-1" aria-labelledby="viewModalLabel<?= $msg['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewModalLabel<?= $msg['id'] ?>">Message from <?= htmlspecialchars($msg['name']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Name:</strong> <?= htmlspecialchars($msg['name']) ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($msg['email']) ?></p>
                            <p><strong>Subject:</strong> <?= htmlspecialchars($msg['subject']) ?></p>
                            <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                            <p><strong>Received:</strong> <?= $msg['created_at'] ?></p>
                        </div>
                        <div class="modal-footer">
                            <a href="mailto:<?= $msg['email'] ?>?subject=Re: <?= urlencode($msg['subject']) ?>" class="btn btn-primary">
                                <i class="fa fa-reply"></i> Reply
                            </a>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="alert alert-info">No messages found.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

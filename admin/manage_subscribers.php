<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// DB connection
$conn = new mysqli('localhost', 'root', '', 'elux_db');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);


// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $subQuery = $conn->query("SELECT email FROM subscribers WHERE id=$id");
    $deletedEmail = '';
    if ($subQuery && $subQuery->num_rows > 0) {
        $deletedEmail = $subQuery->fetch_assoc()['email'];
    }
    $conn->query("DELETE FROM subscribers WHERE id=$id");
    header("Location: manage_subscribers.php?deleted=" . urlencode($deletedEmail));
    exit;
}

// Handle search/filter
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT * FROM subscribers";
if ($search) {
    $searchEscaped = $conn->real_escape_string($search);
    $sql .= " WHERE email LIKE '%$searchEscaped%'";
}
$sql .= " ORDER BY subscribed_at DESC";

$result = $conn->query($sql);
if (!$result) die("Query failed: " . $conn->error);

// Total subscribers
$totalSubscribers = $conn->query("SELECT COUNT(*) AS total FROM subscribers")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Subscribers - Hafna Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Subscribers</h3>
    <div class="d-flex justify-content-between mb-3">
        <a href="dashboard.php" class="btn btn-secondary"><i class="fa fa-arrow-left me-1"></i> Back to Dashboard</a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#messageAllModal">
            <i class="fa fa-envelope me-1"></i> Message All (<?= $totalSubscribers ?>)
        </button>
    </div>

    <!-- Search -->
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by email" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-success">Search</button>
            <a href="manage_subscribers.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <!-- Subscribers table -->
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Email</th>
                    <th>Subscribed On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $count = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= $row['subscribed_at'] ?></td>
                        <td>
                            <!-- Reply to single subscriber -->
                            <button class="btn btn-sm btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#replyModal"
                                data-email="<?= htmlspecialchars($row['email']) ?>">
                                <i class="fa fa-reply"></i> Reply
                            </button>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this subscriber?')">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No subscribers found.</div>
    <?php endif; ?>
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" aria-labelledby="replyModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="send_message.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="replyModalLabel">Reply to Subscriber</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="email" id="subscriberEmail">
          <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea name="message" id="message" rows="5" class="form-control" required></textarea>
          </div>
      </div>
      <div class="modal-footer">
          <button type="submit" class="btn btn-success">Send</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Message All Modal -->
<div class="modal fade" id="messageAllModal" tabindex="-1" aria-labelledby="messageAllModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="send_message.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="messageAllModalLabel">Message All Subscribers (<?= $totalSubscribers ?>)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="all_subscribers" value="1">
          <div class="mb-3">
              <label for="messageAll" class="form-label">Message</label>
              <textarea name="message" id="messageAll" rows="5" class="form-control" required></textarea>
          </div>
      </div>
      <div class="modal-footer">
          <button type="submit" class="btn btn-success">Send to All</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Toasts -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <!-- Deletion Toast -->
    <div id="deleteToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    <!-- Message Sent Toast -->
    <div id="messageToast" class="toast align-items-center text-bg-info border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Delete toast
    <?php if (!empty($_GET['deleted'])): ?>
        let toastBody = document.querySelector('#deleteToast .toast-body');
        toastBody.textContent = "Subscriber <?= htmlspecialchars($_GET['deleted']) ?> deleted successfully!";
        let deleteToastEl = document.getElementById('deleteToast');
        let toast = new bootstrap.Toast(deleteToastEl, { delay: 4000 });
        toast.show();
    <?php endif; ?>

    // Message sent toast
    <?php if (!empty($_GET['message_sent'])): ?>
        let msgToastBody = document.querySelector('#messageToast .toast-body');
        msgToastBody.textContent = "<?= htmlspecialchars($_GET['message_sent']) ?>";
        let msgToastEl = document.getElementById('messageToast');
        let msgToast = new bootstrap.Toast(msgToastEl, { delay: 4000 });
        msgToast.show();
    <?php endif; ?>

    // Fill reply modal with subscriber email
    const replyModal = document.getElementById('replyModal');
    replyModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const email = button.getAttribute('data-email');
        replyModal.querySelector('#subscriberEmail').value = email;
    });
});
</script>
</body>
</html>

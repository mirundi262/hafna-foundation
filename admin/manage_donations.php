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
    $donationQuery = $conn->query("SELECT name FROM donations WHERE id=$id");
    $deletedName = '';
    if ($donationQuery && $donationQuery->num_rows > 0) {
        $deletedName = $donationQuery->fetch_assoc()['name'];
    }
    $conn->query("DELETE FROM donations WHERE id=$id");
    header("Location: manage_donations.php?deleted=" . urlencode($deletedName));
    exit;
}

// Handle search/filter
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT * FROM donations";
if ($search) {
    $searchEscaped = $conn->real_escape_string($search);
    $sql .= " WHERE name LIKE '%$searchEscaped%' OR email LIKE '%$searchEscaped%' OR phone LIKE '%$searchEscaped%'";
}
$sql .= " ORDER BY created_at DESC";

$result = $conn->query($sql);
if (!$result) die("Query failed: " . $conn->error);

// Fetch total donations
$totalDonations = $conn->query("SELECT COUNT(*) AS total FROM donations")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Donations - Hafna Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Donations</h3>

    <div class="d-flex justify-content-between mb-3">
        <a href="dashboard.php" class="btn btn-secondary"><i class="fa fa-arrow-left me-1"></i> Back to Dashboard</a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#messageAllModal">
            <i class="fa fa-envelope me-1"></i> Message All (<?= $totalDonations ?>)
        </button>
    </div>

    <!-- Search form -->
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-success">Search</button>
            <a href="manage_donations.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <!-- Donations table -->
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Donation Message</th>
                    <th>Donated On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $count = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['donation_text']) ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <!-- Reply to donor -->
                            <button class="btn btn-sm btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#replyModal"
                                data-email="<?= htmlspecialchars($row['email']) ?>" data-name="<?= htmlspecialchars($row['name']) ?>">
                                <i class="fa fa-reply"></i> Reply
                            </button>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this donation?')">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No donations found.</div>
    <?php endif; ?>
</div>

<!-- Reply to Single Donor Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" aria-labelledby="replyModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="send_message.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="replyModalLabel">Reply to Donor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="email" id="donorEmail">
          <div class="mb-3">
              <label for="donorName" class="form-label">Donor</label>
              <input type="text" class="form-control" id="donorName" disabled>
          </div>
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

<!-- Message All Donors Modal -->
<div class="modal fade" id="messageAllModal" tabindex="-1" aria-labelledby="messageAllModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="send_message.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="messageAllModalLabel">Message All Donors</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="all_donors" value="1">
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

<!-- Deletion Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
  <div id="deleteToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($_GET['deleted'])): ?>
        let toastBody = document.querySelector('#deleteToast .toast-body');
        toastBody.textContent = "Donation from <?= htmlspecialchars($_GET['deleted']) ?> deleted successfully!";
        let deleteToastEl = document.getElementById('deleteToast');
        let toast = new bootstrap.Toast(deleteToastEl, { delay: 4000 });
        toast.show();
    <?php endif; ?>

    // Fill reply modal with donor info
    const replyModal = document.getElementById('replyModal');
    replyModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const email = button.getAttribute('data-email');
        const name = button.getAttribute('data-name');

        replyModal.querySelector('#donorEmail').value = email;
        replyModal.querySelector('#donorName').value = name;
    });
});
</script>
</body>
</html>

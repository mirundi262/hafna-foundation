<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// DB connection
$conn = new mysqli('localhost', 'root', '', 'hafna_db');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$adminRole = $_SESSION['admin_role'];
$adminUsername = $_SESSION['admin_username'] ?? 'Admin';

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Get program name before deleting
    $progQuery = $conn->query("SELECT program_name FROM programs_support WHERE id=$id");
    $deletedProgram = '';
    if ($progQuery && $progQuery->num_rows > 0) {
        $deletedProgram = $progQuery->fetch_assoc()['program_name'];
    }

    // Delete the record
    $conn->query("DELETE FROM programs_support WHERE id=$id");

    // Redirect with a success message
    header("Location: manage_support.php?deleted=" . urlencode($deletedProgram));
    exit;
}


// Handle program filter
$filterProgram = $_GET['program'] ?? '';

// Fetch unique program names for filter dropdown
$programsResult = $conn->query("SELECT DISTINCT program_name FROM programs_support");
$programs = [];
if ($programsResult && $programsResult->num_rows > 0) {
    while ($row = $programsResult->fetch_assoc()) {
        $programs[] = $row['program_name'];
    }
}

// Build query with filter
$sql = "SELECT * FROM programs_support";
if ($filterProgram) {
    $sql .= " WHERE program_name = '" . $conn->real_escape_string($filterProgram) . "'";
}
$sql .= " ORDER BY created_at DESC";

$result = $conn->query($sql);
if (!$result) die("Query failed: " . $conn->error);

// Fetch total amount donated per program
$summarySql = "SELECT program_name, SUM(amount) AS total_amount, COUNT(*) AS total_donations 
               FROM programs_support 
               GROUP BY program_name";
$summaryResult = $conn->query($summarySql);
$summary = [];
if ($summaryResult && $summaryResult->num_rows > 0) {
    while ($row = $summaryResult->fetch_assoc()) {
        $summary[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Supported Programs - Hafna Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Supported Programs</h3>
    <a href="dashboard.php" class="btn btn-secondary mb-3"><i class="fa fa-arrow-left me-1"></i> Back to Dashboard</a>

    <!-- Program filter -->
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <label for="program" class="col-form-label">Filter by Program:</label>
            </div>
            <div class="col-auto">
                <select name="program" id="program" class="form-select">
                    <option value="">All Programs</option>
                    <?php foreach ($programs as $prog): ?>
                        <option value="<?= htmlspecialchars($prog) ?>" <?= ($filterProgram === $prog) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($prog) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-success">Filter</button>
                <a href="manage_support.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <!-- Support entries -->
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Program</th>
                    <th>Donor Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Amount (UGX)</th>
                    <th>Payment Status</th>
                    <th>Received</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['program_name']) ?></td>
                        <td><?= htmlspecialchars($row['donor_name']) ?></td>
                        <td><?= htmlspecialchars($row['donor_email']) ?></td>
                        <td><?= htmlspecialchars($row['donor_phone']) ?></td>
                        <td><?= number_format($row['amount']) ?></td>
                        <td><?= htmlspecialchars($row['payment_status']) ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <a href="mailto:<?= $row['donor_email'] ?>?subject=Re: <?= urlencode($row['program_name']) ?>" class="btn btn-sm btn-primary mb-1">
                                <i class="fa fa-reply"></i> Reply
                            </a>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this entry?')">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No support entries found for this program.</div>
    <?php endif; ?>

    <!-- Summary table -->
<h5 class="mt-5">Programs Support Summary</h5>
<?php if (!empty($summary)): ?>
    <table class="table table-bordered table-striped mt-2">
        <thead class="table-success">
            <tr>
                <th>Program</th>
                <th>Total Donations (UGX)</th>
                <th>Number of Donors</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grandTotal = 0; // Initialize grand total
            foreach ($summary as $sum): 
                $grandTotal += $sum['total_amount']; // Add to grand total
            ?>
                <tr>
                    <td><?= htmlspecialchars($sum['program_name']) ?></td>
                    <td><?= number_format($sum['total_amount']) ?></td>
                    <td><?= $sum['total_donations'] ?></td>
                </tr>
            <?php endforeach; ?>
            <!-- Grand Total row -->
            <tr class="table-warning fw-bold">
                <td>Grand Total</td>
                <td><?= number_format($grandTotal) ?></td>
                <td><?= array_sum(array_column($summary, 'total_donations')) ?></td>
            </tr>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info">No program donations found.</div>
<?php endif; ?>

<!-- Deletion Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
  <div id="deleteToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <!-- The deleted program name will be inserted here -->
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($_GET['deleted'])): ?>
        // Set the deleted program name
        let toastBody = document.querySelector('#deleteToast .toast-body');
        toastBody.textContent = "<?= htmlspecialchars($_GET['deleted']) ?> deleted successfully!";

        // Initialize and show the toast
        let deleteToastEl = document.getElementById('deleteToast');
        let toast = new bootstrap.Toast(deleteToastEl, { delay: 4000 }); // disappears after 4 seconds
        toast.show();
    <?php endif; ?>
});
</script>

</body>
</html>

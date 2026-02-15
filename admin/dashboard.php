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

// Helper function to get count safely
function getCount($conn, $table) {
    $result = $conn->query("SELECT COUNT(*) as total FROM $table");
    if (!$result) die("Query failed for table $table: " . $conn->error);
    return $result->fetch_assoc()['total'];
}

// Get stats
$messageCount = getCount($conn, 'messages');
$subscribersCount = getCount($conn, 'subscribers');
$donationsCount = getCount($conn, 'donations');
$programsCount = getCount($conn, 'programs_support');

// Monthly stats
function getMonthlyCounts($conn, $table, $dateColumn = 'created_at') {
    $data = [];
    for ($m = 1; $m <= 12; $m++) {
        $result = $conn->query("SELECT COUNT(*) AS total FROM $table WHERE MONTH($dateColumn) = $m");
        $data[] = $result ? intval($result->fetch_assoc()['total']) : 0;
    }
    return $data;
}

$messagesMonthly = getMonthlyCounts($conn, 'messages');
$subscribersMonthly = getMonthlyCounts($conn, 'subscribers', 'subscribed_at');
$donationsMonthly = getMonthlyCounts($conn, 'donations');
$programsMonthly = getMonthlyCounts($conn, 'programs_support');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hafna Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f8f9fa; margin:0; padding:0; font-family: Arial, sans-serif; }
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #28a745;
            color: #fff;
            padding: 20px 0;
            overflow-y: auto;
        }
        .sidebar a { color: #fff; text-decoration: none; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.1); }
        .content { margin-left: 220px; padding: 80px 20px 20px 20px; }
        .topbar {
            position: fixed;
            top: 0;
            left: 220px;
            right: 0;
            height: 60px;
            background: #fff;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
        }
        .card-hover:hover { cursor: pointer; transform: scale(1.03); transition: 0.3s; }
        .footer { margin-left: 220px; text-align: center; padding: 10px 20px; font-size: 14px; background: #f8f9fa; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column bg-success text-white">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 text-white text-decoration-none">
        <span class="fs-4 fw-bold">Hafna Admin</span>
    </a>
    <hr class="text-white">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="manage_messages.php" class="nav-link text-white"><i class="fa fa-envelope me-2"></i> Messages</a>
        </li>
        <li>
            <a href="manage_support.php" class="nav-link text-white"><i class="fa fa-hand-holding-heart me-2"></i> Supported Programs</a>
        </li>
        <li>
            <a href="manage_subscribers.php" class="nav-link text-white"><i class="fa fa-users me-2"></i> Subscribers</a>
        </li>
        <li>
            <a href="manage_donations.php" class="nav-link text-white"><i class="fa fa-donate me-2"></i> Donations</a>
        </li>
        <li>
         <a href="login.php" class="nav-link text-white">
    <i class="fa fa-sign-out-alt me-2"></i> Logout
</a>

    </ul>
</div>

<!-- Topbar -->
<div class="topbar shadow-sm">
    <h5 class="mb-0 text-success"> HAFNA FOUNDATION ADMIN DASHBOARD</h5>
    <div class="d-flex align-items-center">
        <?php if ($adminRole === 'super'): ?>
            <a href="create_admin.php" class="btn btn-success me-3">Create Admin</a>
        <?php endif; ?>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fa fa-user-circle me-1"></i> <?= htmlspecialchars($adminUsername) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="login.php">Logout</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="content">

    <!-- Dashboard Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow p-3 card-hover border-success" onclick="location.href='manage_messages.php'">
                <div class="card-body text-center text-success">
                    <i class="fa fa-envelope fa-2x mb-2"></i>
                    <h5>Manage Messages</h5>
                    <p class="fw-bold"><?= $messageCount ?> total</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow p-3 card-hover border-danger" onclick="location.href='manage_support.php'">
                <div class="card-body text-center text-danger">
                    <i class="fa fa-hand-holding-heart fa-2x mb-2"></i>
                    <h5>Supported Programs</h5>
                    <p class="fw-bold"><?= $programsCount ?> total</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow p-3 card-hover border-success" onclick="location.href='manage_subscribers.php'">
                <div class="card-body text-center text-success">
                    <i class="fa fa-users fa-2x mb-2"></i>
                    <h5>Manage Subscribers</h5>
                    <p class="fw-bold"><?= $subscribersCount ?> total</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow p-3 card-hover border-danger" onclick="location.href='manage_donations.php'">
                <div class="card-body text-center text-danger">
                    <i class="fa fa-donate fa-2x mb-2"></i>
                    <h5>Manage Donations</h5>
                    <p class="fw-bold"><?= $donationsCount ?> total</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow p-3" onclick="window.location='manage_messages.php'" style="cursor:pointer;">
                <h6 class="text-success">Messages Monthly</h6>
                <canvas id="messagesChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow p-3" onclick="window.location='manage_donations.php'" style="cursor:pointer;">
                <h6 class="text-danger">Donations Monthly</h6>
                <canvas id="donationsChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow p-3" onclick="window.location='manage_subscribers.php'" style="cursor:pointer;">
                <h6 class="text-success">Subscribers Monthly</h6>
                <canvas id="subscribersChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow p-3" onclick="window.location='manage_support.php'" style="cursor:pointer;">
                <h6 class="text-danger">Supported Programs Monthly</h6>
                <canvas id="programsChart"></canvas>
            </div>
        </div>
    </div>
</div>



<div class="footer bg-success text-white py-3 text-center fw-bold">
    &copy; <?= date("Y") ?> Hafna Foundation. All rights reserved.
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];

// Chart function
function createLineChart(ctxId, label, data, borderColor, bgColor) {
    new Chart(document.getElementById(ctxId), {
        type: 'line',
        data: { labels: months, datasets: [{ label: label, data: data, borderColor: borderColor, backgroundColor: bgColor, tension:0.3 }] },
        options: { responsive:true }
    });
}

createLineChart('messagesChart', 'Messages', <?= json_encode($messagesMonthly) ?>, '#28a745', 'rgba(40,167,69,0.2)');
createLineChart('donationsChart', 'Donations', <?= json_encode($donationsMonthly) ?>, '#dc3545', 'rgba(220,53,69,0.2)');
createLineChart('subscribersChart', 'Subscribers', <?= json_encode($subscribersMonthly) ?>, '#28a745', 'rgba(40,167,69,0.2)');
createLineChart('programsChart', 'Supported Programs', <?= json_encode($programsMonthly) ?>, '#dc3545', 'rgba(220,53,69,0.2)');
</script>

</body>
</html>

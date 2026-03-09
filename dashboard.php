<?php
session_start();
include 'config/db.php';

// RBAC: Only MSWDO can access this page
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'MSWDO') {
    header("Location: login.php");
    exit();
}

// Fetch counts in one query
$countQuery = "
    SELECT 
        COUNT(*) AS total,
        SUM(priority='High') AS high,
        SUM(priority='Medium') AS medium,
        SUM(priority='Low') AS low
    FROM households
";
$countResult = mysqli_query($conn, $countQuery);
$counts = mysqli_fetch_assoc($countResult);

$barangays = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM barangays"))['total'];

include 'includes/sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="content">
<?php include 'includes/topbar.php'; ?>

<div class="container-fluid mt-4">

<h4 class="mb-4">Dashboard</h4>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow p-4 text-center">
            <h6>Total Households</h6>
            <h2><?= $counts['total'] ?></h2>
            <p class="text-muted">Registered families</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-4 text-center">
            <h6>High Priority Families</h6>
            <h2><?= $counts['high'] ?></h2>
            <p class="text-muted">Need immediate assistance</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-4 text-center">
            <h6>Medium Priority Families</h6>
            <h2><?= $counts['medium'] ?></h2>
            <p class="text-muted">Important to monitor</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-4 text-center">
            <h6>Barangays Covered</h6>
            <h2><?= $barangays ?></h2>
            <p class="text-muted">Municipality barangays</p>
        </div>
    </div>
</div>

<div class="row mt-4 g-3">
    <div class="col-md-6">
        <div class="card shadow p-5">
            <h6>System Information</h6>
            <p>
                This system helps the Municipal Social Welfare and Development Office (MSWDO)
                prioritize households eligible for financial assistance or relief support
                based on socio-economic indicators and vulnerability factors.
            </p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow p-5">
            <h6>Quick Actions</h6>
            <a href="add_household.php" class="btn btn-primary mt-3 w-100">
                <i class="bi bi-person-plus"></i> Add New Household
            </a>
            <a href="households.php" class="btn btn-secondary mt-3 w-100">
                <i class="bi bi-table"></i> View Household List
            </a>
        </div>
    </div>
</div>

</div>
</div>

</body>
</html>
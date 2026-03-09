<?php
session_start();
include 'config/db.php';

/* RBAC: Only MSWDO */
if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'MSWDO'){
    header("Location: login.php");
    exit;
}

/* Validate ID */
$household_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($household_id <= 0){
    header("Location: households.php");
    exit;
}

/* Fetch Household with Barangay Name */
$stmt = $conn->prepare("
    SELECT h.*, b.barangay_name 
    FROM households h
    LEFT JOIN barangays b ON h.barangay_id = b.id
    WHERE h.id = ?
");
$stmt->bind_param("i", $household_id);
$stmt->execute();
$household = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$household){
    die("Household not found.");
}

/* Fetch Members */
$stmt_members = $conn->prepare("SELECT * FROM household_members WHERE household_id=? ORDER BY id ASC");
$stmt_members->bind_param("i", $household_id);
$stmt_members->execute();
$membersQuery = $stmt_members->get_result();
$stmt_members->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Household</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="content">
<?php include 'includes/topbar.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="container mt-4">
<h4>Household Details</h4>

<div class="card shadow p-3 mb-3">
    <p><strong>Head of Family:</strong> <?php echo htmlspecialchars($household['household_head']); ?></p>
    <p><strong>Barangay:</strong> <?php echo htmlspecialchars($household['barangay_name']); ?></p>
    <p><strong>Family Size:</strong> <?php echo $household['family_size']; ?></p>
    <p><strong>Monthly Income:</strong> ₱<?php echo number_format($household['income'],2); ?></p>
    <p><strong>Priority:</strong> <?php echo $household['priority']; ?></p>
</div>

<h5>Household Members</h5>
<div class="table-responsive">
<table class="table table-sm table-bordered table-hover">
<thead class="table-light">
<tr>
    <th>#</th>
    <th>Full Name</th>
    <th>Age</th>
    <th>Sex</th>
    <th>Occupation</th>
    <th>Income</th>
    <th>PWD</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php if($membersQuery->num_rows > 0): 
    $i = 1;
    while($member = $membersQuery->fetch_assoc()): ?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo htmlspecialchars($member['full_name']); ?></td>
    <td><?php echo $member['age']; ?></td>
    <td><?php echo $member['sex']; ?></td>
    <td><?php echo htmlspecialchars($member['occupation']); ?></td>
    <td>₱<?php echo number_format($member['income'],2); ?></td>
    <td><?php echo $member['pwd'] ? 'Yes' : 'No'; ?></td>
    <td>
        <a href="edit_member.php?id=<?php echo $member['id']; ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i>
        </a>
        <a href="delete_member.php?id=<?php echo $member['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this member?')">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; else: ?>
<tr>
    <td colspan="8" class="text-center">No members added yet.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

<a href="households.php" class="btn btn-secondary mt-2"><i class="bi bi-arrow-left"></i> Back</a>
</div>

</div>
</body>
</html>
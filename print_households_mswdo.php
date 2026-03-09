<?php
session_start();
include __DIR__ . '/config/db.php';

/* RBAC: Only MSWDO */
if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'MSWDO'){
    header("Location: login.php");
    exit;
}

/* Get filters from URL */
$search = $_GET['search'] ?? '';
$barangay = $_GET['barangay'] ?? '';
$sort = $_GET['sort'] ?? '';

/* Base Query */
$query = "SELECT h.household_head, b.barangay_name
          FROM households h
          LEFT JOIN barangays b ON h.barangay_id = b.id
          WHERE 1=1";

$params = [];
$types = '';

/* Search Filter */
if($search !== ''){
    $query .= " AND (h.household_head LIKE ? OR b.barangay_name LIKE ?)";
    $search_param = "%$search%";
    $params[] = &$search_param;
    $params[] = &$search_param;
    $types .= 'ss';
}

/* Barangay Filter */
if($barangay !== ''){
    $query .= " AND b.barangay_name = ?";
    $params[] = &$barangay;
    $types .= 's';
}

/* Sorting */
switch($sort){
    case 'az': $query .= " ORDER BY h.household_head ASC"; break;
    case 'za': $query .= " ORDER BY h.household_head DESC"; break;
    default: $query .= " ORDER BY h.household_head ASC"; break;
}

/* Prepare and Execute */
$stmt = $conn->prepare($query);
if(!empty($params)){
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Print Households</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<style>
body{padding:40px;font-family:Arial, sans-serif;}
h3{margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
table th, table td{border:1px solid #000;padding:8px;text-align:left;}
.signature{height:35px;}
.printBtns{margin-bottom:20px;}
@media print{.printBtns{display:none;}}
</style>
</head>
<body>

<div class="printBtns">
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer"></i> Print</button>
    <button onclick="window.location.href='households.php'" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</button>
</div>

<h3>Household Beneficiaries (<?php echo date('F d, Y'); ?>)</h3>

<table>
<thead>
<tr>
    <th style="width:60%">Full Name</th>
    <th style="width:30%">Barangay</th>
    <th style="width:10%">Signature</th>
</tr>
</thead>
<tbody>
<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['household_head']); ?></td>
        <td><?php echo htmlspecialchars($row['barangay_name'] ?? ''); ?></td>
        <td class="signature"></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="3" class="text-center">No households found.</td>
</tr>
<?php endif; ?>
</tbody>
</table>

</body>
</html>
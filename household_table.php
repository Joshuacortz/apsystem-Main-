<?php
session_start();
include __DIR__ . '/config/db.php';

// RBAC: Only MSWDO
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'MSWDO'){
    echo "<tr><td colspan='7' class='text-center'>Access Denied</td></tr>";
    exit();
}

// Get filters
$search = $_GET['search'] ?? '';
$barangay = $_GET['barangay'] ?? '';
$sort = $_GET['sort'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));

$limit = 8;
$offset = ($page-1) * $limit;

// Base query
$where = [];
$params = [];
$types = '';

// Search filter
if($search !== ''){
    $where[] = "(h.household_head LIKE ? OR b.barangay_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}

// Barangay filter
if($barangay !== ''){
    $where[] = "b.barangay_name = ?";
    $params[] = $barangay;
    $types .= 's';
}

$whereSQL = $where ? "WHERE ".implode(" AND ", $where) : "";

// Sort
$sortSQL = match($sort) {
    'az' => "ORDER BY h.household_head ASC",
    'za' => "ORDER BY h.household_head DESC",
    'high_priority' => "ORDER BY FIELD(h.priority,'High','Medium','Low') ASC",
    'low_priority' => "ORDER BY FIELD(h.priority,'Low','Medium','High') ASC",
    'highest_income' => "ORDER BY h.income DESC",
    'lowest_income' => "ORDER BY h.income ASC",
    default => "ORDER BY h.id DESC"
};

// Count total rows for pagination
$countStmt = $conn->prepare("SELECT COUNT(*) as total FROM households h INNER JOIN barangays b ON h.barangay_id=b.id $whereSQL");
if($params) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalRows = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);
$countStmt->close();

// Fetch paginated rows
$query = "SELECT h.*, b.barangay_name FROM households h INNER JOIN barangays b ON h.barangay_id=b.id $whereSQL $sortSQL LIMIT ?,?";
$params[] = $offset;
$params[] = $limit;
$types .= 'ii';

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<table class="table table-sm table-hover mt-2">
<thead class="table-light">
<tr>
<th>ID</th>
<th>Household Head</th>
<th>Barangay</th>
<th>Income</th>
<th>Family Size</th>
<th>Priority</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr class="household-row pointer" data-id="<?= $row['id'] ?>">
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['household_head']) ?></td>
            <td><?= htmlspecialchars($row['barangay_name']) ?></td>
            <td>₱<?= number_format($row['income'],2) ?></td>
            <td><?= $row['family_size'] ?></td>
            <td><?= $row['priority'] ?></td>
            <td onclick="event.stopPropagation();">
                <a href="edit_household.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i>
                </a>
                <a href="delete_household.php?id=<?= $row['id'] ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="event.stopPropagation(); return confirm('Delete this household permanently?');">
                   <i class="bi bi-trash"></i>
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="7" class="text-center">No households found</td></tr>
<?php endif; ?>

</tbody>
</table>

<?php if($totalPages > 1): ?>
<nav>
<ul class="pagination justify-content-center">
<?php for($i=1; $i<=$totalPages; $i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
<a href="#" class="page-link" data-page="<?= $i ?>"><?= $i ?></a>
</li>
<?php endfor; ?>
</ul>
</nav>
<?php endif; ?>
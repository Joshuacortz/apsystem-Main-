<?php
session_start();
include 'config/db.php';

// RBAC: Only MSWDO allowed
if(!isset($_SESSION['id']) || $_SESSION['role'] != 'MSWDO'){
    header("Location: login.php");
    exit();
}

// Fetch barangays for filter
$barangays = [];
$bQuery = "SELECT barangay_name FROM barangays ORDER BY barangay_name ASC";
$bResult = mysqli_query($conn, $bQuery);
while($bRow = mysqli_fetch_assoc($bResult)){
    $barangays[] = $bRow['barangay_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Households - MSWDO</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="css/style.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="content">

<?php include 'includes/topbar.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="container-fluid mt-3">

<div class="d-flex justify-content-between align-items-center mb-2">
    <h4>Household List</h4>
    <div class="d-flex gap-2">
        <a href="add_household.php" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus"></i> Add Household
        </a>
        <button id="btnPrint" class="btn btn-secondary btn-sm">
            <i class="bi bi-printer"></i> Print List
        </button>
    </div>
</div>

<div class="card shadow p-2">
    <div class="d-flex flex-wrap gap-2 mb-2 align-items-center">
        <input type="text" id="search" placeholder="Search by household or barangay..." class="form-control" autocomplete="off">

        <button id="btnSearch" class="btn btn-primary btn-sm">
            <i class="bi bi-search"></i> Search
        </button>

        <select id="barangay" class="form-control">
            <option value="">All Barangays</option>
            <?php foreach($barangays as $bName): ?>
                <option value="<?= htmlspecialchars($bName) ?>"><?= htmlspecialchars($bName) ?></option>
            <?php endforeach; ?>
        </select>

        <select id="sortBy" class="form-control">
            <option value="">Sort By</option>
            <option value="az">Name A-Z</option>
            <option value="za">Name Z-A</option>
            <option value="high_priority">High Priority</option>
            <option value="low_priority">Low Priority</option>
            <option value="highest_income">Highest Income</option>
            <option value="lowest_income">Lowest Income</option>
        </select>
    </div>

    <div id="householdTable"></div>
</div>

</div>
</div>

<script>
function loadHouseholds(search='', barangay='', sort='', page=1){
    $.ajax({
        url:'household_table.php',
        type:'GET',
        data:{search, barangay, sort, page},
        success:function(data){
            $('#householdTable').html(data);
            $('.household-row').click(function(){
                window.location = 'view_household.php?id=' + $(this).data('id');
            });
        }
    });
}

/* INITIAL LOAD */
loadHouseholds();

/* FILTER EVENTS */
$('#search, #barangay, #sortBy').on('input change', function(){
    loadHouseholds($('#search').val(), $('#barangay').val(), $('#sortBy').val(), 1);
});
$('#btnSearch').on('click', function(){
    loadHouseholds($('#search').val(), $('#barangay').val(), $('#sortBy').val(), 1);
});

/* PAGINATION */
$(document).on('click', '.pagination a', function(e){
    e.preventDefault();
    loadHouseholds($('#search').val(), $('#barangay').val(), $('#sortBy').val(), $(this).data('page'));
});

/* PRINT LIST */
$('#btnPrint').on('click', function(){
    const search = $('#search').val();
    const barangay = $('#barangay').val();
    const sort = $('#sortBy').val();
    const url = `print_households_mswdo.php?search=${encodeURIComponent(search)}&barangay=${encodeURIComponent(barangay)}&sort=${encodeURIComponent(sort)}`;
    window.open(url,'_blank');
});
</script>

</body>
</html>
<div class="sidebar bg-light vh-100 p-3">

    <h4 class="mb-4">APSystem</h4>

    <?php
    $currentPage = basename($_SERVER['PHP_SELF']);
    ?>

    <a href="dashboard.php" class="d-flex align-items-center mb-2 text-decoration-none <?php echo $currentPage == 'dashboard.php' ? 'fw-bold' : ''; ?>">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="households.php" class="d-flex align-items-center mb-2 text-decoration-none <?php echo $currentPage == 'households.php' ? 'fw-bold' : ''; ?>">
        <i class="bi bi-people me-2"></i> Households
    </a>

    <a href="add_household.php" class="d-flex align-items-center mb-2 text-decoration-none <?php echo $currentPage == 'add_household.php' ? 'fw-bold' : ''; ?>">
        <i class="bi bi-person-plus me-2"></i> Add Household
    </a>

    <a href="logout.php" class="d-flex align-items-center mt-4 text-decoration-none">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>

</div>
<?php
session_start();
include 'config/db.php';

// RBAC: Only MSWDO can access
if (!isset($_SESSION['id']) || $_SESSION['role'] != 'MSWDO') {
    header("Location: login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

/* FETCH HOUSEHOLD */
$stmt = $conn->prepare("SELECT * FROM households WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$household = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$household) {
    die("Household not found.");
}

/* FETCH BARANGAYS */
$barangays = $conn->query("SELECT * FROM barangays ORDER BY barangay_name ASC");

/* FETCH MEMBERS */
$members_result = $conn->query("SELECT * FROM household_members WHERE household_id=$id ORDER BY id ASC");

/* HANDLE UPDATE */
if (isset($_POST['update'])) {

    $head = trim($_POST['household_head']);
    $family = max(0, (int)$_POST['family_size']);
    $income = max(0, (float)$_POST['income']);
    $barangay_id = (int)$_POST['barangay'];
    $disaster = in_array((int)$_POST['disaster_impact'], [0,1,2]) ? (int)$_POST['disaster_impact'] : 0;
    $source = ($_POST['income_source'] ?? 'Stable') === 'Unstable' ? 'Unstable' : 'Stable';
    $history = max(0, (int)$_POST['assistance_history']);

    /* CALCULATE SCORE */
    $score = 0;
    if ($income < 5000) $score += 30;
    elseif ($income < 10000) $score += 20;
    else $score += 10;
    $score += ($family * 2) + ($disaster * 10);
    if ($source === "Unstable") $score += 15;
    $score -= $history;

    $priority = $score >= 80 ? "High" : ($score >= 60 ? "Medium" : "Low");

    /* UPDATE HOUSEHOLD */
    $stmt = $conn->prepare("UPDATE households SET
        household_head=?, family_size=?, income=?, score=?, priority=?, disaster_impact=?,
        income_source=?, assistance_history=?, barangay_id=? WHERE id=?");
    $stmt->bind_param("sidsisisii", $head, $family, $income, $score, $priority, $disaster, $source, $history, $barangay_id, $id);
    $stmt->execute();
    $stmt->close();

    /* DELETE OLD MEMBERS */
    $stmt_del = $conn->prepare("DELETE FROM household_members WHERE household_id=?");
    $stmt_del->bind_param("i", $id);
    $stmt_del->execute();
    $stmt_del->close();

    /* INSERT UPDATED MEMBERS */
    if (!empty($_POST['member_name'])) {
        $names = $_POST['member_name'];
        $ages = $_POST['member_age'];
        $sexes = $_POST['member_sex'];
        $occupations = $_POST['member_occupation'];
        $incomes = $_POST['member_income'];
        $pwds = $_POST['member_pwd'] ?? [];

        foreach ($names as $i => $name) {
            $name = trim($name);
            $age = max(0,(int)$ages[$i]);
            $sex = in_array($sexes[$i], ['Male','Female']) ? $sexes[$i] : 'Male';
            $occupation = trim($occupations[$i]);
            $member_income = max(0,(float)$incomes[$i]);
            $is_pwd = in_array($i, $pwds) ? 1 : 0;

            $stmt2 = $conn->prepare("INSERT INTO household_members
                (household_id, full_name, age, sex, occupation, income, pwd)
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("isissdi", $id, $name, $age, $sex, $occupation, $member_income, $is_pwd);
            $stmt2->execute();
            $stmt2->close();
        }
    }

    header("Location: households.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Household</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons-1.11.0/bootstrap-icons.css">
<link rel="stylesheet" href="css/style.css">

<style>
.pwd-checkbox { display:flex; align-items:center; justify-content:center; height:100%; }
.pwd-checkbox input { margin-right:4px; }
</style>
</head>
<body>
<div class="content">
<?php include 'includes/topbar.php'; ?>

<div class="container-fluid mt-4">
<h4 class="mb-4">Edit Household</h4>

<div class="card shadow p-4">
<form method="POST">
<div class="row">

<div class="col-md-6 mb-3">
<label>Head of Family</label>
<input type="text" name="household_head" class="form-control" value="<?php echo htmlspecialchars($household['household_head']); ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Family Size</label>
<input type="number" name="family_size" class="form-control" value="<?php echo $household['family_size']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Monthly Income</label>
<input type="number" name="income" class="form-control" value="<?php echo $household['income']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Barangay</label>
<select name="barangay" class="form-control" required>
<option value="">Select Barangay</option>
<?php while($b = $barangays->fetch_assoc()): ?>
<option value="<?php echo $b['id']; ?>" <?php echo $household['barangay_id']==$b['id']?'selected':''; ?>>
<?php echo htmlspecialchars($b['barangay_name']); ?></option>
<?php endwhile; ?>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Disaster Impact</label>
<select name="disaster_impact" class="form-control">
<option value="0" <?php echo $household['disaster_impact']==0?'selected':''; ?>>None</option>
<option value="1" <?php echo $household['disaster_impact']==1?'selected':''; ?>>Moderate</option>
<option value="2" <?php echo $household['disaster_impact']==2?'selected':''; ?>>Severe</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Income Source</label>
<select name="income_source" class="form-control">
<option value="Stable" <?php echo $household['income_source']=='Stable'?'selected':''; ?>>Stable</option>
<option value="Unstable" <?php echo $household['income_source']=='Unstable'?'selected':''; ?>>Unstable</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Assistance History</label>
<input type="number" name="assistance_history" class="form-control" value="<?php echo $household['assistance_history']; ?>" min="0">
</div>
</div>

<hr>
<h5>Household Members</h5>
<div id="members_container"></div>

<div class="mb-3">
<button type="button" class="btn btn-info" onclick="addMember()">
<i class="bi bi-person-plus"></i> Add Member
</button>
</div>

<button type="submit" name="update" class="btn btn-success">
<i class="bi bi-save"></i> Update Household
</button>
<a href="households.php" class="btn btn-secondary">Cancel</a>
</form>
</div>
</div>
</div>

<script>
let memberIndex = 0;

function addMember(name='', age='', sex='Male', occupation='', income='', pwd=0){
    memberIndex++;
    const checked = pwd ? 'checked' : '';
    const container = document.getElementById('members_container');
    container.insertAdjacentHTML('beforeend', `
    <div class="row mb-2 border p-2" id="member_${memberIndex}">
        <div class="col-md-3">
            <input type="text" name="member_name[]" class="form-control" placeholder="Full Name" value="${name}" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="member_age[]" class="form-control" placeholder="Age" value="${age}" required>
        </div>
        <div class="col-md-2">
            <select name="member_sex[]" class="form-control" required>
                <option value="Male" ${sex=='Male'?'selected':''}>Male</option>
                <option value="Female" ${sex=='Female'?'selected':''}>Female</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" name="member_occupation[]" class="form-control" placeholder="Occupation" value="${occupation}">
        </div>
        <div class="col-md-2">
            <input type="number" name="member_income[]" class="form-control" placeholder="Income" value="${income}">
        </div>
        <div class="col-md-1 pwd-checkbox">
            <input type="checkbox" name="member_pwd[]" value="${memberIndex}" ${checked}> <span>PWD</span>
        </div>
        <div class="col-md-1 text-end">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeMember(${memberIndex})">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>`);
}

/* LOAD EXISTING MEMBERS */
<?php 
$index = 0;
while($m = $members_result->fetch_assoc()){
    $name = addslashes($m['full_name']);
    $age = $m['age'];
    $sex = $m['sex'];
    $occupation = addslashes($m['occupation']);
    $income = $m['income'];
    $pwd = $m['pwd'];
    echo "addMember('$name','$age','$sex','$occupation','$income','$pwd');\n";
}
?>

function removeMember(idx){
    const row = document.getElementById(`member_${idx}`);
    row.remove();
}
</script>
</body>
</html>
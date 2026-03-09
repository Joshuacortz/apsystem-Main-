<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ayuda Prioritization System - Login</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-icons-1.11.0/bootstrap-icons.css">

<style>
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}
.login-card{
    width:360px;
    padding:35px;
    background:white;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}
.login-card h3{
    text-align:center;
    margin-bottom:25px;
}
.form-control{
    border-radius:8px;
}
.btn-login{
    width:100%;
    background:#2563eb;
    border:none;
    border-radius:8px;
    padding:10px;
    color:white;
}
.btn-login:hover{
    background:#1d4ed8;
}
.system-title{
    text-align:center;
    margin-bottom:10px;
    font-size:14px;
    color:#555;
}
</style>

</head>

<body>

<div class="login-card">

<h3>Login</h3>
<p class="system-title">Automated Ayuda Prioritization System</p>

<form action="auth.php" method="POST" autocomplete="off">

    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required autocomplete="username">
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required autocomplete="current-password">
    </div>

    <button type="submit" class="btn-login">
        <i class="bi bi-box-arrow-in-right"></i> Login
    </button>

</form>

</div>

</body>
</html>
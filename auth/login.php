<?php
session_start();

if(isset($_SESSION['login'])){

header("Location: ../pages/dashboard.php");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Login KostEase</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link href="../assets/css/style.css" rel="stylesheet">

</head>

<body class="login-page">

<div class="login-box">

<div class="text-center mb-4">

<img src="../assets/img/logo.png" width="90">

<h2 class="mt-3">

KostEase

</h2>

<p>

Sistem Informasi Manajemen Kost

</p>

</div>

<form action="proses_login.php" method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-4">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
class="btn btn-primary w-100">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

</div>

</body>

</html>
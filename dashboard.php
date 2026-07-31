<?php
include 'includes/auth.php';
include 'config/database.php';

/* Dashboard Counts */
$projects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM projects"))['total'] ?? 0;
$skills = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM skills"))['total'] ?? 0;
$certificates = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM certificates"))['total'] ?? 0;
$messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages"))['total'] ?? 0;

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex">

<div class="container-fluid p-4">

<h2 class="mb-4">

Dashboard

</h2>

<div class="row">

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h1>

<?php echo $projects; ?>

</h1>

<h5>Projects</h5>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h1>

<?php echo $skills; ?>

</h1>

<h5>Skills</h5>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h1>

<?php echo $certificates; ?>

</h1>

<h5>Certificates</h5>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h1>

<?php echo $messages; ?>

</h1>

<h5>Messages</h5>

</div>

</div>

</div>

</div>

<div class="card shadow mt-4">

<div class="card-body">

<h4>

Welcome!

</h4>

<p>

Welcome to your Portfolio Management System dashboard.

Use the sidebar to manage your portfolio information.

</p>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
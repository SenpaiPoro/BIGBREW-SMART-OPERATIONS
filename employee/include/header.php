
<?php
include '../config/function.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (empty($_SESSION['username'])) {
    header('Location: ../login.php');
    exit;
}

// Get logged-in user
$employeeID = $_SESSION['id'];

$sql = "SELECT * FROM account WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $employeeID);
mysqli_stmt_execute($stmt);

$query = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($query);

// User information
$userName = $user['first_name'] ?? $_SESSION['username'];
$userRole = $user['type'] ?? 'Employee';
$userInitials = strtoupper(substr($userName, 0, 1));

// Dashboard information
$today = date('M j, Y');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard · BigBrew Smart Operations</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../assets/CSS/style.css">
</head>

<body>

    <?php include 'include/sidebar.php'; ?>

    <!-- ===================== MAIN ===================== -->
    <div class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="left">
                BigBrew Smart Operations
                <span class="loc">&nbsp;·&nbsp; Putatan, Muntinlupa</span>
            </div>

            <div class="right">
                <span class="date"><?= htmlspecialchars($today) ?></span>

                <a href="stock-alerts.php" class="alert-chip">
                    ⚠ <span>0</span> stock alerts
                </a>
            </div>
        </header>

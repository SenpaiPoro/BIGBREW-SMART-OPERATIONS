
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

        <!-- DASHBOARD CONTENT -->
        <main class="content">

            <h1 class="page-title">
                Good morning, <?= htmlspecialchars($userName) ?>
            </h1>

            <p class="page-sub">
                Here's your operational summary for today —
                <?= htmlspecialchars($today) ?>
            </p>

            <!-- STAT CARDS -->
            <div class="grid-stats">

                <a href="sales.php" class="stat green">
                    <div class="lbl">Today's Sales</div>
                    <div class="val">₱0.00</div>
                    <div class="sub">Net sales</div>
                </a>

                <div class="stat blue">
                    <div class="lbl">Transactions</div>
                    <div class="val">0</div>
                    <div class="sub">Today</div>
                </div>

                <a href="order-queue.php" class="stat amber">
                    <div class="lbl">Pending Orders</div>
                    <div class="val">0</div>
                    <div class="sub">New / Paid</div>
                </a>

                <a href="order-queue.php" class="stat amber">
                    <div class="lbl">Ready for Pickup</div>
                    <div class="val">0</div>
                    <div class="sub">Awaiting release</div>
                </a>

            </div>

            <!-- QUEUE AND INVENTORY -->
            <div class="grid-2">

                <section class="card">
                    <h3>Order Queue Status</h3>

                    <div class="q-status">
                        <div class="q-box slate">
                            <div class="n">0</div>
                            <div class="t">New / Paid</div>
                        </div>

                        <div class="q-box blue">
                            <div class="n">0</div>
                            <div class="t">Preparing</div>
                        </div>

                        <div class="q-box amber">
                            <div class="n">0</div>
                            <div class="t">Ready</div>
                        </div>
                    </div>

                    <a href="order-queue.php" class="btn-outline">
                        Open Order Queue →
                    </a>
                </section>

                <section class="card">
                    <h3>Inventory Alerts</h3>

                    <div class="alerts">
                        <a href="stock-alerts.php" class="alert-row amber">
                            <span>⚠ 0 low/out-of-stock ingredients</span>
                            <span>→</span>
                        </a>

                        <a href="stock-alerts.php" class="alert-row orange">
                            <span>🕐 0 ingredients expiring soon</span>
                            <span>→</span>
                        </a>

                        <a href="stock-alerts.php" class="alert-row red">
                            <span>✕ 0 expired ingredients</span>
                            <span>→</span>
                        </a>
                    </div>
                </section>

            </div>

            <!-- RECENT ORDERS -->
            <section class="card">

                <div class="card-head">
                    <h3>Recent Orders</h3>

                    <a href="order-queue.php" class="btn-ghost">
                        View Queue
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Source</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td class="order-no">#00000</td>
                                <td>Customer</td>
                                <td>
                                    <span class="badge b-blue">POS</span>
                                </td>
                                <td class="amount">₱0.00</td>
                                <td>
                                    <span class="badge b-blue">PREPARING</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </section>

        </main>
    </div>

    <?php include 'include/footer.php'; ?>

    <!-- SIDEBAR COLLAPSE SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const collapseButton = document.getElementById('sb-collapse');

            if (!sidebar || !collapseButton) {
                return;
            }

            if (window.innerWidth < 760) {
                sidebar.classList.add('collapsed');
            }

            collapseButton.addEventListener('click', function () {
                sidebar.classList.toggle('collapsed');
            });
        });
    </script>

</body>
</html>

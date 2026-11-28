
<?php
include 'include/header.php';
include 'include/sidebar.php';

$firstName = explode(' ', trim($userName))[0];
$today = date('M j, Y');
?>

<!-- ===================== MAIN ===================== -->
<div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="left">
            BigBrew Smart Operations
            <span class="loc">&nbsp;·&nbsp; Putatan, Muntinlupa</span>
        </div>

        <div class="right">
            <span class="date"><?= e($today) ?></span>

            <!-- Display only when stock alerts exist -->
            <a href="stock-alerts.php" class="alert-chip">
                ⚠ <span>0</span> stock alerts
            </a>
        </div>
    </header>

    <!-- DASHBOARD CONTENT -->
    <main class="content">

        <h1 class="page-title">
            Good morning, <?= e($firstName) ?>
        </h1>

        <p class="page-sub">
            Here's your operational summary for today — <?= e($today) ?>
        </p>

        <!-- ===================== STAT CARDS ===================== -->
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

        <!-- ===================== QUEUE & INVENTORY ===================== -->
        <div class="grid-2">

            <!-- ORDER QUEUE STATUS -->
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

            <!-- INVENTORY ALERTS -->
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

        <!-- ===================== RECENT ORDERS ===================== -->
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

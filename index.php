<?php
require_once 'db.php';

// Get dashboard statistics
$totalCustomers = $pdo->query("SELECT COUNT(*) as count FROM customers")->fetch()['count'];
$totalReservations = $pdo->query("SELECT COUNT(*) as count FROM reservations")->fetch()['count'];
$totalTables = $pdo->query("SELECT COUNT(*) as count FROM tables")->fetch()['count'];
$availableTables = $pdo->query("SELECT COUNT(*) as count FROM tables WHERE status = 'available'")->fetch()['count'];
$menuItems = $pdo->query("SELECT COUNT(*) as count FROM menus")->fetch()['count'];

// Get recent reservations
$recentReservations = $pdo->query("
    SELECT r.*, c.name as customer_name, t.table_number 
    FROM reservations r 
    JOIN customers c ON r.customer_id = c.id 
    JOIN tables t ON r.table_id = t.id 
    ORDER BY r.reservation_time DESC 
    LIMIT 5
")->fetchAll();

// Get recent menu items
$recentMenus = $pdo->query("
    SELECT * FROM menus 
    ORDER BY created_at DESC 
    LIMIT 5
")->fetchAll();

// Get table status overview
$tableStatus = $pdo->query("SELECT status, COUNT(*) as count FROM tables GROUP BY status")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Restaurant Reservation System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <span>Restaurant</span>
                <span>System</span>
            </div>
            <nav class="nav-links">
                <a href="index.php" class="active">Dashboard</a>
                <a href="customers/index.php">Customers</a>
                <a href="reservations/index.php">Reservations</a>
                <a href="tables/index.php">Tables</a>
                <a href="menus/index.php">Menus</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Statistics Cards -->
        <div class="dashboard-grid">
            <div class="card">
                <div class="card-title">
                    <span>Total Customers</span>
                </div>
                <div style="font-size: 48px; font-weight: bold; color: var(--primary-color);"><?= $totalCustomers ?></div>
                <div style="color: var(--text-secondary); margin-top: 10px;">
                    <a href="customers/index.php" style="color: var(--primary-color); text-decoration: none;">View All Customers</a>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    <span>Active Reservations</span>
                </div>
                <div style="font-size: 48px; font-weight: bold; color: var(--secondary-color);"><?= $totalReservations ?></div>
                <div style="color: var(--text-secondary); margin-top: 10px;">
                    <a href="reservations/index.php" style="color: var(--primary-color); text-decoration: none;">Manage Reservations</a>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    <span>Table Status</span>
                </div>
                <div style="font-size: 48px; font-weight: bold; color: var(--success-color);"><?= $availableTables ?>/<?= $totalTables ?></div>
                <div style="color: var(--text-secondary); margin-top: 10px;">
                    <span style="color: var(--success-color);">Available</span> / 
                    <span style="color: var(--danger-color);">Occupied</span>
                </div>
                <div style="color: var(--text-secondary); margin-top: 10px;">
                    <a href="tables/index.php" style="color: var(--primary-color); text-decoration: none;">View Tables</a>
                </div>
            </div>

            <div class="card">
                <div class="card-title">
                    <span>Menu Items</span>
                </div>
                <div style="font-size: 48px; font-weight: bold; color: var(--warning-color);"><?= $menuItems ?></div>
                <div style="color: var(--text-secondary); margin-top: 10px;">
                    <a href="menus/index.php" style="color: var(--primary-color); text-decoration: none;">Manage Menus</a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-title">
                <span>Quick Actions</span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <a href="customers/index.php" class="btn btn-primary" style="text-align: center;">Add New Customer</a>
                <a href="reservations/index.php" class="btn btn-primary" style="text-align: center;">Create Reservation</a>
                <a href="tables/index.php" class="btn btn-primary" style="text-align: center;">Update Table Status</a>
                <a href="menus/index.php" class="btn btn-primary" style="text-align: center;">Add Menu Item</a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="dashboard-grid">
            <div class="card">
                <div class="card-title">
                    <span>Recent Reservations</span>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Table</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentReservations as $reservation): ?>
                            <tr>
                                <td><?= htmlspecialchars($reservation['customer_name']) ?></td>
                                <td>Table <?= $reservation['table_number'] ?></td>
                                <td><?= date('M j, h:i A', strtotime($reservation['reservation_time'])) ?></td>
                                <td>
                                    <span class="badge badge-<?= $reservation['status'] ?>">
                                        <?= ucfirst($reservation['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($recentReservations)): ?>
                    <p style="text-align: center; color: var(--text-secondary); padding: 20px;">No reservations yet</p>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="card-title">
                    <span>Recent Menu Items</span>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentMenus as $menu): ?>
                            <tr>
                                <td><?= htmlspecialchars($menu['name']) ?></td>
                                <td style="color: var(--primary-color); font-weight: bold;">$<?= number_format($menu['price'], 2) ?></td>
                                <td>
                                    <span class="badge" style="background: var(--card-bg); border: 1px solid var(--primary-color); color: var(--primary-color);">
                                        <?= htmlspecialchars($menu['category']) ?>
                                    </span>
                                </td>
                                <td><?= date('M j, Y', strtotime($menu['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (empty($recentMenus)): ?>
                    <p style="text-align: center; color: var(--text-secondary); padding: 20px;">No menu items yet</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Table Overview -->
        <div class="card">
            <div class="card-title">
                <span>Table Overview</span>
            </div>
            <div class="tables-grid">
                <?php
                $tables = $pdo->query("SELECT * FROM tables ORDER BY table_number")->fetchAll();
                foreach ($tables as $table): ?>
                <div class="table-card <?= $table['status'] ?>">
                    <div class="table-number">Table <?= $table['table_number'] ?></div>
                    <div class="table-capacity">Capacity: <?= $table['capacity'] ?></div>
                    <div class="table-status <?= $table['status'] === 'available' ? 'status-available' : 'status-occupied' ?>">
                        <?= ucfirst($table['status']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh dashboard every 30 seconds
        setTimeout(function() {
            window.location.reload();
        }, 30000);

        // Add some interactivity
        document.querySelectorAll('.table-card').forEach(card => {
            card.addEventListener('click', function() {
                const tableNumber = this.querySelector('.table-number').textContent;
                const status = this.querySelector('.table-status').textContent;
                console.log(`${tableNumber} is ${status}`);
            });
        });
    </script>
</body>
</html>

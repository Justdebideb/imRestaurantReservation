<?php
require_once '../db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                $stmt = $pdo->prepare("UPDATE tables SET status = ? WHERE id = ?");
                $stmt->execute([$_POST['status'], $_POST['id']]);
                break;
        }
        header('Location: index.php');
        exit;
    }
}

// Get all tables
$tables = $pdo->query("SELECT * FROM tables ORDER BY table_number")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tables - Restaurant Reservation System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <span>Restaurant</span>
                <span>System</span>
            </div>
            <nav class="nav-links">
                <a href="../index.php">Dashboard</a>
                <a href="../customers/index.php">Customers</a>
                <a href="../reservations/index.php">Reservations</a>
                <a href="index.php" class="active">Tables</a>
                <a href="../menus/index.php">Menus</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-title">
                <span>Table Management</span>
            </div>
            
            <div class="tables-grid">
                <?php foreach ($tables as $table): ?>
                <div class="table-card <?= $table['status'] ?>" onclick="updateTableStatus(<?= $table['id'] ?>, '<?= $table['status'] ?>')">
                    <div class="table-number">Table <?= $table['table_number'] ?></div>
                    <div class="table-capacity">Capacity: <?= $table['capacity'] ?></div>
                    <div class="table-status <?= $table['status'] === 'available' ? 'status-available' : 'status-occupied' ?>">
                        <?= ucfirst($table['status']) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <span>Table Details</span>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Table #</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tables as $table): ?>
                        <tr>
                            <td><?= $table['table_number'] ?></td>
                            <td><?= $table['capacity'] ?> persons</td>
                            <td>
                                <span class="badge <?= $table['status'] === 'available' ? 'status-available' : 'status-occupied' ?>">
                                    <?= ucfirst($table['status']) ?>
                                </span>
                            </td>
                            <td><?= date('M j, Y', strtotime($table['created_at'])) ?></td>
                            <td>
                                <?php if ($table['status'] === 'available'): ?>
                                    <button class="btn btn-danger btn-sm" onclick="updateTableStatus(<?= $table['id'] ?>, 'available')">Mark Occupied</button>
                                <?php else: ?>
                                    <button class="btn btn-success btn-sm" onclick="updateTableStatus(<?= $table['id'] ?>, 'occupied')">Mark Available</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <form id="statusForm" method="POST" style="display: none;">
        <input type="hidden" name="action" value="update_status">
        <input type="hidden" name="id" id="tableId">
        <input type="hidden" name="status" id="tableStatus">
    </form>

    <script>
        function updateTableStatus(id, currentStatus) {
            const newStatus = currentStatus === 'available' ? 'occupied' : 'available';
            const confirmMessage = currentStatus === 'available' 
                ? 'Mark this table as occupied?' 
                : 'Mark this table as available?';
            
            if (confirm(confirmMessage)) {
                document.getElementById('tableId').value = id;
                document.getElementById('tableStatus').value = newStatus;
                document.getElementById('statusForm').submit();
            }
        }
    </script>
</body>
</html>

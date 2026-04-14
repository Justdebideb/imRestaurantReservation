<?php
require_once '../db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $stmt = $pdo->prepare("INSERT INTO reservations (customer_id, table_id, reservation_time, status) VALUES (?, ?, ?, ?)");
                $stmt->execute([$_POST['customer_id'], $_POST['table_id'], $_POST['reservation_time'], 'booked']);
                
                // Update table status to occupied
                $stmt = $pdo->prepare("UPDATE tables SET status = 'occupied' WHERE id = ?");
                $stmt->execute([$_POST['table_id']]);
                break;
            
            case 'update':
                $stmt = $pdo->prepare("UPDATE reservations SET customer_id = ?, table_id = ?, reservation_time = ?, status = ? WHERE id = ?");
                $stmt->execute([$_POST['customer_id'], $_POST['table_id'], $_POST['reservation_time'], $_POST['status'], $_POST['id']]);
                break;
            
            case 'delete':
                // Get table_id before deleting
                $stmt = $pdo->prepare("SELECT table_id FROM reservations WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $reservation = $stmt->fetch();
                
                // Delete reservation
                $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                
                // Update table status to available
                if ($reservation) {
                    $stmt = $pdo->prepare("UPDATE tables SET status = 'available' WHERE id = ?");
                    $stmt->execute([$reservation['table_id']]);
                }
                break;
        }
        header('Location: index.php');
        exit;
    }
}

// Get all reservations with customer and table info
$reservations = $pdo->query("
    SELECT r.*, c.name as customer_name, c.email, t.table_number 
    FROM reservations r 
    JOIN customers c ON r.customer_id = c.id 
    JOIN tables t ON r.table_id = t.id 
    ORDER BY r.reservation_time DESC
")->fetchAll();

// Get customers and tables for dropdowns
$customers = $pdo->query("SELECT * FROM customers ORDER BY name")->fetchAll();
$availableTables = $pdo->query("SELECT * FROM tables WHERE status = 'available' ORDER BY table_number")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations - Restaurant Reservation System</title>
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
                <a href="index.php" class="active">Reservations</a>
                <a href="../tables/index.php">Tables</a>
                <a href="../menus/index.php">Menus</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-title">
                <span>Reservation Management</span>
                <button class="btn btn-primary btn-sm" onclick="openModal()">New Reservation</button>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Table</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= $reservation['id'] ?></td>
                            <td>
                                <div><?= htmlspecialchars($reservation['customer_name']) ?></div>
                                <small style="color: var(--text-secondary)"><?= htmlspecialchars($reservation['email']) ?></small>
                            </td>
                            <td>Table <?= $reservation['table_number'] ?></td>
                            <td><?= date('M j, Y h:i A', strtotime($reservation['reservation_time'])) ?></td>
                            <td>
                                <span class="badge badge-<?= $reservation['status'] ?>">
                                    <?= ucfirst($reservation['status']) ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editReservation(<?= htmlspecialchars(json_encode($reservation)) ?>)">Edit</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteReservation(<?= $reservation['id'] ?>)">Cancel</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Reservation Modal -->
    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">New Reservation</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="reservationForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="reservationId">
                
                <div class="form-group">
                    <label for="customer_id">Customer</label>
                    <select id="customer_id" name="customer_id" required>
                        <option value="">Select Customer</option>
                        <?php foreach ($customers as $customer): ?>
                        <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?> - <?= htmlspecialchars($customer['email']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="table_id">Table</label>
                    <select id="table_id" name="table_id" required>
                        <option value="">Select Table</option>
                        <?php foreach ($availableTables as $table): ?>
                        <option value="<?= $table['id'] ?>">Table <?= $table['table_number'] ?> (<?= $table['capacity'] ?> persons)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="reservation_time">Reservation Date & Time</label>
                    <input type="datetime-local" id="reservation_time" name="reservation_time" required>
                </div>
                
                <div class="form-group" id="statusGroup" style="display: none;">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="booked">Booked</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Reservation</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'New Reservation';
            document.getElementById('formAction').value = 'create';
            document.getElementById('reservationForm').reset();
            document.getElementById('statusGroup').style.display = 'none';
            
            // Set minimum datetime to current time
            const now = new Date();
            const localDateTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
            document.getElementById('reservation_time').min = localDateTime;
            
            document.getElementById('reservationModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('reservationModal').style.display = 'none';
        }

        function editReservation(reservation) {
            document.getElementById('modalTitle').textContent = 'Edit Reservation';
            document.getElementById('formAction').value = 'update';
            document.getElementById('reservationId').value = reservation.id;
            document.getElementById('customer_id').value = reservation.customer_id;
            document.getElementById('table_id').value = reservation.table_id;
            document.getElementById('reservation_time').value = reservation.reservation_time.replace(' ', 'T');
            document.getElementById('status').value = reservation.status;
            document.getElementById('statusGroup').style.display = 'block';
            document.getElementById('reservationModal').style.display = 'flex';
        }

        function deleteReservation(id) {
            if (confirm('Are you sure you want to cancel this reservation?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('reservationModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>

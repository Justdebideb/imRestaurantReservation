<?php
require_once '../db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $stmt = $pdo->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['name'], $_POST['email'], $_POST['phone']]);
                break;
            
            case 'update':
                $stmt = $pdo->prepare("UPDATE customers SET name = ?, email = ?, phone = ? WHERE id = ?");
                $stmt->execute([$_POST['name'], $_POST['email'], $_POST['phone'], $_POST['id']]);
                break;
            
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                break;
        }
        header('Location: index.php');
        exit;
    }
}

// Get all customers
$customers = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - Restaurant Reservation System</title>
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
                <a href="index.php" class="active">Customers</a>
                <a href="../reservations/index.php">Reservations</a>
                <a href="../tables/index.php">Tables</a>
                <a href="../menus/index.php">Menus</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-title">
                <span>Customers Management</span>
                <button class="btn btn-primary btn-sm" onclick="openModal()">Add Customer</button>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= $customer['id'] ?></td>
                            <td><?= htmlspecialchars($customer['name']) ?></td>
                            <td><?= htmlspecialchars($customer['email']) ?></td>
                            <td><?= htmlspecialchars($customer['phone']) ?></td>
                            <td><?= date('M j, Y', strtotime($customer['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editCustomer(<?= htmlspecialchars(json_encode($customer)) ?>)">Edit</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteCustomer(<?= $customer['id'] ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Customer Modal -->
    <div id="customerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Add Customer</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="customerForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="customerId">
                
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Customer</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'Add Customer';
            document.getElementById('formAction').value = 'create';
            document.getElementById('customerForm').reset();
            document.getElementById('customerModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('customerModal').style.display = 'none';
        }

        function editCustomer(customer) {
            document.getElementById('modalTitle').textContent = 'Edit Customer';
            document.getElementById('formAction').value = 'update';
            document.getElementById('customerId').value = customer.id;
            document.getElementById('name').value = customer.name;
            document.getElementById('email').value = customer.email;
            document.getElementById('phone').value = customer.phone;
            document.getElementById('customerModal').style.display = 'flex';
        }

        function deleteCustomer(id) {
            if (confirm('Are you sure you want to delete this customer?')) {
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
            const modal = document.getElementById('customerModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>

<?php
require_once '../db.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $stmt = $pdo->prepare("INSERT INTO menus (name, price, category) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['name'], $_POST['price'], $_POST['category']]);
                break;
            
            case 'update':
                $stmt = $pdo->prepare("UPDATE menus SET name = ?, price = ?, category = ? WHERE id = ?");
                $stmt->execute([$_POST['name'], $_POST['price'], $_POST['category'], $_POST['id']]);
                break;
            
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM menus WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                break;
        }
        header('Location: index.php');
        exit;
    }
}

// Get all menu items
$menus = $pdo->query("SELECT * FROM menus ORDER BY category, name")->fetchAll();

// Get categories for statistics
$categories = $pdo->query("SELECT category, COUNT(*) as count FROM menus GROUP BY category ORDER BY count DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menus - Restaurant Reservation System</title>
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
                <a href="../tables/index.php">Tables</a>
                <a href="../menus/index.php" class="active">Menus</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="dashboard-grid">
            <div class="card">
                <div class="card-title">
                    <span>Menu Management</span>
                    <button class="btn btn-primary btn-sm" onclick="openModal()">Add Menu Item</button>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Added</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menus as $menu): ?>
                            <tr>
                                <td><?= $menu['id'] ?></td>
                                <td><?= htmlspecialchars($menu['name']) ?></td>
                                <td style="color: var(--primary-color); font-weight: bold;">$<?= number_format($menu['price'], 2) ?></td>
                                <td>
                                    <span class="badge" style="background: var(--card-bg); border: 1px solid var(--primary-color); color: var(--primary-color);">
                                        <?= htmlspecialchars($menu['category']) ?>
                                    </span>
                                </td>
                                <td><?= date('M j, Y', strtotime($menu['created_at'])) ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick="editMenu(<?= htmlspecialchars(json_encode($menu)) ?>)">Edit</button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteMenu(<?= $menu['id'] ?>)">Delete</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if (empty($menus)): ?>
                    <p style="text-align: center; color: var(--text-secondary); padding: 40px;">No menu items yet. Click "Add Menu Item" to get started!</p>
                <?php endif; ?>
            </div>

            <div class="card">
                <div class="card-title">
                    <span>Menu Statistics</span>
                </div>
                
                <?php
                $totalItems = $pdo->query("SELECT COUNT(*) as count FROM menus")->fetch()['count'];
                $avgPrice = $pdo->query("SELECT AVG(price) as avg FROM menus")->fetch()['avg'];
                $maxPrice = $pdo->query("SELECT MAX(price) as max FROM menus")->fetch()['max'];
                $minPrice = $pdo->query("SELECT MIN(price) as min FROM menus")->fetch()['min'];
                ?>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div style="text-align: center; padding: 20px; background: var(--darker-bg); border-radius: 10px;">
                        <div style="font-size: 36px; font-weight: bold; color: var(--primary-color);"><?= $totalItems ?></div>
                        <div style="color: var(--text-secondary);">Total Items</div>
                    </div>
                    <div style="text-align: center; padding: 20px; background: var(--darker-bg); border-radius: 10px;">
                        <div style="font-size: 36px; font-weight: bold; color: var(--secondary-color);">$<?= number_format($avgPrice, 2) ?></div>
                        <div style="color: var(--text-secondary);">Average Price</div>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div style="text-align: center; padding: 20px; background: var(--darker-bg); border-radius: 10px;">
                        <div style="font-size: 24px; font-weight: bold; color: var(--success-color);">$<?= number_format($minPrice, 2) ?></div>
                        <div style="color: var(--text-secondary);">Lowest Price</div>
                    </div>
                    <div style="text-align: center; padding: 20px; background: var(--darker-bg); border-radius: 10px;">
                        <div style="font-size: 24px; font-weight: bold; color: var(--warning-color);">$<?= number_format($maxPrice, 2) ?></div>
                        <div style="color: var(--text-secondary);">Highest Price</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <span>Categories</span>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <?php foreach ($categories as $category): ?>
                <div style="text-align: center; padding: 20px; background: var(--darker-bg); border-radius: 10px; border: 2px solid var(--primary-color);">
                    <div style="font-size: 24px; font-weight: bold; color: var(--primary-color);"><?= $category['count'] ?></div>
                    <div style="color: var(--text-secondary);"><?= htmlspecialchars($category['category']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Menu Modal -->
    <div id="menuModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Add Menu Item</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form id="menuForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="menuId">
                
                <div class="form-group">
                    <label for="name">Item Name</label>
                    <input type="text" id="name" name="name" required placeholder="e.g., Grilled Salmon">
                </div>
                
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required placeholder="24.99">
                </div>
                
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="Appetizer">Appetizer</option>
                        <option value="Main Course">Main Course</option>
                        <option value="Dessert">Dessert</option>
                        <option value="Beverage">Beverage</option>
                        <option value="Soup">Soup</option>
                        <option value="Salad">Salad</option>
                        <option value="Side Dish">Side Dish</option>
                        <option value="Special">Special</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Menu Item</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'Add Menu Item';
            document.getElementById('formAction').value = 'create';
            document.getElementById('menuForm').reset();
            document.getElementById('menuModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('menuModal').style.display = 'none';
        }

        function editMenu(menu) {
            document.getElementById('modalTitle').textContent = 'Edit Menu Item';
            document.getElementById('formAction').value = 'update';
            document.getElementById('menuId').value = menu.id;
            document.getElementById('name').value = menu.name;
            document.getElementById('price').value = menu.price;
            document.getElementById('category').value = menu.category;
            document.getElementById('menuModal').style.display = 'flex';
        }

        function deleteMenu(id) {
            if (confirm('Are you sure you want to delete this menu item?')) {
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
            const modal = document.getElementById('menuModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>

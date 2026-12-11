<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/db.php'; 

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /barber-salon/login.php");
    exit;
}

$errors = [];

// ==========================================
// 1. HANDLE ADD OR UPDATE
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_service'])) {
    $service_id = (int)($_POST['service_id'] ?? 0);
    $name       = trim($_POST['name'] ?? '');
    $price      = trim($_POST['price'] ?? '');
    $duration   = trim($_POST['duration_minutes'] ?? '');

    // Validation
    if (empty($name))     $errors['name'] = 'Service Name is required.';
    if (empty($price) || !is_numeric($price)) $errors['price'] = 'Valid Price is required.';
    if (empty($duration) || !is_numeric($duration)) $errors['duration_minutes'] = 'Valid Duration is required.';

    if (empty($errors)) {
        try {
            if ($service_id > 0) {
                // Update
                $stmt = $pdo->prepare("UPDATE services SET name = ?, price = ?, duration_minutes = ? WHERE service_id = ?");
                $stmt->execute([$name, $price, $duration, $service_id]);
                $_SESSION['flash_success'] = 'Service updated successfully.';
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO services (name, price, duration_minutes) VALUES (?, ?, ?)");
                $stmt->execute([$name, $price, $duration]);
                $_SESSION['flash_success'] = 'New service added successfully.';
            }
            header('Location: services.php'); 
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Database error: Could not save service.';
        }
    }
}

// ==========================================
// 2. HANDLE DELETE
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_service'])) {
    $del_id = (int)$_POST['delete_service'];
    try {
        $stmt = $pdo->prepare("DELETE FROM services WHERE service_id = ?");
        $stmt->execute([$del_id]);
        $_SESSION['flash_success'] = 'Service deleted successfully.';
    } catch (PDOException $e) {
        // Catches foreign key constraint (if service has appointments)
        $_SESSION['flash_error'] = 'Cannot delete: This service is linked to existing appointments.';
    }
    header('Location: services.php');
    exit;
}

// ==========================================
// 3. FETCH DATA FOR DISPLAY
// ==========================================

// Check if we are editing
$editService = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE service_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editService = $stmt->fetch();
}

// Fetch all services for the table
$services = $pdo->query("SELECT * FROM services ORDER BY service_id ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - Admin</title>
    <link rel="stylesheet" href="/barber-salon/assets/css/style.css">
    
    <style>
        /* Shared Admin CSS */
        body { background-color: #ecf0f1; font-family: sans-serif; margin: 0; }
        .admin-container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        
        .admin-nav {
            background: #2c3e50; padding: 1rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
            color: white; margin-bottom: 2rem;
        }
        .admin-nav a { color: white; text-decoration: none; margin-left: 1rem; }
        .admin-nav a:hover { color: #e67e22; }

        .page-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;
        }
        .page-header h2 { margin: 0; color: #2c3e50; }
        
        /* Buttons */
        .btn-action {
            background: #e67e22; color: white; padding: 10px 20px;
            text-decoration: none; border-radius: 4px; font-weight: bold; border: none; cursor: pointer;
        }
        .btn-action:hover { background: #d35400; }
        
        .btn-back {
            text-decoration: none; color: #e67e22; font-weight: bold;
            border: 2px solid #e67e22; padding: 8px 16px; border-radius: 4px;
        }
        .btn-back:hover { background: #e67e22; color: white; }

        .btn-sm {
            padding: 6px 12px; border-radius: 4px; font-size: 0.85rem; 
            text-decoration: none; color: white; cursor: pointer; border: none;
        }
        .btn-edit { background: #3498db; }
        .btn-edit:hover { background: #2980b9; }
        .btn-delete { background: #e74c3c; }
        .btn-delete:hover { background: #c0392b; }

        /* Forms */
        .form-card {
            background: white; padding: 2rem; border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem;
        }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 0.5rem; color: #2c3e50;}
        .form-group input {
            width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .error-text { color: #e74c3c; font-size: 0.85rem; margin-top: 5px; display: block; }

        /* Table */
        .data-table {
            width: 100%; border-collapse: collapse; background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden;
        }
        .data-table th, .data-table td {
            padding: 1rem; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle;
        }
        .data-table th { background-color: #2c3e50; color: white; }
        .data-table tr:hover { background-color: #f9f9f9; }

        /* Alerts */
        .alert-success { background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
    </style>
</head>
<body>

    <!-- Admin Top Navigation -->
    <div class="admin-nav">
        <h3>✂️ Admin Panel</h3>
        <div>
            <a href="/barber-salon/admin/dashboard.php">Dashboard</a>
            <a href="/barber-salon/admin/services.php">Services</a>
            <a href="/barber-salon/admin/appointments.php">Appointments</a>
            <a href="/barber-salon/admin/staff.php">Staff</a>
            <a href="/barber-salon/logout.php">Logout</a> 
        </div>
    </div>

    <div class="admin-container">        
        <div class="page-header">
            <h2>Services Management</h2>
            <a href="/barber-salon/admin/dashboard.php" class="btn-back">← Back to Dashboard</a>
        </div>

        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert-error"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
        <?php endif; ?>
        <?php if (!empty($errors['general'])): ?>
            <div class="alert-error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>

        <!-- ADD / EDIT FORM -->
        <div class="form-card">
            <h3 style="margin-top: 0; color: #2c3e50;">
                <?= $editService ? 'Edit Service' : 'Add New Service' ?>
            </h3>
            
            <form method="POST">
                <!-- Hidden ID for updating -->
                <input type="hidden" name="service_id" value="<?= $editService['service_id'] ?? 0 ?>">
                
                <div class="form-group">
                    <label>Service Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($editService['name'] ?? $_POST['name'] ?? '') ?>">
                    <?php if(isset($errors['name'])): ?><span class="error-text"><?= $errors['name'] ?></span><?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Price (RWF)</label>
                    <input type="number" step="5000" name="price" value="<?= htmlspecialchars($editService['price'] ?? $_POST['price'] ?? '') ?>">
                    <?php if(isset($errors['price'])): ?><span class="error-text"><?= $errors['price'] ?></span><?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Duration (Minutes)</label>
                    <input type="number" name="duration_minutes" value="<?= htmlspecialchars($editService['duration_minutes'] ?? $_POST['duration_minutes'] ?? '') ?>">
                    <?php if(isset($errors['duration_minutes'])): ?><span class="error-text"><?= $errors['duration_minutes'] ?></span><?php endif; ?>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 1.5rem;">
                    <button type="submit" name="save_service" value="1" class="btn-action">
                        <?= $editService ? 'Update Service' : 'Add Service' ?>
                    </button>
                    
                    <?php if ($editService): ?>
                        <a href="/barber-salon/admin/services.php" class="btn-sm" style="background: #95a5a6; padding: 10px 20px; font-size: 1rem;">Cancel Edit</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- CURRENT SERVICES TABLE -->
        <h3 style="color: #2c3e50;">Current Services</h3>
        
        <?php if (empty($services)): ?>
            <div class="form-card" style="text-align: center;">
                <p>No services found. Add one above!</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Service Name</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td>#<?= $service['service_id'] ?></td>
                            <td><strong><?= htmlspecialchars($service['name']) ?></strong></td>
                            
                            <!-- CHANGED HERE: Dollar to RWF and removed decimals -->
                            <td>RWF <?= number_format($service['price'], 0) ?></td>
                            
                            <td><?= htmlspecialchars($service['duration_minutes']) ?> mins</td>
                            <td style="display: flex; gap: 8px;">
                                <!-- Edit Button -->
                                <a href="services.php?edit=<?= $service['service_id'] ?>" class="btn-sm btn-edit">Edit</a>
                                
                                <!-- Delete Form -->
                                <form method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                    <button type="submit" name="delete_service" value="<?= $service['service_id'] ?>" class="btn-sm btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

</body>
</html>
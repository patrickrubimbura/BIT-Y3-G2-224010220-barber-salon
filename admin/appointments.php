<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/db.php'; 
require_once __DIR__ . '/../includes/functions.php';

// Security Check: Ensure only logged-in admins can see this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /barber-salon/login.php");
    exit;
}

// UPDATE status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id     = (int)$_POST['appointment_id'];
    $status = $_POST['status'];
    $allowed = ['pending','confirmed','completed','cancelled'];
    if (in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
        $stmt->execute([$status, $id]);
        $_SESSION['flash_success'] = 'Status updated successfully.';
    }
    header('Location: appointments.php'); exit;
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE appointment_id = ?");
    $stmt->execute([(int)$_POST['appointment_id']]);
    $_SESSION['flash_success'] = 'Appointment deleted successfully.';
    header('Location: appointments.php'); exit;
}

// Fetch all appointments
$rows = $pdo->query(
    "SELECT a.*, s.name AS service_name, st.full_name AS staff_name
     FROM appointments a
     JOIN services s ON a.service_id = s.service_id
     JOIN staff st ON a.staff_id = st.staff_id
     ORDER BY a.appointment_time DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - Admin</title>
    <link rel="stylesheet" href="/barber-salon/assets/css/style.css">
    
    <style>
        /* Shared Admin CSS */
        body { background-color: #ecf0f1; font-family: sans-serif; margin: 0; }
        
        .admin-container {
            max-width: 1000px; /* Slightly wider for the appointments table */
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between; 
            align-items: center;            
            margin-bottom: 2rem;
        }

        .page-header h2 {
            margin: 0; 
            color: #2c3e50;
        }

        .admin-nav {
            background: #2c3e50;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            margin-bottom: 2rem;
        }
        .admin-nav a { color: white; text-decoration: none; margin-left: 1rem; }
        .admin-nav a:hover { color: #e67e22; }

        .btn-back {
            text-decoration: none;
            color: #e67e22;
            font-weight: bold;
            border: 2px solid #e67e22;
            padding: 8px 16px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            background-color: #e67e22;
            color: white;
        }

        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .data-table th, .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        .data-table th {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
        }
        
        .data-table tr:hover {
            background-color: #f9f9f9;
        }

        /* Status Badges */
        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: bold;
            text-transform: capitalize;
        }
        .badge-pending { background: #f39c12; color: white; }
        .badge-confirmed { background: #3498db; color: white; }
        .badge-completed { background: #27ae60; color: white; }
        .badge-cancelled { background: #e74c3c; color: white; }

        /* Form Controls inside table */
        select.status-dropdown {
            padding: 6px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            font-weight: bold;
        }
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
            <h2>Appointment Management</h2>
            <a href="/barber-salon/admin/dashboard.php" class="btn-back">← Back to Dashboard</a>
        </div>

        <!-- Flash Message -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert-success">
                <?= $_SESSION['flash_success']; ?>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
 
        
        <div class="card" style="background: white; padding: 2rem; border-radius: 8px;">
            <p>Below is the list of all client appointments.</p>
            
            <br>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client Info</th>
                        <th>Service</th>
                        <th>Staff</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No appointments found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($r['appointment_id']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($r['client_name']) ?></strong><br>
                                    <small style="color: #666;"><?= htmlspecialchars($r['client_phone']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($r['service_name']) ?></td>
                                <td><?= htmlspecialchars($r['staff_name']) ?></td>
                                <td><?= date('M j, Y', strtotime($r['appointment_time'])) ?><br>
                                    <small style="color: #666;"><?= date('g:i A', strtotime($r['appointment_time'])) ?></small>
                                </td>
                                <td>
                                    <!-- Quick Status Update Form -->
                                    <form method="POST" style="margin: 0;">
                                        <input type="hidden" name="appointment_id" value="<?= $r['appointment_id'] ?>">
                                        <input type="hidden" name="update_status" value="1">
                                        <select name="status" class="status-dropdown" onchange="this.form.submit()">
                                            <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
                                                <option value="<?= $s ?>" <?= $r['status']===$s ? 'selected' : '' ?>>
                                                    <?= ucfirst($s) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <!-- Delete Form -->
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this appointment?');" style="margin: 0;">
                                        <input type="hidden" name="appointment_id" value="<?= $r['appointment_id'] ?>">
                                        <button type="submit" name="delete" value="1" class="btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
    </div>

</body>
</html>
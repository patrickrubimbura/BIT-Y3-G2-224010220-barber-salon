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

// Fetch dashboard statistics
try {
    $stats = [
        'appointments' => $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn(),
        'services'     => $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn(),
        'staff'        => $pdo->query("SELECT COUNT(*) FROM staff")->fetchColumn(),
        'users'        => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    ];

    // Fetch the 5 most recent appointments
    $recentAppts = $pdo->query(
        "SELECT a.*, s.name AS service_name 
         FROM appointments a 
         JOIN services s ON a.service_id = s.service_id 
         ORDER BY a.appointment_time DESC LIMIT 5"
    )->fetchAll();

} catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Barber & Beauty</title>
    <link rel="stylesheet" href="/barber-salon/assets/css/style.css">
    
    <style>
        /* Shared Admin CSS */
        body { background-color: #ecf0f1; font-family: sans-serif; margin: 0; }
        
        .admin-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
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

        .page-header {
            display: flex;
            justify-content: space-between; 
            align-items: center;            
            margin-bottom: 2rem;
        }

        .page-header h2 { margin: 0; color: #2c3e50; }

        /* Dashboard Stats Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-align: center;
            border-bottom: 4px solid #e67e22;
        }

        .stat-card h3 { margin: 0 0 0.5rem 0; font-size: 2rem; color: #2c3e50; }
        .stat-card p { margin: 0; color: #7f8c8d; font-weight: bold; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }

        /* Buttons */
        .btn-action {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-action:hover { background: #d35400; }

        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .data-table th, .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .data-table th { background-color: #2c3e50; color: white; font-weight: bold; }
        .data-table tr:hover { background-color: #f9f9f9; }

        /* Status Badges */
        .badge { padding: 5px 10px; border-radius: 12px; font-size: 0.85rem; font-weight: bold; text-transform: capitalize; }
        .badge-pending { background: #f39c12; color: white; }
        .badge-confirmed { background: #3498db; color: white; }
        .badge-completed { background: #27ae60; color: white; }
        .badge-cancelled { background: #e74c3c; color: white; }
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
            <h2>Dashboard Overview</h2>
            <p style="margin: 0;">Welcome, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong></p>
        </div>

        <!-- Statistics Cards -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <h3><?= $stats['appointments'] ?></h3>
                <p>Appointments</p>
            </div>
            <div class="stat-card" style="border-bottom-color: #3498db;">
                <h3><?= $stats['services'] ?></h3>
                <p>Services</p>
            </div>
            <div class="stat-card" style="border-bottom-color: #27ae60;">
                <h3><?= $stats['staff'] ?></h3>
                <p>Staff Members</p>
            </div>
            <div class="stat-card" style="border-bottom-color: #9b59b6;">
                <h3><?= $stats['users'] ?></h3>
                <p>Registered Users</p>
            </div>
        </div>

        <!-- Quick Links -->
        <h3 style="color: #2c3e50; margin-bottom: 1rem;">Quick Management Links</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 3rem;">
            <a href="/barber-salon/admin/appointments.php" class="btn-action">Manage Appointments</a>
            <a href="/barber-salon/admin/services.php" class="btn-action">Manage Services</a>
            <a href="/barber-salon/admin/staff.php" class="btn-action">Manage Staff</a>
        </div>

        <!-- Recent Appointments Table -->
        <h3 style="color: #2c3e50; margin-bottom: 1rem;">Recent Appointments</h3>
        
        <?php if (empty($recentAppts)): ?>
            <div class="stat-card" style="border-bottom-color: #bdc3c7; padding: 2rem;">
                <p>No appointments booked yet.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Phone</th>
                        <th>Service</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentAppts as $appt): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($appt['client_name']) ?></strong></td>
                            <td><?= htmlspecialchars($appt['client_phone']) ?></td>
                            <td><?= htmlspecialchars($appt['service_name']) ?></td>
                            <td><?= date('M j, Y g:i A', strtotime($appt['appointment_time'])) ?></td>
                            <td>
                                <span class="badge badge-<?= $appt['status'] ?>">
                                    <?= htmlspecialchars($appt['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

</body>
</html>
<?php
session_start();
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';

// 1. Security Check: Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /barber-salon/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Fetch ONLY this user's appointments
try {
    $stmt = $pdo->prepare(
        "SELECT a.*, s.name AS service_name, st.full_name AS staff_name
         FROM appointments a
         JOIN services s ON a.service_id = s.service_id
         JOIN staff st ON a.staff_id = st.staff_id
         WHERE a.user_id = ? 
         ORDER BY a.appointment_time DESC"
    );
    $stmt->execute([$user_id]);
    $appointments = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
}
?>

<style>
    .client-container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
    .page-title { color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 10px; margin-bottom: 2rem; }
    
    .appt-card {
        background: #fff; border: 1px solid #eee; border-radius: 8px;
        padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        display: flex; justify-content: space-between; align-items: center;
        border-left: 5px solid #2c3e50;
    }
    .appt-details h4 { margin: 0 0 0.5rem 0; color: #2c3e50; font-size: 1.2rem; }
    .appt-details p { margin: 0.2rem 0; color: #666; font-size: 0.95rem; }
    
    .status-badge {
        padding: 8px 15px; border-radius: 20px; font-size: 0.85rem;
        font-weight: bold; text-transform: uppercase; letter-spacing: 1px;
    }
    .status-pending { background: #f39c12; color: white; }
    .status-confirmed { background: #3498db; color: white; }
    .status-completed { background: #27ae60; color: white; }
    .status-cancelled { background: #e74c3c; color: white; }

    .no-appts { text-align: center; padding: 3rem; background: #f9f9f9; border-radius: 8px; }
</style>

<div class="client-container">
    <h2 class="page-title">My Appointments</h2>

    <?php if (empty($appointments)): ?>
        <div class="no-appts">
            <h3 style="color: #7f8c8d; margin-bottom: 1rem;">No appointments found</h3>
            <p>You haven't booked any appointments yet.</p>
            <a href="/barber-salon/book.php" class="btn-cta" style="margin-top: 1rem; display: inline-block;">Book Now</a>
        </div>
    <?php else: ?>
        <?php foreach ($appointments as $appt): ?>
            <div class="appt-card">
                <div class="appt-details">
                    <h4><?= htmlspecialchars($appt['service_name']) ?></h4>
                    <p><strong>Staff:</strong> <?= htmlspecialchars($appt['staff_name']) ?></p>
                    <p><strong>Date & Time:</strong> <?= date('M j, Y \a\t g:i A', strtotime($appt['appointment_time'])) ?></p>
                    <p><strong>Booked under:</strong> <?= htmlspecialchars($appt['client_name']) ?> (<?= htmlspecialchars($appt['client_phone']) ?>)</p>
                </div>
                <div>
                    <span class="status-badge status-<?= $appt['status'] ?>">
                        <?= htmlspecialchars($appt['status']) ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
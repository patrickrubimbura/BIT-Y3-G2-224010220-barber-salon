<?php
// 1. Start the session so we can check if the user is logged in
session_start();

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Fetch all services
$stmt = $pdo->query("SELECT * FROM services ORDER BY name");
$services = $stmt->fetchAll();

// 2. Determine the correct link based on login status
$isLoggedIn = isset($_SESSION['user_id']);
$bookingLink = $isLoggedIn ? '/barber-salon/book.php' : '/barber-salon/login.php';
?>

<h2>Our Services</h2>
<table class="data-table">
    <thead>
        <tr>
            <th>Service</th>
            <th>Price</th>
            <th>Duration</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($services as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td>RWF <?= number_format($s['price']) ?></td>
            <td><?= $s['duration_minutes'] ?> min</td>
            <td>
                <!-- 3. Use the dynamic link. We also pass the service_id so if they are logged in, it pre-selects the service -->
                <a class="btn-sm" href="<?= $bookingLink ?>?service_id=<?= $s['service_id'] ?>">
                    Book
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
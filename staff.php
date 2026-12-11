<?php
session_start();
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/flash.php';

// Fetch all staff members from the database
try {
    $stmt = $pdo->query("SELECT * FROM staff ORDER BY full_name ASC");
    $staffMembers = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
}

display_flash();
?>

<style>
    /* Grid Layout */
    .staff-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    /* Card Styling */
    .staff-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 2rem 1.5rem;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .staff-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    /* Photo Styling */
    .staff-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 1rem auto;
        border: 4px solid #f0f0f0;
        display: block;
    }

    /* Placeholder if no photo exists */
    .staff-photo-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #e67e22;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        margin: 0 auto 1rem auto;
        border: 4px solid #f0f0f0;
    }

    .staff-card h4 {
        margin: 0 0 0.5rem 0;
        color: #2c3e50;
        font-size: 1.25rem;
    }

    .staff-card .spec {
        color: #e67e22;
        font-weight: bold;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
    }

    .staff-card .phone {
        margin: 0 0 1.5rem 0;
        color: #7f8c8d;
    }

    .btn-book-staff {
        display: inline-block;
        background: #2c3e50;
        color: white;
        padding: 10px 20px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
        width: 100%;
        box-sizing: border-box;
    }

    .btn-book-staff:hover {
        background: #e67e22;
    }
</style>

<h2>Meet Our Staff</h2>
<p>Our team of professionals is here to make you look and feel your best.</p>

<?php if (empty($staffMembers)): ?>
    <p>No staff members have been added yet. Please check back later.</p>
<?php else: ?>
    <div class="staff-grid">
        <?php foreach ($staffMembers as $st): ?>
            <div class="staff-card">
                
                <!-- Show Photo if exists, otherwise show Initials -->
                <?php if (!empty($st['image']) && file_exists(__DIR__ . '/assets/staff/' . $st['image'])): ?>
                    <img src="/barber-salon/assets/staff/<?= htmlspecialchars($st['image']) ?>" alt="<?= htmlspecialchars($st['full_name']) ?>" class="staff-photo">
                <?php else: ?>
                    <!-- Fallback placeholder using the first letter of their name -->
                    <div class="staff-photo-placeholder">
                        <?= strtoupper(substr($st['full_name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>

                <h4><?= htmlspecialchars($st['full_name']) ?></h4>
                <div class="spec"><?= htmlspecialchars($st['specialization']) ?></div>
                <p class="phone">📞 <?= htmlspecialchars($st['phone']) ?></p>
                
                <a href="/barber-salon/book.php?staff_id=<?= $st['staff_id'] ?>" class="btn-book-staff">
                    Book with <?= explode(' ', trim($st['full_name']))[0] ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
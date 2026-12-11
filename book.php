<?php

session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/db.php';

// Load custom functions if they exist
if (file_exists(__DIR__ . '/includes/functions.php')) require_once __DIR__ . '/includes/functions.php';
if (file_exists(__DIR__ . '/includes/flash.php')) require_once __DIR__ . '/includes/flash.php';

// SECURITY CHECK: If not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_error'] = "You must be logged in to book an appointment.";
    header("Location: /barber-salon/login.php");
    exit;
}

$errors = [];
$user_id = $_SESSION['user_id']; // Grab the logged-in user's ID

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitize and grab inputs
    $client_name  = function_exists('sanitize') ? sanitize($_POST['client_name'] ?? '') : trim($_POST['client_name'] ?? '');
    $client_phone = function_exists('sanitize') ? sanitize($_POST['client_phone'] ?? '') : trim($_POST['client_phone'] ?? '');
    $service_id   = (int)($_POST['service_id'] ?? 0);
    $staff_id     = (int)($_POST['staff_id'] ?? 0);
    $appointment_time = $_POST['appointment_time'] ?? '';

    // 2. Check for required fields
    if (empty($client_name)) $errors['client_name'] = 'Client name is required.';
    if (empty($client_phone)) $errors['client_phone'] = 'Phone is required.';
    if (empty($service_id)) $errors['service_id'] = 'Please select a service.';
    if (empty($staff_id)) $errors['staff_id'] = 'Please select a staff member.';
    if (empty($appointment_time)) $errors['appointment_time'] = 'Date & Time is required.';

    // 3. Server-side integrity checks
    if (empty($errors)) {
        $okSvc = $pdo->prepare("SELECT 1 FROM services WHERE service_id = ?");
        $okSvc->execute([$service_id]);
        if (!$okSvc->fetchColumn()) $errors['service_id'] = 'Invalid service selected.';

        $okStf = $pdo->prepare("SELECT 1 FROM staff WHERE staff_id = ?");
        $okStf->execute([$staff_id]);
        if (!$okStf->fetchColumn()) $errors['staff_id'] = 'Invalid staff member selected.';
    }

    // 4. Insert into database if no errors
    if (empty($errors)) {
        try {
            // NOTICE: We are now inserting user_id into the database
            $stmt = $pdo->prepare(
                "INSERT INTO appointments
                 (user_id, client_name, client_phone, service_id, staff_id, appointment_time, status)
                 VALUES (?, ?, ?, ?, ?, ?, 'pending')"
            );
            $stmt->execute([$user_id, $client_name, $client_phone, $service_id, $staff_id, $appointment_time]);
            
            if (function_exists('set_flash')) {
                set_flash('success', 'Appointment booked successfully! We will confirm shortly.');
            } else {
                $_SESSION['flash_success'] = 'Appointment booked successfully! We will confirm shortly.';
            }
            
            header('Location: /barber-salon/my-appointments.php'); // Redirect to their appointments list
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Database error: Could not save appointment. Please try again.';
        }
    }
}

// 5. Fetch data for the form
$services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll();
$staff    = $pdo->query("SELECT * FROM staff ORDER BY full_name")->fetchAll();

// Preselect logic (if coming from services.php or staff.php)
$preselect_service = (int)($_GET['service_id'] ?? 0);
$preselect_staff   = (int)($_GET['staff_id'] ?? 0);

// Display flash messages
if (function_exists('display_flash')) {
    display_flash();
} elseif (isset($_SESSION['flash_success'])) {
    echo "<div class='flash flash-success' style='background:#d4edda; color:#155724; padding:1rem; border-radius:4px; margin-bottom:1rem;'>{$_SESSION['flash_success']}</div>";
    unset($_SESSION['flash_success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Appointment</title>
    <link rel="stylesheet" href="/barber-salon/assets/css/style.css">
    
    <style>
        /* Styles specifically for the Radio Buttons */
        .service-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .service-label {
            display: flex; 
            align-items: center; 
            padding: 15px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            cursor: pointer; 
            background: #fff; 
            transition: all 0.2s ease;
        }
        
        /* When the radio button is checked, style the parent label */
        .service-label:has(input:checked) {
            border-color: #e67e22;
            background-color: #fff9f5;
            box-shadow: 0 2px 8px rgba(230, 126, 34, 0.2);
        }

        .radio-input {
            margin-right: 15px; 
            transform: scale(1.5);
            accent-color: #e67e22;
            cursor: pointer;
        }

        /* Summary Box */
        .summary-box {
            background: #f9f9f9; 
            padding: 20px; 
            border-radius: 8px; 
            border-left: 5px solid #e67e22; 
            margin-bottom: 20px;
            display: none; /* Hidden until a service is selected */
        }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; color: #2c3e50; }
        .form-control { width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="container" style="max-width: 800px; margin: 2rem auto; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    
    <h2 style="color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 10px;">Book an Appointment</h2>

    <?php if (!empty($errors['general'])): ?>
        <div class="flash flash-error" style="background:#f8d7da; color:#721c24; padding:1rem; border-radius:4px; margin-bottom:1rem;">
            <?= htmlspecialchars($errors['general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" id="bookingForm">
        
        <!-- Client Info -->
        <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="client_name" class="form-control" value="<?= htmlspecialchars($_POST['client_name'] ?? '') ?>">
            <?php if(isset($errors['client_name'])): ?><span style="color:red; font-size:0.85rem;"><?= $errors['client_name'] ?></span><?php endif; ?>
        </div>
        
        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="client_phone" class="form-control" value="<?= htmlspecialchars($_POST['client_phone'] ?? '') ?>">
            <?php if(isset($errors['client_phone'])): ?><span style="color:red; font-size:0.85rem;"><?= $errors['client_phone'] ?></span><?php endif; ?>
        </div>
        
        <!-- RADIO BUTTONS FOR SERVICES -->
        <div class="form-group">
            <label>Select a Service</label>
            <div class="service-options">
                <?php foreach ($services as $s): ?>
                    <label class="service-label">
                        <input 
                            type="radio" 
                            name="service_id" 
                            value="<?= $s['service_id'] ?>" 
                            class="radio-input"
                            data-price="<?= $s['price'] ?>" 
                            data-duration="<?= $s['duration_minutes'] ?>"
                            onchange="updateServiceDetails(this)"
                            <?= ($preselect_service == $s['service_id'] || (int)($_POST['service_id']??0) == $s['service_id']) ? 'checked' : '' ?>
                            required
                        >
                        <div style="flex-grow: 1;">
                            <strong style="display: block; font-size: 1.1rem; color: #2c3e50;"><?= htmlspecialchars($s['name']) ?></strong>
                            <span style="color: #666; font-size: 0.9rem;">Duration: <?= htmlspecialchars($s['duration_minutes']) ?> mins</span>
                        </div>
                        <div style="font-weight: bold; color: #e67e22; font-size: 1.2rem;">
                            RWF <?= number_format($s['price'], 0) ?>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if(isset($errors['service_id'])): ?><span style="color:red; font-size:0.85rem;"><?= $errors['service_id'] ?></span><?php endif; ?>
        </div>

        <!-- AUTO-FILL SUMMARY BOX -->
        <div class="summary-box" id="summaryBox">
            <h4 style="margin-top: 0; color: #2c3e50;">Booking Summary</h4>
            <p style="margin: 5px 0;"><strong>Service:</strong> <span id="summaryName" style="color: #666;"></span></p>
            <p style="margin: 5px 0;"><strong>Price:</strong> <span id="summaryPrice" style="color: #e67e22; font-weight: bold; font-size: 1.2rem;"></span></p>
        </div>
        
        <!-- Staff Dropdown -->
        <div class="form-group">
            <label>Choose Staff Member</label>
            <select name="staff_id" class="form-control">
                <option value="">-- select --</option>
                <?php foreach ($staff as $st): ?>
                    <option value="<?= $st['staff_id'] ?>" <?= ($preselect_staff == $st['staff_id'] || (int)($_POST['staff_id']??0) == $st['staff_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($st['full_name']) ?> (<?= htmlspecialchars($st['specialization']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if(isset($errors['staff_id'])): ?><span style="color:red; font-size:0.85rem;"><?= $errors['staff_id'] ?></span><?php endif; ?>
        </div>
        
        <!-- Date & Time -->
        <div class="form-group">
            <label>Date & Time</label>
            <input type="datetime-local" name="appointment_time" class="form-control" value="<?= htmlspecialchars($_POST['appointment_time'] ?? '') ?>">
            <?php if(isset($errors['appointment_time'])): ?><span style="color:red; font-size:0.85rem;"><?= $errors['appointment_time'] ?></span><?php endif; ?>
        </div>
        
        <button type="submit" style="background: #e67e22; color: white; padding: 15px 30px; border: none; border-radius: 4px; font-size: 1.1rem; font-weight: bold; cursor: pointer; width: 100%;">
            Book Appointment Now
        </button>
    </form>
</div>

<!-- JAVASCRIPT TO UPDATE PRICE INSTANTLY -->
<script>
function updateServiceDetails(radioBtn) {
    // 1. Get data from the clicked radio button
    const price = radioBtn.getAttribute('data-price');
    
    // 2. Find the service name from the <strong> tag inside the same label
    const serviceName = radioBtn.closest('label').querySelector('strong').innerText;

    // 3. Update the Summary Box
    document.getElementById('summaryName').innerText = serviceName;
    document.getElementById('summaryPrice').innerText = 'RWF ' + parseFloat(price).toLocaleString();
    
    // 4. Show the Summary Box
    document.getElementById('summaryBox').style.display = 'block';
}

// Trigger the function on page load if a service was already selected (e.g. after a validation error)
document.addEventListener("DOMContentLoaded", function() {
    const checkedRadio = document.querySelector('input[name="service_id"]:checked');
    if (checkedRadio) {
        updateServiceDetails(checkedRadio);
    }
});
</script>

</body>
</html>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
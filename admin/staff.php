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

// 1. HANDLE ADD OR UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_staff'])) {
    $staff_id  = (int)($_POST['staff_id'] ?? 0);
    $full_name = trim($_POST['full_name'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $spec      = trim($_POST['specialization'] ?? '');
    $imageName = $_POST['existing_image'] ?? ''; // Keep old image if no new one is uploaded

    // Validation
    if (empty($full_name)) $errors['full_name'] = 'Full Name is required.';
    if (empty($phone))     $errors['phone'] = 'Phone Number is required.';
    if (empty($spec))      $errors['specialization'] = 'Specialization is required.';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Allow certain file formats
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            // Create a unique name to prevent overwriting
            $newFileName = uniqid('staff_', true) . '.' . $fileExtension;
            $uploadFileDir = __DIR__ . '/../assets/staff/';
            
            // Create folder if it doesn't exist
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0777, true);
            }
            
            $dest_path = $uploadFileDir . $newFileName;
            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $imageName = $newFileName; // Save new name to DB
            } else {
                $errors['general'] = 'Error moving the uploaded file.';
            }
        } else {
            $errors['image'] = 'Invalid file type. Only JPG, JPEG, PNG, and WEBP are allowed.';
        }
    }

    if (empty($errors)) {
        try {
            if ($staff_id > 0) {
                // Update
                $stmt = $pdo->prepare("UPDATE staff SET full_name = ?, phone = ?, specialization = ?, image = ? WHERE staff_id = ?");
                $stmt->execute([$full_name, $phone, $spec, $imageName, $staff_id]);
                $_SESSION['flash_success'] = 'Staff member updated successfully.';
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO staff (full_name, phone, specialization, image) VALUES (?, ?, ?, ?)");
                $stmt->execute([$full_name, $phone, $spec, $imageName]);
                $_SESSION['flash_success'] = 'New staff member added successfully.';
            }
            header('Location: staff.php'); 
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Database error: Could not save staff member.';
        }
    }
}

// 2. HANDLE DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_staff'])) {
    $del_id = (int)$_POST['delete_staff'];
    try {
        // Optional: Delete image file from folder before deleting DB record
        $stmt = $pdo->prepare("SELECT image FROM staff WHERE staff_id = ?");
        $stmt->execute([$del_id]);
        $staffImg = $stmt->fetchColumn();
        if ($staffImg && file_exists(__DIR__ . '/../assets/staff/' . $staffImg)) {
            unlink(__DIR__ . '/../assets/staff/' . $staffImg);
        }

        $stmt = $pdo->prepare("DELETE FROM staff WHERE staff_id = ?");
        $stmt->execute([$del_id]);
        $_SESSION['flash_success'] = 'Staff member deleted successfully.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'Cannot delete: This staff member has existing appointments.';
    }
    header('Location: staff.php');
    exit;
}

// 3. FETCH DATA
$editStaff = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM staff WHERE staff_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editStaff = $stmt->fetch();
}

$staffMembers = $pdo->query("SELECT * FROM staff ORDER BY full_name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Staff - Admin</title>
    <style>
        body { background-color: #ecf0f1; font-family: sans-serif; margin: 0; }
        .admin-container { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        .admin-nav { background: #2c3e50; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; color: white; margin-bottom: 2rem; }
        .admin-nav a { color: white; text-decoration: none; margin-left: 1rem; }
        .admin-nav a:hover { color: #e67e22; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-header h2 { margin: 0; color: #2c3e50; }
        .btn-action { background: #e67e22; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; border: none; cursor: pointer; }
        .btn-back { text-decoration: none; color: #e67e22; font-weight: bold; border: 2px solid #e67e22; padding: 8px 16px; border-radius: 4px; }
        .btn-sm { padding: 6px 12px; border-radius: 4px; font-size: 0.85rem; text-decoration: none; color: white; cursor: pointer; border: none; }
        .btn-edit { background: #3498db; }
        .btn-delete { background: #e74c3c; }
        .form-card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 0.5rem; color: #2c3e50;}
        .form-group input { width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .error-text { color: #e74c3c; font-size: 0.85rem; margin-top: 5px; display: block; }
        .data-table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        .data-table th, .data-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
        .data-table th { background-color: #2c3e50; color: white; }
        .alert-success { background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .avatar { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
    </style>
</head>
<body>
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
            <h2>Manage Staff</h2>
            <a href="/barber-salon/admin/dashboard.php" class="btn-back">← Back to Dashboard</a>
        </div>

        <?php if (isset($_SESSION['flash_success'])): ?><div class="alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div><?php endif; ?>
        <?php if (isset($_SESSION['flash_error'])): ?><div class="alert-error"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div><?php endif; ?>
        <?php if (!empty($errors['general'])): ?><div class="alert-error"><?= htmlspecialchars($errors['general']) ?></div><?php endif; ?>

        <!-- ADD / EDIT FORM -->
        <div class="form-card">
            <h3 style="margin-top: 0; color: #2c3e50;"><?= $editStaff ? 'Edit Staff Member' : 'Add New Staff Member' ?></h3>
            
            <!-- Notice the enctype="multipart/form-data" which is REQUIRED for file uploads -->
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="staff_id" value="<?= $editStaff['staff_id'] ?? 0 ?>">
                <input type="hidden" name="existing_image" value="<?= $editStaff['image'] ?? '' ?>">
                
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($editStaff['full_name'] ?? $_POST['full_name'] ?? '') ?>">
                    <?php if(isset($errors['full_name'])): ?><span class="error-text"><?= $errors['full_name'] ?></span><?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($editStaff['phone'] ?? $_POST['phone'] ?? '') ?>">
                    <?php if(isset($errors['phone'])): ?><span class="error-text"><?= $errors['phone'] ?></span><?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Specialization</label>
                    <input type="text" name="specialization" value="<?= htmlspecialchars($editStaff['specialization'] ?? $_POST['specialization'] ?? '') ?>">
                    <?php if(isset($errors['specialization'])): ?><span class="error-text"><?= $errors['specialization'] ?></span><?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Profile Photo (Optional)</label>
                    <input type="file" name="image" accept="image/*">
                    <?php if(isset($errors['image'])): ?><span class="error-text"><?= $errors['image'] ?></span><?php endif; ?>
                    <?php if (!empty($editStaff['image'])): ?>
                        <p style="font-size:0.85rem; color:#666; margin-top:5px;">Current Photo: <img src="/barber-salon/assets/staff/<?= $editStaff['image'] ?>" class="avatar"></p>
                    <?php endif; ?>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 1.5rem;">
                    <button type="submit" name="save_staff" value="1" class="btn-action"><?= $editStaff ? 'Update Staff' : 'Add Staff' ?></button>
                    <?php if ($editStaff): ?><a href="staff.php" class="btn-sm" style="background: #95a5a6; padding: 10px 20px; font-size: 1rem;">Cancel Edit</a><?php endif; ?>
                </div>
            </form>
        </div>

        <!-- CURRENT STAFF TABLE -->
        <h3 style="color: #2c3e50;">Current Staff Members</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Specialization</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staffMembers as $st): ?>
                    <tr>
                        <td>
                            <?php if (!empty($st['image']) && file_exists(__DIR__ . '/../assets/staff/' . $st['image'])): ?>
                                <img src="/barber-salon/assets/staff/<?= htmlspecialchars($st['image']) ?>" class="avatar" alt="Photo">
                            <?php else: ?>
                                <div class="avatar" style="background:#ddd; display:flex; align-items:center; justify-content:center; color:#888;">N/A</div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($st['full_name']) ?></strong></td>
                        <td><?= htmlspecialchars($st['phone']) ?></td>
                        <td><?= htmlspecialchars($st['specialization']) ?></td>
                        <td style="display: flex; gap: 8px;">
                            <a href="staff.php?edit=<?= $st['staff_id'] ?>" class="btn-sm btn-edit">Edit</a>
                            <form method="POST" style="margin: 0;" onsubmit="return confirm('Delete this staff member?');">
                                <button type="submit" name="delete_staff" value="<?= $st['staff_id'] ?>" class="btn-sm btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
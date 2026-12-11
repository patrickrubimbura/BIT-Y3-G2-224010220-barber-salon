<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/flash.php';

// If the user is already logged in, redirect them away from the login page
if (!empty($_SESSION['user_id'])) {
    header('Location: /barber-salon/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Fetch the user by email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verify the password against the stored hash
        if ($user && password_verify($password, $user['password_hash'])) {
            // Password is correct, set up the session
            $_SESSION['user_id']  = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            
            set_flash('success', 'Welcome back, ' . htmlspecialchars($user['username']) . '!');
            
            // Redirect admin/staff to dashboard, clients to home
            if (in_array($user['role'], ['admin', 'staff'])) {
                header('Location: /barber-salon/admin/dashboard.php');
            } else {
                header('Location: /barber-salon/index.php');
            }
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

display_flash();
?>
<h2>Login</h2>
<?php if ($error): ?>
    <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="form">
    <label>Email Address
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    </label>
    <label>Password
        <input type="password" name="password" required>
    </label>
    <button class="btn" type="submit">Login</button>
</form>

<p style="margin-top: 1rem;">Don't have an account? <a href="/barber-salon/register.php">Register here</a>.</p>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
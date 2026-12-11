<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/flash.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    $errors = validate_required(
        ['username' => 'Username', 'email' => 'Email', 'password' => 'Password'],
        compact('username', 'email', 'password')
    );

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format.';
    }
    if (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, email, password_hash, role)
                 VALUES (?, ?, ?, 'client')"
            );
            $stmt->execute([$username, $email, $hash]);
            set_flash('success', 'Registration successful! Please log in.');
            header('Location: /barber-salon/login.php');
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Username or email already exists.';
        }
    }
}
display_flash();
?>
<h2>Create Account</h2>
<?php if (!empty($errors['general'])): ?>
    <div class="flash flash-error"><?= htmlspecialchars($errors['general']) ?></div>
<?php endif; ?>
<form method="POST" class="form" novalidate>
    <label>Username
        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        <span class="error"><?= $errors['username'] ?? '' ?></span>
    </label>
    <label>Email
        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <span class="error"><?= $errors['email'] ?? '' ?></span>
    </label>
    <label>Password
        <input type="password" name="password">
        <span class="error"><?= $errors['password'] ?? '' ?></span>
    </label>
    <button class="btn" type="submit">Register</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
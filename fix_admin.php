<?php
require_once __DIR__ . '/config/db.php';

$email = 'admin@salon.com';
$new_password = 'admin123';

// 1. Generate the hash
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);
echo "Generated Hash: " . $new_hash . "<br>";
echo "Hash Length: " . strlen($new_hash) . " characters (should be 60)<br><br>";

// 2. Update the database
$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
$result = $stmt->execute([$new_hash, $email]);

if ($result && $stmt->rowCount() > 0) {
    echo "✅ Success! Password for <b>$email</b> has been updated to <b>$new_password</b>.<br>";
    echo "<a href='login.php'>Click here to login</a>";
} else {
    echo "❌ Failed to update. Does the user <b>$email</b> exist?<br>";
}
?>
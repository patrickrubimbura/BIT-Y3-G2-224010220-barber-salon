<?php
// Server-side validation helpers
function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}
function validate_required(array $fields, array $data): array {
    $errors = [];
    foreach ($fields as $field => $label) {
        if (empty($data[$field])) {
            $errors[$field] = "{$label} is required.";
        }
    }
    return $errors;
}
function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        set_flash('error', 'Please log in first.');
        header('Location: /barber-salon/login.php');
        exit;
    }
}
function require_staff(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['staff', 'admin'])) {
        set_flash('error', 'Access denied. Please log in as staff.');
        header('Location: /barber-salon/login.php');
        exit;
    }
}
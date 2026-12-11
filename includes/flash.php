<?php
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function display_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="flash flash-' . htmlspecialchars($f['type']) . '">'
           . htmlspecialchars($f['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}
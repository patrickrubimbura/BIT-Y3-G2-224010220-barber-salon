<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber & Beauty Salon</title>
    <link rel="stylesheet" href="/barber-salon/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <h1>Barber & Beauty Salon</h1>
<nav class="navbar">
    <!-- Everyone sees Home -->
    <a href="index.php">Home</a>

    <?php 
    // Check if a user is logged in
    if (isset($_SESSION['user_id'])): 
        
        // Show ONLY these links if the user is an Administrator
        if ($_SESSION['role'] === 'admin'): 
    ?>
    <a href="/barber-salon/admin/dashboard.php">Admin Dashboard</a>
    <?php 
        // Show these links for Clients and Staff
        else: 
        ?>
            <a href="services.php">Services</a>
            <a href="staff.php">Our Staff</a>
            <a href="book.php">Book</a>
            <a href="my-appointments.php">My Appointments</a>
            
            <?php 
            // Optional: Staff specific link
            if ($_SESSION['role'] === 'staff'): 
            ?>
                <a href="staff-schedule.php">Staff Schedule</a>
            <?php endif; ?>

        <?php endif; ?>

        <!-- Everyone logged in sees Logout (with their role name) -->
        <a href="logout.php">Logout (<?= ucfirst($_SESSION['role']) ?>)</a>

    <?php 
    // Show these links if the user is NOT logged in (Guest)
    else: 
    ?>
        <a href="services.php">Services</a>
        <a href="staff.php">Our Staff</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
</nav>
</header>
<main class="container">
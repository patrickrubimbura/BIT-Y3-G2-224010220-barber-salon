<?php
// 1. Start the session at the very top
session_start();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/flash.php';

// 2. Determine the destination link
$bookLink = isset($_SESSION['user_id']) ? '/barber-salon/book.php' : '/barber-salon/login.php';

display_flash();
?>

<style>
    /* Button Styling */
    .btn-cta {
        display: inline-block;
        background-color: #e67e22; 
        color: #ffffff !important;
        font-size: 1.2rem;
        font-weight: bold;
        text-decoration: none !important;
        padding: 15px 40px;
        border: 2px solid #e67e22;
        border-radius: 6px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-top: 1rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .btn-cta:hover {
        background-color: #d35400;
        border-color: #d35400;
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(211, 84, 0, 0.3);
    }

    .hero {
        text-align: center;
        padding: 4rem 1rem;
        background: #543d0a;
        border-radius: 8px;
        margin-bottom: 3rem;
    }

    /* --- Features Section Styling --- */
    .features-section {
        margin-bottom: 4rem;
        text-align: center;
    }

    .features-section h3 {
        color: #2c3e50;
        font-size: 2rem;
        margin-bottom: 2rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        text-align: left;
    }

    .feature-card {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        transition: transform 0.2s ease;
        overflow: hidden; /* Keeps the image inside the rounded corners */
        display: flex;
        flex-direction: column;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    /* NEW: Image Styling */
    .feature-card img {
        width: 100%;
        height: 200px;
        object-fit: cover; /* Ensures the image fills the space without squishing */
        border-bottom: 3px solid #e67e22; /* Orange accent line under image */
    }

    .feature-content {
        padding: 20px;
        flex-grow: 1;
    }

    .feature-card h4 {
        margin-top: 0;
        margin-bottom: 10px;
        color: #2c3e50;
        font-size: 1.2rem;
    }

    .feature-card p {
        margin: 0;
        color: #555;
        line-height: 1.6;
        font-size: 0.95rem;
    }
</style>

<section class="hero">
    <h2>Look Sharp. Feel Great.</h2>
    <p>Book your grooming and beauty services today.</p>
    
    <form onsubmit="window.location.href='<?= $bookLink ?>'; return false;" style="margin: 0;">
        <button type="submit" class="btn-cta">Book Now</button>
    </form>
</section>

<section class="features-section">
    <h3>Why Choose Barber & Beauty Salon?</h3>
    
    <div class="features-grid">
        
        <!-- Feature 1 -->
        <div class="feature-card">
            <img src="/barber-salon/assets/images/expert.jpg" alt="Expert Professionals">
            <div class="feature-content">
                <h4>Expert Professionals</h4>
                <p>Our team consists of highly trained barbers and beauticians with years of experience. We stay updated on the latest trends and techniques to ensure you get the best look.</p>
            </div>
        </div>

        <!-- Feature 2 -->
        <div class="feature-card">
            <img src="/barber-salon/assets/images/booking.jpg" alt="Easy Online Booking">
            <div class="feature-content">
                <h4>Easy Online Booking</h4>
                <p>No more waiting on hold. Our system allows you to view available services, select your preferred staff member, and book your appointment in under 60 seconds.</p>
            </div>
        </div>

        <!-- Feature 3 -->
        <div class="feature-card">
            <img src="/barber-salon/assets/images/products.jpg" alt="Premium Products">
            <div class="feature-content">
                <h4>Premium Products</h4>
                <p>We only use top-tier grooming and beauty products. From organic shampoos to high-quality styling gels, we ensure your hair and skin are treated with the best.</p>
            </div>
        </div>

        <!-- Feature 4 -->
        <div class="feature-card">
            <img src="/barber-salon/assets/images/relaxing.jpg" alt="Relaxing Environment">
            <div class="feature-content">
                <h4>Relaxing Environment</h4>
                <p>Step into a friendly, clean, and relaxing atmosphere. Enjoy complimentary beverages while you unwind and let our professionals take care of you.</p>
            </div>
        </div>

        <!-- Feature 5 -->
        <div class="feature-card">
            <img src="/barber-salon/assets/images/ontime.jpg" alt="On-Time Service">
            <div class="feature-content">
                <h4>On-Time Service</h4>
                <p>We value your time. Our appointment scheduling system is designed to minimize wait times, so you can get in, get your service, and get back to your day.</p>
            </div>
        </div>

        <!-- Feature 6 -->
        <div class="feature-card">
            <img src="/barber-salon/assets/images/pricing.jpg" alt="Transparent Pricing">
            <div class="feature-content">
                <h4>Transparent Pricing</h4>
                <p>No hidden fees. You know exactly what you are paying for before you book. We offer competitive prices for premium services.</p>
            </div>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</main>

<footer class="site-footer">
    <div class="footer-container">
        
        <!-- Column 1: Brand & About -->
        <div class="footer-col">
            <h3 class="footer-brand">Barber & Beauty Salon</h3>
            <p class="footer-desc">
                Your premier destination for expert grooming and beauty services. 
                Walk in as a guest, leave feeling like a masterpiece.
            </p>
        </div>

        <!-- Column 2: Contact Info -->
        <div class="footer-col">
            <h3 class="footer-heading">Contact Us</h3>
            <ul class="footer-contact-list">
                <li>
                    <span class="icon">Location: </span>
                    <span>123 CHIC, Kigali, Rwanda</span>
                </li>
                <li>
                    <span class="icon">Contacts: </span>
                    <a href="tel:+250788123456">+250 788 123 456</a>
                </li>
                <li>
                    <span class="icon">Email: </span>
                    <a href="mailto:hello@barberbeauty.com">hello@barberbeauty.com</a>
                </li>
            </ul>
        </div>

        <!-- Column 3: Opening Hours -->
        <div class="footer-col">
            <h3 class="footer-heading">Opening Hours</h3>
            <ul class="footer-hours-list">
                <li><span>Mon - Fri:</span> <span>9:00 AM - 7:00 PM</span></li>
                <li><span>Saturday:</span> <span>10:00 AM - 5:00 PM</span></li>
                <li><span>Sunday:</span> <span>Closed</span></li>
            </ul>
        </div>

    </div>

    <!-- Bottom Copyright Bar -->
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Barber & Beauty Salon.</p>
    </div>
</footer>

<!-- FOOTER STYLES -->
<style>
    /* Main Footer Container */
    .site-footer {
        background-color: #2c3e50; /* Dark blue matching your admin theme */
        color: #ecf0f1;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin-top: 4rem;
        border-top: 5px solid #e67e22; /* Orange accent line */
    }

    /* 3-Column Grid Layout */
    .footer-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 3rem 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        text-align: center; /* Centers the text */
    }

    /* Typography */
    .footer-brand {
        color: #e67e22;
        margin-top: 0;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .footer-desc {
        color: #bdc3c7;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    .footer-heading {
        color: #ffffff;
        font-size: 1.2rem;
        margin-top: 0;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Lists (Contact & Hours) */
    .footer-contact-list,
    .footer-hours-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-contact-list li {
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #bdc3c7;
    }

    .footer-contact-list a {
        color: #bdc3c7;
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-contact-list a:hover {
        color: #e67e22;
    }

    .footer-hours-list li {
        margin-bottom: 0.8rem;
        display: flex;
        justify-content: space-between; /* Pushes day to left, time to right */
        color: #bdc3c7;
        font-size: 0.95rem;
    }

    /* Bottom Copyright Bar */
    .footer-bottom {
        background-color: #1a252f; /* Slightly darker blue */
        text-align: center;
        padding: 1.5rem;
        font-size: 0.9rem;
        color: #7f8c8d;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .footer-bottom p {
        margin: 0;
    }

    /* Mobile adjustment for hours list */
    @media (max-width: 500px) {
        .footer-hours-list li {
            justify-content: center;
            gap: 10px;
        }
    }
</style>

<script src="/barber-salon/assets/js/main.js"></script>
</body>
</html>
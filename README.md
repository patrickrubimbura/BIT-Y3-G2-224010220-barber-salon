# ✂️ Online Barber & Beauty Salon System

A full-stack web application built with PHP and MySQL that allows clients to book beauty and grooming services online. The system includes a secure client portal for booking and viewing appointments, as well as a comprehensive Admin Dashboard for managing services, staff, and client bookings.

## ✨ Features

### 👤 Client Features
*   **User Authentication:** Secure registration and login system.
*   **Browse Services:** View a list of available services with transparent pricing (RWF) and durations.
*   **Easy Booking:** Interactive booking page with radio buttons that automatically calculate and display the total price and available date before confirming.
*   **My Appointments:** A personalized dashboard where clients can track the status of their upcoming and past appointments.

### 🛡️ Admin Features
*   **Admin Dashboard:** High-level overview showing total members, total services, total staff, and recent bookings.
*   **Manage Services:** Add, edit, or delete services (Name, Price, Duration).
*   **Manage Staff:** Add, edit, or delete staff members, including uploading profile photos.
*   **Manage Appointments:** View all client bookings, update their status (Pending, Confirmed, Completed, Cancelled), or delete them.

## 🛠️ Tech Stack

*   **Backend:** PHP (PDO for secure database interactions)
*   **Database:** MySQL
*   **Frontend:** HTML5, CSS3 (Custom, responsive design), Vanilla JavaScript (for dynamic price calculations)

## 🚀 Prerequisites

Before you begin, ensure you have the following installed:
*   [XAMPP](https://www.apachefriends.org/index.html) (or WAMP/MAMP)
*   A web browser (Chrome, Firefox, Edge, etc.)

## ⚙️ Installation & Setup

1.  **Clone or Download the Project:**
    Place the `barber-salon` folder inside your XAMPP `htdocs` directory.
    *   Path: `C:\xampp\htdocs\barber-salon`

2.  **Start the Server:**
    Open your XAMPP Control Panel and start both **Apache** and **MySQL**.

3.  **Set Up the Database:**
    *   Go to [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
    *   Click on the **SQL** tab at the top.
    *   Copy and paste the SQL code below, then click **Go**:

```sql
CREATE DATABASE IF NOT EXISTS salon_db;
USE salon_db;

-- Entity: users
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'client') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Entity: services
CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    duration_minutes INT NOT NULL
);

-- Entity: staff
CREATE TABLE staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    specialization VARCHAR(100),
    image VARCHAR(255) DEFAULT NULL
);

-- Entity: appointments
CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    client_name VARCHAR(100) NOT NULL,
    client_phone VARCHAR(20) NOT NULL,
    service_id INT,
    staff_id INT,
    appointment_time DATETIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE SET NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL
);

-- Default Users (Password for all is: password123)
INSERT INTO users (username, email, password_hash, role) VALUES 
('Admin', 'admin@salon.com', '$2y$10$e0NRz7Vq1c9hQ9m4b7c8W.2z9mF2t3kZ0jX6qYQyXw2r3s4t5u6v', 'admin'),
('Client1', 'client1@example.com', '$2y$10$e0NRz7Vq1c9hQ9m4b7c8W.2z9mF2t3kZ0jX6qYQyXw2r3s4t5u6v', 'client');

-- Sample Services
INSERT INTO services (name, price, duration_minutes) VALUES 
('Classic Haircut', 5000.00, 30),
('Beard Trim & Shape', 3000.00, 20),
('Hair Wash & Blow Dry', 4000.00, 30),
('Full Hair Color', 25000.00, 120);

-- Sample Staff
INSERT INTO staff (full_name, phone, specialization) VALUES 
('Mike "The Blade"', '+250 788 111 222', 'Master Barber'),
('Sarah Styles', '+250 788 333 444', 'Senior Stylist');

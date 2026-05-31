# Peaker - Premium Speaker Rental Platform 🎵

Peaker is a sleek, web-based speaker rental platform designed for hosting parties and events. Users can register, log in, browse premium speakers available in their area, book them for specific dates (with full double-booking prevention), and list their own idle speakers to earn passive income in **Rupees (Rs.)**.

The application is built on a modern, dark-themed UI featuring custom micro-animations (pulsing sound waves, floating notes, and dynamic equalizer bars).

---

## 🚀 Features

*   **Premium Visuals & UX**: Sleek glassmorphism look, custom hover effects, and CSS music animations.
*   **Dual Portal (Rent & List)**:
    *   **Renters**: Search by location, power capacity, date availability, and maximum price. Detailed checkout modal shows estimated costs.
    *   **Owners**: List speakers with customized features (Bluetooth, Subwoofer, PA, etc.), custom image uploads, availability schedules, and price parameters.
*   **Dynamic Dashboard**: Track active listings, total booking history, status badges, and estimated earnings in real-time.
*   **Double-Booking Prevention**: A robust interval-overlap SQL algorithm in the booking service ensures a speaker cannot be booked for overlapping nights.
*   **Security Protections**: 
    *   Stored XSS protection implemented via sanitization helpers on all dynamic database outputs.
    *   Secure database connection initialization to prevent credential leakage on connection failure.

---

## 🛠️ Tech Stack

*   **Frontend**: HTML5, Vanilla JavaScript, Custom CSS3
*   **Backend**: PHP (Object-Oriented PDO)
*   **Database**: MySQL / MariaDB

---

## 💻 Setup & Installation (XAMPP)

Follow these steps to set up the project locally on your machine using XAMPP:

### 1. Clone the Repository
Clone this repository directly into your XAMPP local server directory (usually `C:\xampp\htdocs\`):
```bash
cd C:\xampp\htdocs
git clone https://github.com/chaudharyarpit024-rgb/PEAKER.git peaker
```

### 2. Start XAMPP Services
1. Open the **XAMPP Control Panel**.
2. Start both the **Apache** and **MySQL** services.

### 3. Setup the Database
1. Open your browser and navigate to **phpMyAdmin**: `http://localhost/phpmyadmin/`.
2. Click on **New** on the left sidebar to create a new database.
3. Name the database `peaker_db` and click **Create**.
4. Select the `peaker_db` database, go to the **Import** tab.
5. Click **Choose File**, select `peaker_db.sql` located inside the root of the project (`C:\xampp\htdocs\peaker\peaker_db.sql`).
6. Click **Import** (or **Go** at the bottom) to execute the database schema and populate it with sample speakers.

### 4. Running the Application
Open your browser and visit:
👉 **`http://localhost/peaker/`**

---

## ⚙️ Configuration
The database connection settings are located in [config.php](config.php). The default credentials match standard XAMPP local settings:
*   **Host**: `localhost`
*   **Database Name**: `peaker_db`
*   **User**: `root`
*   **Password**: *empty*

If your local MySQL has a custom username or password, modify [config.php](config.php) accordingly:
```php
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

---

## 🔑 Demo Account
You can register a new account or use the pre-loaded demo account to test both renting and listing:
*   **Email**: `demo@peaker.com`
*   **Password**: `password` (or register a fresh account)

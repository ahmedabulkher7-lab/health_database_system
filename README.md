# MedCore Hospital (National Health Database System)

![MedCore Hospital](/images/hospital-bg.jpg)

MedCore Hospital is a comprehensive, secure, and modern web application built for managing healthcare operations. It serves as a unified platform for patients, doctors, and administrators to interact securely and efficiently.

## 🚀 Key Features

*   **Modern, Premium UI/UX:** Built with Bootstrap 5 and custom styling to offer a polished, glassmorphism-inspired interface with subtle animations.
*   **Role-Based Access Control (RBAC):** Robust security ensuring users only access what they are authorized to view (Admin, Doctor, Patient).
*   **Patient Portal:** 
    *   View a complete, chronological timeline of medical history.
    *   Access doctor notes, diagnoses, and track prescribed medications easily.
    *   Update profile information securely.
*   **Doctor Portal:** 
    *   Search and manage patient records.
    *   Add new clinical visits, diagnoses, and notes.
    *   Write and attach prescriptions to specific medical visits.
*   **Admin Portal:**
    *   System oversight and user management.
    *   Add new hospital staff (Doctors) and register new Patients securely.

## 🛠️ Technology Stack

*   **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.
*   **Backend:** PHP (Vanilla Object-Oriented Architecture).
*   **Database:** MySQL (Structured relational data model).
*   **Architecture:** MVC-inspired structure with dedicated Models and Middleware logic.

## 📋 Prerequisites

To run this project locally, you will need:
*   [XAMPP](https://www.apachefriends.org/index.html) (or any similar LAMP/WAMP stack like WampServer or MAMP).
*   PHP 7.4 or higher.
*   MySQL/MariaDB.

## ⚙️ Installation & Setup

1.  **Clone the Repository**
    Clone or download the project and place it inside your XAMPP `htdocs` directory:
    ```bash
    C:\xampp\htdocs\health_database_system
    ```

2.  **Start Local Servers**
    *   Open the XAMPP Control Panel.
    *   Start the **Apache** and **MySQL** modules.

3.  **Database Configuration**
    *   Open your browser and navigate to `http://localhost/phpmyadmin`.
    *   Create a new database named `health_system`.
    *   Import the database schema: Go to the "Import" tab, choose the file located at `database/schema.sql` within the project folder, and click "Import" / "Go".

4.  **Verify Database Connection**
    If your local MySQL credentials differ from the default XAMPP settings (`root` user, no password), update the `config/database.php` file:
    ```php
    define('DB_HOST', '127.0.0.1');
    define('DB_USER', 'root'); // Change if necessary
    define('DB_PASS', '');     // Change if necessary
    define('DB_NAME', 'health_system');
    ```

5.  **Run the Application**
    Open your web browser and navigate to:
    ```
    http://localhost/health_database_system/public/index.php
    ```

## 🔒 Default Accounts (If applicable)
*If you have inserted dummy data into your database, you can log in using those credentials. Otherwise, register a new account directly from the main landing page or have an admin create users.*

---
*Developed for clinical excellence and robust health informatics.*

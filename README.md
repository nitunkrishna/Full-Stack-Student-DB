# Full Stack Student DB

A full-stack web application built with **PHP**, **MySQL**, **HTML5**, and **CSS3** for managing student records. It provides a clean, user-friendly interface to perform complete **CRUD** (Create, Read, Update, Delete) operations on a student database.

## Table of Contents

* [Features](#features)

* [Tech Stack](#tech-stack)

* [Project Structure](#project-structure)

* [Getting Started](#getting-started)

  * [Prerequisites](#prerequisites)

  * [Installation & Setup](#installation--setup)

* [Application Modules](#application-modules)

* [License](#license)

## Features

* **Central Navigation (`index.php`):** Clean landing page providing quick access to all student management operations.

* **Add New Students (`add.php`):** Form interface to insert new student records into the MySQL database.

* **View All Records (`viewall.php`):** Displays all stored student entries in an organized, easy-to-read layout.

* **Update Student Details (`update.php`):** Allows editing and updating existing student information seamlessly.

* **Delete Records (`delete.php`):** Safely removes unwanted or outdated student entries from the database.

* **Database Schema (`db.sql`):** Pre-built SQL dump file for one-click database and table setup.

* **Custom Styling (`style.css`):** Unified stylesheet delivering a neat, consistent, and responsive layout across all pages.

## Tech Stack

* **Frontend:** HTML5, CSS3

* **Backend:** PHP

* **Database:** MySQL / MariaDB

* **Web Server:** Apache (via XAMPP, WAMP, MAMP, or LAMP)

## Project Structure

```
Full-Stack-Student-DB/
├── index.php       # Main landing page & navigation hub
├── add.php         # Create: Add a new student record
├── viewall.php     # Read: View all student records
├── update.php      # Update: Modify an existing student record
├── delete.php      # Delete: Remove a student record
├── db.sql          # MySQL database schema and initial setup
└── style.css       # Application stylesheet

```

## Getting Started

### Prerequisites

Make sure you have a local development server stack installed on your machine with **Apache**, **PHP**, and **MySQL** enabled:

* [XAMPP](https://www.apachefriends.org/) (Windows, macOS, Linux)

* [WAMP](https://www.wampserver.com/) (Windows)

* [MAMP](https://www.mamp.info/) (macOS)

### Installation & Setup

1. **Clone the repository:**

   ```
   git clone https://github.com/<nitunkrishna>/Full-Stack-Student-DB.git
   
   ```

   *(Alternatively, download the ZIP and extract the `Full-Stack-Student-DB` folder.)*

2. **Move the project to your server's root directory:**

   * **XAMPP:** Place `Full-Stack-Student-DB` inside `htdocs/` (e.g., `C:\xampp\htdocs\Full-Stack-Student-DB`).

   * **WAMP:** Place `Full-Stack-Student-DB` inside `www/` (e.g., `C:\wamp64\www\Full-Stack-Student-DB`).

3. **Start local servers:**

   * Open your control panel (XAMPP/WAMP/MAMP) and start both **Apache** and **MySQL**.

4. **Import the database:**

   * Open your browser and go to `http://localhost/phpmyadmin`.

   * Create a new database matching the database name defined in your PHP files (or `db.sql`).

   * Select the newly created database, click the **Import** tab, choose `Full-Stack-Student-DB/db.sql`, and click **Go**.

5. **Verify database credentials (if needed):**

   * Open the `.php` files (`add.php`, `viewall.php`, `update.php`, `delete.php`) and confirm that the MySQL connection settings match your local setup:

     ```
     $servername = "localhost";
     $username   = "root";
     $password   = "";
     $dbname     = "<your_database_name>";
     
     ```

6. **Launch the application:**
   Open your browser and visit:

   ```
   http://localhost/Full-Stack-Student-DB/
   
   ```

## Application Modules

| File | CRUD Operation | Description | 
| ----- | ----- | ----- | 
| `index.php` | Navigation | Entry point and main menu of the application | 
| `add.php` | Create | Handles form submission to register new students | 
| `viewall.php` | Read | Fetches and displays all records from the database | 
| `update.php` | Update | Loads existing student data and saves modifications | 
| `delete.php` | Delete | Deletes a selected student record by ID | 
| `db.sql` | Database | SQL script containing the table structure | 
| `style.css` | Styling | Global CSS rules for forms, tables, and buttons | 

## License

This project is open-source and available for educational and personal use.
# Greenwood High School Website

A lightweight, database-free School Management & Notice Board website built with **HTML, CSS, and PHP**, designed to run locally on **XAMPP**.

## Features
- **Public Homepage (`index.php`)**: Displays school overview and dynamically renders the latest notices.
- **Admin Panel (`admin.php`)**: Simple interface to publish new announcements without touching code.
- **Flat-File Storage (`notices.json`)**: Automatically creates and updates a local JSON file—no MySQL setup required.

## How to Run Locally (XAMPP)
1. Clone or download this repository into your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\school_website`).
2. Open the **XAMPP Control Panel** and start **Apache**.
3. Open your browser and visit:
   - **Main Website:** `http://localhost/school_website/index.php`
   - **Admin Panel:** `http://localhost/school_website/admin.php`

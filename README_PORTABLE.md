# BIBAV Procurement Portal - Portable Setup Guide

This project is designed to be "casually portable." Follow these steps to set it up on any PC running XAMPP.

## 1. Move the Folder
Copy the entire `bibavepit` folder into the `C:\xampp\htdocs\` directory of the new PC.

## 2. Import the Database
1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Go to [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
3. Click on the **Import** tab at the top.
4. Click **Choose File** and select `bibavepit_portable.sql` from the project root.
5. Scroll to the bottom and click **Import** (or **Go**).
   - *Note: The SQL file will automatically create the `bibavepit` database if it doesn't exist and set up all tables/data.*

## 3. Configuration
The project is configured to automatically detect if it's running on `localhost` (see `includes/config.php`). 
- Default MySQL login: `root` (no password).
- If the new PC has a different MySQL password, edit `includes/config.php` lines 17-18.

## 4. Run the App
Open your browser and go to: [http://localhost/bibavepit/](http://localhost/bibavepit/)

---
**Status:** 1-Way Ticket Ready 🚀

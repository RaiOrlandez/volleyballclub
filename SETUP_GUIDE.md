# VAMS Setup Guide

## Quick Start Guide for Volleyball Association Management System

This guide will help you set up and access the VAMS system with admin and user accounts.

---

## Prerequisites

Before you begin, ensure you have:
- ✅ XAMPP installed and running
- ✅ Apache service started
- ✅ MySQL service started

---

## Step-by-Step Setup

### Step 1: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Click **Start** for **Apache**
3. Click **Start** for **MySQL**
4. Wait until both services show "Running" status

### Step 2: Set Up the Database

1. Open your web browser
2. Navigate to: `http://localhost/vams/setup_database.php`
3. The script will automatically:
   - Create the `volleyball_db` database
   - Create all required tables (users, teams, players, matches)
   - Insert default admin and user accounts
4. You should see success messages with green checkmarks ✅
5. Note the default credentials displayed

### Step 3: Verify/Reset Passwords (Optional)

If you need to reset passwords to defaults:

1. Navigate to: `http://localhost/vams/installer.php`
2. This will reset passwords to:
   - Admin: `admin@vams.test` / `admin123`
   - User: `user@vams.test` / `user123`
3. Click "Go to Login Page" when done

### Step 4: Log In

1. Navigate to: `http://localhost/vams/views/auth/login.php`
   - Or simply: `http://localhost/vams/` (will redirect to login)

2. **For Admin Access:**
   - Email: `admin@vams.test`
   - Password: `admin123`
   - You'll be redirected to the Admin Dashboard

3. **For User Access:**
   - Email: `user@vams.test`
   - Password: `user123`
   - You'll be redirected to the User Home page

---

## What You'll See After Login

### Admin Dashboard
- Welcome message with your name
- Quick stats (total teams and players)
- Navigation to manage teams and players
- Logout option

### User Home
- Welcome message with your name
- View teams list
- View players list
- Logout option

---

## Troubleshooting

### "Database connection error"
**Solution:**
- Make sure MySQL is running in XAMPP
- Check that database credentials in `config/db.php` are correct:
  - Host: `localhost`
  - User: `root`
  - Password: `` (empty)
  - Database: `volleyball_db`

### "Invalid credentials" or "User not found"
**Solution:**
- Run `setup_database.php` to create users
- Run `installer.php` to reset passwords
- Make sure you're using the correct email format (include `@vams.test`)

### "Database tables not found"
**Solution:**
- Run `setup_database.php` first
- This creates all necessary tables

### Can't access admin/user dashboard
**Solution:**
1. Clear your browser cache and cookies
2. Make sure you logged in with the correct credentials
3. Check that you're using the correct email:
   - Admin: `admin@vams.test` (not just "admin")
   - User: `user@vams.test` (not just "user")

### Page shows blank or errors
**Solution:**
- Check XAMPP error logs
- Make sure PHP is enabled in Apache
- Verify all files are in `c:\xampp\htdocs\vams\`

---

## File Structure

```
vams/
├── assets/
│   └── css/
│       └── style.css          # Professional design system
├── config/
│   ├── db.php                 # Database configuration
│   └── init.php               # Initialization and helper functions
├── sql/
│   └── volleyball_db.sql      # Database schema (for reference)
├── views/
│   ├── admin/
│   │   ├── dashboard.php      # Admin dashboard
│   │   ├── teams.php          # Manage teams
│   │   └── players.php        # Manage players
│   ├── auth/
│   │   ├── login.php          # Login page
│   │   └── logout.php         # Logout script
│   └── user/
│       ├── home.php           # User home page
│       ├── teams_list.php     # View teams
│       └── players_list.php   # View players
├── index.php                  # Main entry point
├── setup_database.php         # Database setup script ⭐
└── installer.php              # Password reset tool ⭐
```

---

## Default Accounts

### Admin Account
- **Email:** `admin@vams.test`
- **Password:** `admin123`
- **Role:** Administrator
- **Access:** Full system access, can manage teams and players

### User Account
- **Email:** `user@vams.test`
- **Password:** `user123`
- **Role:** Regular User
- **Access:** View-only access to teams and players

---

## Security Notes

⚠️ **Important for Production:**
1. Change default passwords immediately
2. Delete `setup_database.php` after initial setup
3. Delete `installer.php` after setting passwords
4. Use strong, unique passwords
5. Never use default credentials in production

---

## Quick Reference URLs

| Page | URL |
|------|-----|
| Main Entry | `http://localhost/vams/` |
| Login | `http://localhost/vams/views/auth/login.php` |
| Database Setup | `http://localhost/vams/setup_database.php` |
| Password Reset | `http://localhost/vams/installer.php` |
| Admin Dashboard | `http://localhost/vams/views/admin/dashboard.php` |
| User Home | `http://localhost/vams/views/user/home.php` |

---

## Need Help?

If you encounter issues not covered in this guide:
1. Check XAMPP error logs
2. Verify all services are running
3. Ensure file permissions are correct
4. Check PHP error reporting in `php.ini`

---

**You're all set! Enjoy using the Volleyball Association Management System! 🏐**

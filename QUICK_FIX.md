# QUICK FIX - Can't Log In

## Problem
You're getting "Invalid credentials" because the database hasn't been set up yet.

## Solution - Choose ONE method:

### **METHOD 1: Run Setup Script (EASIEST)**

1. **Make sure XAMPP MySQL is running** (green in XAMPP Control Panel)

2. **Open this URL in your browser:**
   ```
   http://localhost/vams/setup_database.php
   ```

3. **You should see green checkmarks ✅**

4. **Then login at:**
   ```
   http://localhost/vams/
   ```
   - Email: `admin@vams.test`
   - Password: `admin123`

---

### **METHOD 2: Import SQL via phpMyAdmin**

If setup_database.php doesn't work:

1. **Open phpMyAdmin:**
   ```
   http://localhost/phpmyadmin
   ```

2. **Click "Import" tab**

3. **Choose file:**
   ```
   C:\xampp\htdocs\vams\sql\volleyball_db.sql
   ```

4. **Click "Go" button**

5. **Then login at:**
   ```
   http://localhost/vams/
   ```
   - Email: `admin@vams.test`
   - Password: `admin123`

---

## Still Not Working?

**Check MySQL is running:**
- Open XAMPP Control Panel
- MySQL should show "Running" in green
- If not, click "Start" next to MySQL

**Check for errors:**
- If you see errors when running setup_database.php, let me know what they say

---

## Login Credentials (FULL EMAIL REQUIRED)

✅ **Admin:**
- Email: `admin@vams.test` (not just "admin")
- Password: `admin123`

✅ **User:**
- Email: `user@vams.test` (not just "user")  
- Password: `user123`

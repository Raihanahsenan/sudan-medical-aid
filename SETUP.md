# Sudan Medical Aid Platform - Setup Guide

This guide will help you set up the Sudan Medical Aid Platform on a new computer.

## � Transfer Project with Existing Data

If you want to transfer this project to another computer **with all existing data** (users, campaigns, donations, cases, etc.), follow this guide.

### Option A: Export and Import Database (Recommended)

**On Your Computer (Source):**

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click on `SRCS` database in the left sidebar
3. Click the **Export** tab at the top
4. Select **Quick** export method and **SQL** format
5. Click **Go** button
6. Save the file as `SRCS.sql` (it will download automatically)
7. Copy this `SRCS.sql` file to a USB drive or send it to your friend

**On Your Friend's Computer (Destination):**

1. Install XAMPP and copy project files (see steps below)
2. Start Apache and MySQL in XAMPP
3. Open phpMyAdmin: `http://localhost/phpmyadmin`
4. Click **New** in the left sidebar
5. Create a new database named `SRCS`
6. Click on the newly created `SRCS` database
7. Click the **Import** tab at the top
8. Click **Choose File** and select the `SRCS.sql` file
9. Click **Go** button at the bottom
10. Wait for "Import has been successfully finished" message
11. Done! All data is now transferred

### Option B: Copy Database Files Directly

**On Your Computer:**

1. Stop MySQL in XAMPP Control Panel
2. Go to: `C:\xampp\mysql\data\SRCS`
3. Copy the entire `SRCS` folder
4. Send this folder to your friend

**On Your Friend's Computer:**

1. Install XAMPP
2. Stop MySQL in XAMPP Control Panel
3. Go to: `C:\xampp\mysql\data\`
4. Paste the `SRCS` folder here
5. Start MySQL in XAMPP Control Panel
6. Done! Database with all data is now available

---

## �📋 Requirements

Before you begin, make sure you have:

| Software | Version | Download |
|----------|---------|----------|
| XAMPP | 7.4+ or 8.0+ | [Download XAMPP](https://www.apachefriends.org/download.html) |
| Node.js | 16+ (optional) | [Download Node.js](https://nodejs.org/) |
| Web Browser | Chrome/Firefox | Any modern browser |

## 🚀 Step-by-Step Installation

### Step 1: Install XAMPP

1. Download XAMPP from [apachefriends.org](https://www.apachefriends.org/download.html)
2. Run the installer
3. Install to default location: `C:\xampp`
4. Select components: **Apache**, **MySQL**, **PHP**
5. Complete the installation

### Step 2: Copy Project Files

1. Copy the entire `sudan-medical-aid` folder
2. Paste it to: `C:\xampp\htdocs\sudan-medical-aid`

Your folder structure should look like:
```
C:\xampp\htdocs\sudan-medical-aid\
├── index.html
├── *.html
├── *.php
├── *.js
├── styles.css
├── assets/
└── ...
```

### Step 3: Start XAMPP Services

1. Open **XAMPP Control Panel** (search for "XAMPP" in Start menu)
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Both should show green "Running" status

![XAMPP Control Panel](./assets/xampp-panel.png)

### Step 4: Set Up the Database

**If you received a database file (SRCS.sql):**
- Follow the import steps in the "Transfer Project with Existing Data" section above
- Skip to Step 6

**If starting fresh (no database file):**
1. Open your web browser
2. Go to: **http://localhost/sudan-medical-aid/api/setup_db.php**
3. You should see: "Database setup completed successfully!"
4. This creates all the required database tables

### Step 5: Create Admin User (Only if starting fresh)

1. Go to: **http://localhost/sudan-medical-aid/api/create_admin.php**
2. This creates an admin account with:
   - **Email**: `admin@sudanaid.org`
   - **Password**: `admin123`

### Step 6: Open the Website

1. Go to: **http://localhost/sudan-medical-aid/**
2. The homepage should load with full styling
3. Try logging in (will redirect to `pages/auth.html`)

---

## 🔧 Troubleshooting

### Problem: "This site can't be reached"
**Solution**: 
- Make sure Apache is running in XAMPP
- Check if the URL is correct: `http://localhost/sudan-medical-aid/`

### Problem: "Database error"
**Solution**:
- Make sure MySQL is running in XAMPP
- Run `setup_db.php` again
- Check if the database `SRCS` exists in phpMyAdmin (`http://localhost/phpmyadmin`)

### Problem: Styles not loading (page looks plain)
**Solution**:
1. Press `Ctrl + Shift + R` to hard refresh
2. Clear browser cache: `Ctrl + Shift + Delete`
3. Make sure `styles.css` exists in the project folder

### Problem: "Failed to open stream" PHP error
**Solution**:
- Check file permissions
- Make sure all PHP files are in the correct folder

### Problem: Login doesn't work
**Solution**:
1. Go to: `http://localhost/sudan-medical-aid/debug_login.php`
2. This will show you what's wrong
3. Usually need to run `setup_db.php` and `create_admin.php`

---

## 📱 Accessing from Other Devices (Same Network)

To access the site from a phone or another computer on the same network:

1. Find your computer's IP address:
   - Open Command Prompt
   - Type: `ipconfig`
   - Look for "IPv4 Address" (e.g., `192.168.1.100`)

2. On the other device, open browser and go to:
   ```
   http://192.168.1.100/sudan-medical-aid/
   ```
   (Replace with your actual IP)

---

## 🔄 Rebuilding Styles (Optional)

If you need to modify the Tailwind CSS:

1. Install Node.js dependencies:
   ```bash
   cd C:\xampp\htdocs\sudan-medical-aid
   npm install
   ```

2. Rebuild styles:
   ```bash
   npm run build
   ```

3. For auto-rebuild during development:
   ```bash
   npm run watch
   ```

---

## 👤 User Accounts

### Default Admin
- **Email**: `admin@sudanaid.org`
- **Password**: `admin123`
- **Access**: Admin panel, provider verification

### Create New Users
- Go to: `http://localhost/sudan-medical-aid/auth.html`
- Click "Sign Up"
- Fill in the registration form

---

## 📁 Important Files

| File | Purpose |
|------|---------|
| `setup_db.php` | Creates database and tables |
| `create_admin.php` | Creates admin user |
| `db.php` | Database connection settings |
| `debug_login.php` | Diagnose login issues |

---

## ⚙️ Database Configuration

If you need to change database settings, edit `db.php`:

```php
$host = 'localhost';    // Database host
$db   = 'SRCS';         // Database name
$user = 'root';         // Database username
$pass = '';             // Database password (empty for XAMPP default)
```

---

## 🆘 Need Help?

1. Check the troubleshooting section above
2. Run `debug_login.php` to diagnose issues
3. Check XAMPP Control Panel for error logs
4. Make sure all files are copied correctly

---

## ✅ Quick Checklist

- [ ] XAMPP installed
- [ ] Project copied to `C:\xampp\htdocs\sudan-medical-aid`
- [ ] Apache started (green in XAMPP)
- [ ] MySQL started (green in XAMPP)
- [ ] `setup_db.php` run successfully
- [ ] `create_admin.php` run successfully
- [ ] Website loads at `http://localhost/sudan-medical-aid/`
- [ ] Login works with admin credentials

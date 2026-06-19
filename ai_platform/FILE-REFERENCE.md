# 📋 File Reference Guide

## Complete File Structure & Description

---

## 🏠 Root Level Files

### `index.php` - Home Page
```
PURPOSE: Landing page with options
FEATURES:
- Welcome message
- "Start Editing" button → request-otp.php
- "Direct Login" button → login.php
- Feature showcase
STYLING: Glassmorphism, gradient text
```

### `request-otp.php` - ⭐ OTP Request (MAIN)
```
PURPOSE: User submits email to receive OTP
FLOW:
1. User enters email
2. Check if email exists
3. Generate 6-digit OTP
4. Save OTP with timestamp
5. Send email
6. Show success message
7. Redirect to verify-otp.php

DATABASE CHANGES:
- Insert new user or update existing
- Save: otp_code, otp_created_at

FEATURES:
- Email validation
- Email exists check
- Error handling
- Success feedback
```

### `verify-otp.php` - ⭐ OTP Verification (MAIN)
```
PURPOSE: User enters 6-digit code to verify
FLOW:
1. Get email from session
2. User enters 6-digit OTP
3. Check OTP matches database
4. Check OTP not expired (10 min)
5. Check attempts < 5
6. Mark is_verified = 1
7. Create user session
8. Redirect to dashboard

SECURITY:
- 10 minute expiry
- 5 attempt limit
- Clear OTP after use
- Session validation

FEATURES:
- Attempt counter
- Error messages
- Expiry handling
- Attempt limiting
```

### `login.php` - Direct Login
```
PURPOSE: Traditional email + password login
FLOW:
1. User enters email
2. User enters password
3. Check if user exists
4. Verify password hash
5. Create session
6. Redirect to dashboard

FEATURES:
- Password verification
- Session creation
- Error handling
- User feedback
```

### `register.php` - User Registration
```
PURPOSE: New user registration
FLOW:
1. User enters username
2. User enters email
3. User enters password
4. Hash password
5. Save to database
6. Show success message

VALIDATION:
- Check username unique
- Check email unique
- All fields required

FEATURES:
- Error handling
- Success message
- Duplicate checking
- Password hashing
```

### `dashboard.php` - Protected Dashboard
```
PURPOSE: User dashboard after login
ACCESS: Only logged-in users
REQUIREMENTS:
- $_SESSION['user_id'] must exist
- Fetch user from database

DISPLAYS:
- Welcome message
- User email
- Account status
- Verification status
- Account creation date
- Account role
- Features overview

STYLING: Cards, gradients, icons
```

### `logout.php` - Logout
```
PURPOSE: Destroy session and logout
FLOW:
1. Destroy session
2. Redirect to index.php

CODE:
<?php
session_start();
session_destroy();
header("Location: index.php");
exit();
?>
```

### `setup_db.php` - Database Setup Helper
```
PURPOSE: Auto-create database and tables
USAGE: Open in browser: http://localhost/setup_db.php
FEATURES:
- Read database.sql
- Execute all queries
- Show success/error
- Create ai_platform database
- Create users table
```

---

## 📂 Config Folder

### `config/db.php` - Database Connection
```
PURPOSE: PDO database connection
INCLUDES:
- Database credentials
- PDO configuration
- Error handling
- Session initialization

CONFIGURE:
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ai_platform');

USAGE:
require_once 'config/db.php';
$pdo->prepare(...);
```

### `config/mailer.php` - Email Functions
```
PURPOSE: OTP email sending configuration
FUNCTIONS:

1. sendOTPEmail($email, $otp)
   - Sends HTML email with OTP
   - Returns true/false
   
2. generateOTP()
   - Returns 6-digit random number
   - Format: "000000" to "999999"
   
3. isOTPExpired($createdAt)
   - Checks if 10 minutes passed
   - Returns true if expired

CONFIGURATION:
- Email sender: noreply@aistudio.com
- Email subject: 🔐 Your AI Studio Verification Code
- HTML template with styling
- 10 minute expiry

FOR GMAIL:
Use PHPMailer library
Configure SMTP settings
```

---

## 📂 Includes Folder

### `includes/header.php` - Header Template
```
PURPOSE: HTML header for all pages
INCLUDES:
- HTML5 doctype
- Meta tags
- Tailwind CSS CDN
- Font Awesome icons
- Custom CSS link
- Navigation bar
- Session start

NAVIGATION:
- Home link
- Dashboard link
- Login/Register (if not logged in)
- Logout (if logged in)

CSS CLASSES:
- Dark theme
- Glassmorphism backdrop
- Responsive navbar
```

### `includes/footer.php` - Footer Template
```
PURPOSE: HTML footer for all pages
INCLUDES:
- Main content close
- Footer section
- Copyright year
- Script includes
- HTML close tags

SCRIPTS:
- js/app.js

STYLING:
- Dark background
- Text alignment
- Year auto-update
```

---

## 🎨 CSS Folder

### `css/style.css` - Styling
```
PURPOSE: Custom CSS for design
FEATURES:

.glassmorphism
- Background: rgba(17, 24, 39, 0.7)
- Backdrop blur: 12px
- Border: subtle white
- Creates glass effect

body
- Background: #0B0F19 (dark)

TAILWIND SETUP:
- Via CDN in header.php
- Utility-first approach
- Responsive classes
```

---

## 📂 JS Folder

### `js/app.js` - JavaScript
```
PURPOSE: Client-side functionality
FUNCTIONS:

1. toggleTheme()
   - Toggle dark/light mode
   - Toggle 'dark' class on <html>

2. simulateAIResponse()
   - Alert "AI Engine is responding..."
   - Placeholder for AI features

USAGE:
<button onclick="toggleTheme()">Theme</button>
```

---

## 🗄️ Database Files

### `database.sql` - Database Schema
```
PURPOSE: Complete database structure
CREATES:
- Database: ai_platform
- Table: users

USER TABLE COLUMNS:
- id (INT) - Auto increment, primary key
- username (VARCHAR 50) - User name
- email (VARCHAR 100) - Main email, unique
- alternate_email (VARCHAR 100) - Backup, unique
- password_hash (VARCHAR 255) - Encrypted password
- otp_code (VARCHAR 6) - 6-digit code
- otp_created_at (TIMESTAMP) - When OTP was created
- is_verified (BOOLEAN) - Email verified?
- role (VARCHAR 20) - Default 'user'
- created_at (TIMESTAMP) - Account creation
- updated_at (TIMESTAMP) - Last update

INDICES:
- PRIMARY KEY on id
- UNIQUE on email
- UNIQUE on alternate_email
```

---

## 🔗 URL Routing

```
http://localhost/index.php
├── User sees home page
├── Clicks "Start Editing" 
└── → request-otp.php
    ├── User enters email
    ├── OTP generated
    ├── Email sent
    └── → verify-otp.php
        ├── User enters code
        ├── OTP verified
        ├── Session created
        └── → dashboard.php
            ├── User sees profile
            ├── Shows account info
            └── Logout option
                └── → logout.php
                    └── → index.php
```

---

## 🔐 Session Variables

After OTP verification:
```php
$_SESSION['user_id']    // User ID from database
$_SESSION['email']      // User email
$_SESSION['username']   // User username

During OTP process:
$_SESSION['temp_email']     // Email being verified
$_SESSION['otp_attempt']    // Number of attempts
```

---

## 📊 Database Queries

### Get User by Email
```php
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();
```

### Save OTP
```php
$stmt = $pdo->prepare("UPDATE users SET otp_code = ?, otp_created_at = ? WHERE email = ?");
$stmt->execute([$otp, date('Y-m-d H:i:s'), $email]);
```

### Verify Email
```php
$stmt = $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
$stmt->execute([$user_id]);
```

### Create User
```php
$stmt = $pdo->prepare("INSERT INTO users (email, otp_code, otp_created_at) VALUES (?, ?, ?)");
$stmt->execute([$email, $otp, date('Y-m-d H:i:s')]);
```

---

## ⚙️ Installation Steps

1. **Create Folders**
   - config/
   - includes/
   - css/
   - js/

2. **Move Files**
   - PHP files to root
   - config/* to config/
   - CSS to css/
   - JS to js/

3. **Create Database**
   - Run setup_db.php OR
   - Manual import database.sql

4. **Configure**
   - Edit config/db.php if needed
   - Edit config/mailer.php for email

5. **Test**
   - Go to index.php
   - Request OTP
   - Verify in email
   - Dashboard access

---

## 📱 Responsive Design

All pages use Tailwind CSS responsive classes:
- `sm:` for small screens
- `md:` for medium screens
- `lg:` for large screens
- Mobile-first approach
- Works on all devices

---

## 🎯 Key Points

✅ **OTP Flow**: request-otp.php → verify-otp.php → dashboard.php
✅ **Database**: Auto-created via setup_db.php
✅ **Email**: HTML template with OTP
✅ **Security**: Password hashing, session management, CSRF ready
✅ **Design**: Dark theme, glassmorphism, responsive
✅ **Error Handling**: Try-catch, validation, user feedback

---

## Version 1.0 | June 2024

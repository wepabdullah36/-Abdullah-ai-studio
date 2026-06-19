# 🎨 Abdullah AI Studio - OTP Email Authentication System

Complete PHP + MySQL authentication system with OTP email verification.

---

## 📁 File Structure

```
project/
├── config/
│   ├── db.php          → Database connection
│   └── mailer.php      → Email OTP sender
├── includes/
│   ├── header.php      → Header template
│   └── footer.php      → Footer template
├── css/
│   └── style.css       → Glassmorphism styling
├── js/
│   └── app.js          → JavaScript functions
├── index.php           → Home page
├── request-otp.php     → Email enter karke OTP request
├── verify-otp.php      → OTP verification page
├── login.php           → Direct login (password-based)
├── register.php        → Registration
├── dashboard.php       → User dashboard (protected)
├── logout.php          → Logout
├── database.sql        → Database schema
├── setup_db.php        → Database setup script
└── _htaccess          → URL rewrite rules
```

---

## 🚀 Setup Instructions

### 1️⃣ Database Setup
- Open `setup_db.php` in browser
- Or run this SQL:
```sql
CREATE DATABASE IF NOT EXISTS ai_platform;
USE ai_platform;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    email VARCHAR(100) NOT NULL UNIQUE,
    alternate_email VARCHAR(100) DEFAULT NULL UNIQUE,
    password_hash VARCHAR(255),
    otp_code VARCHAR(6),
    otp_created_at TIMESTAMP,
    is_verified BOOLEAN DEFAULT FALSE,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 2️⃣ Email Configuration
- Edit `config/mailer.php`
- Change email sender address if needed
- Default uses PHP's `mail()` function

**For Gmail (with App Password):**
```php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;
```

### 3️⃣ Server Configuration
- PHP 7.4+ required
- MySQL 5.7+ required
- Enable `mail()` function or use SMTP

---

## 📋 User Flow

### OTP-Based Login (Recommended)
1. **Home Page** (`index.php`)
   - User clicks "Start Editing"

2. **Request OTP** (`request-otp.php`)
   - Enter email address
   - 6-digit OTP sent to email
   - Valid for 10 minutes

3. **Verify OTP** (`verify-otp.php`)
   - Enter 6-digit code from email
   - Max 5 attempts
   - Account verified on success

4. **Dashboard** (`dashboard.php`)
   - Protected page
   - User details displayed
   - Logout option

### Direct Login
1. **Login Page** (`login.php`)
   - Email/password login
   - Alternative to OTP
   - Redirects to dashboard

---

## 🔐 Security Features

✅ Password hashing (PASSWORD_DEFAULT)
✅ OTP expiry (10 minutes)
✅ Attempt limiting (5 tries max)
✅ Session management
✅ CSRF protection ready
✅ SQL injection prevention (PDO prepared statements)
✅ Email verification

---

## 📧 OTP Email Template

Professional HTML email with:
- 6-digit OTP display
- 10-minute expiry notice
- Branding
- Security message

---

## 🎨 Styling

**Glassmorphism Theme:**
- Dark background (#0B0F19)
- Blurred glass effect
- Blue/Purple gradients
- Tailwind CSS + custom CSS

---

## 🔧 Database Fields

### users table
| Column | Type | Purpose |
|--------|------|---------|
| id | INT | Primary key |
| username | VARCHAR | User name |
| email | VARCHAR | Primary email |
| alternate_email | VARCHAR | Backup email |
| password_hash | VARCHAR | Encrypted password |
| otp_code | VARCHAR(6) | 6-digit OTP |
| otp_created_at | TIMESTAMP | OTP generation time |
| is_verified | BOOLEAN | Email verified? |
| role | VARCHAR | User role (user/admin) |
| created_at | TIMESTAMP | Account creation |
| updated_at | TIMESTAMP | Last update |

---

## 📝 Usage Examples

### Get logged-in user info:
```php
<?php
require_once 'config/db.php';

$user_id = $_SESSION['user_id']; // From session
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

echo "Welcome, " . $user['username'];
?>
```

### Send OTP:
```php
require_once 'config/mailer.php';

$otp = generateOTP(); // Generate 6-digit code
sendOTPEmail("user@example.com", $otp); // Send email
```

### Verify OTP:
```php
if (isOTPExpired($user['otp_created_at'])) {
    echo "OTP expired!";
} elseif ($user['otp_code'] === $submitted_otp) {
    echo "OTP verified!";
}
```

---

## 🐛 Troubleshooting

**Email not sending:**
- Check PHP `mail()` enabled
- Check firewall/SMTP settings
- Use SMTP instead of mail()

**OTP database column missing:**
- Run `database.sql` again
- Or add manually:
```sql
ALTER TABLE users ADD COLUMN otp_code VARCHAR(6);
ALTER TABLE users ADD COLUMN otp_created_at TIMESTAMP;
ALTER TABLE users ADD COLUMN is_verified BOOLEAN DEFAULT FALSE;
```

**Session issues:**
- Check `php.ini` session settings
- Ensure `session_start()` in header.php

---

## 📞 Support
- Check error logs
- Verify database connection
- Test email sending separately
- Check file permissions

---

**Version:** 1.0
**Last Updated:** June 2024
**Author:** Abdullah AI Studio

# Qur'anic Memorization Registration and Certification Portal

## 🕌 Project Overview

A complete web-based system for managing Qur'anic memorization student registrations, approvals, and certifications. Built with PHP, MySQL, HTML, and Tailwind CSS - no frameworks required.

### Key Features
✅ Public student registration portal  
✅ Admin authentication and dashboard  
✅ Student management system  
✅ Payment status tracking  
✅ Status approval workflow  
✅ Advanced search and filtering  
✅ Responsive design  
✅ SQL injection prevention  
✅ Session-based security  

---

## 📁 Folder Structure

```
registeeation_form/
├── index.php                 # Home page with program information
├── register.php             # Student registration form
├── success.php              # Registration success page
├── database.sql             # MySQL database schema
├── README.md                # This file
│
├── config/
│   └── db.php              # Database connection configuration
│
└── admin/
    ├── login.php            # Admin authentication page
    ├── dashboard.php        # Admin overview and statistics
    ├── students.php         # Student management interface
      ├── update-status.php    # Status update endpoint (JSON)
    ├── mark-paid.php        # Payment update endpoint (JSON)
    └── logout.php           # Session termination
```

---

## 🚀 Installation Guide

### Prerequisites
- XAMPP or similar (Apache, PHP 7.2+, MySQL 5.6+)
- Modern web browser
- Basic understanding of PHP and MySQL

### Step 1: Copy Project Files
```bash
# Copy the entire registeeation_form folder to XAMPP htdocs
cp -r registeeation_form C:\xampp\htdocs\
```

### Step 2: Create Database
1. Open PHPMyAdmin: `http://localhost/phpmyadmin`
2. Click "SQL" tab
3. Copy and paste contents of `database.sql`
4. Click "Go" to execute

**Alternatively, run via terminal:**
```bash
mysql -u root < database.sql
```

### Step 3: Update Database Configuration (if needed)
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');      // Your MySQL host
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'quranic_memorization');  // Database name
```

### Step 4: Start Application
Open browser and navigate to:
```
http://localhost/registeeation_form/
```

---

## 📝 Default Admin Credentials

**For Testing Only** - Change immediately in production!

| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `admin123` |

### Change Admin Password

1. Log in to admin panel
2. Update the password in `admins` table via PHPMyAdmin:

```sql
UPDATE admins SET password = PASSWORD('new_password') WHERE username = 'admin';
```

Or use bcrypt in PHP:
```php
$hashedPassword = password_hash('new_password', PASSWORD_BCRYPT);
// Then update manually in database
```

---

## 🎯 User Workflows

### Student Registration Flow
1. Navigate to `/register.php`
2. Fill in registration form
3. Client-side JavaScript validation
4. Server-side PHP validation
5. Data inserted into database (status: pending)
6. Redirected to success page
7. Awaits admin approval

### Admin Workflow
1. Access `/admin/login.php`
2. Enter admin credentials
3. View dashboard with statistics
4. Navigate to `/admin/students.php`
5. View all students, search, and filter
6. Approve/Reject students
7. Mark payments as received

---

## 🔒 Security Features

### SQL Injection Prevention
- All database queries use **prepared statements**
- Parameter binding with `bind_param()`
- No string concatenation in SQL

### Session Security
- Session-based admin authentication
- Session validation on protected pages
- Logout functionality with session destruction
- Session timeout (inherited from PHP config)

### Input Validation
- **Client-side**: JavaScript validation with regex
- **Server-side**: PHP validation with type checking
- HTML special characters escaped with `htmlspecialchars()`
- Input sanitization with `trim()`

### Password Security
- Admin passwords hashed with `PASSWORD_BCRYPT`
- Verification with `password_verify()`
- Never stored in plain text

---

## 📊 Database Schema

### `students` Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- full_name (VARCHAR 100)
- age (INT, CHECK >= 18)
- school (VARCHAR 100)
- ruwayat (VARCHAR 50)
- phone (VARCHAR 20)
- memorization_level (VARCHAR 50)
- status (ENUM: pending, approved, rejected)
- payment_status (ENUM: unpaid, paid)
- created_at (TIMESTAMP)
```

### `admins` Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- username (VARCHAR 50, UNIQUE)
- password (VARCHAR 255, hashed)
- email (VARCHAR 100)
- created_at (TIMESTAMP)
```

---

## 🎨 UI/UX Features

### Responsive Design
- Mobile-first approach
- Grid-based layouts
- Tailwind CSS utilities
- Works on phones, tablets, desktops

### Tailwind Components
- Gradient backgrounds
- Card layouts
- Button styles
- Form inputs
- Tables with hover effects
- Modals and alerts

### Color Scheme
- **Green**: Primary (Islamic theme)
- **Purple**: Admin section
- **Gray**: Neutral backgrounds
- **Red/Yellow**: Status indicators

---

## 🔧 Customization Guide

### Add New Student Fields
1. Add column to `students` table in `database.sql`
2. Add form input in `register.php`
3. Add validation rules (JS + PHP)
4. Update table view in `admin/students.php`

### Modify Ruwayat Options
Edit in `register.php`:
```html
<option value="Ruwayat 1">Ruwayat 1 - Beginner</option>
<option value="Ruwayat 2">Ruwayat 2 - Intermediate</option>
<!-- Add more options here -->
```

### Change Color Scheme
Replace Tailwind color classes:
- `from-green-600` → `from-blue-600`
- `bg-purple-700` → `bg-indigo-700`
- `text-red-400` → `text-orange-400`

---

## 🐛 Troubleshooting

### Database Connection Error
```
Error: Connection failed
```
**Solution:**
- Check MySQL is running
- Verify credentials in `config/db.php`
- Confirm database name in PHPMyAdmin

### Form Not Submitting
```
Page reloads but no data saved
```
**Solution:**
- Check browser console for JS errors
- Verify server-side validation in PHP
- Check MySQL error logs

### Admin Login Not Working
```
Invalid credentials
```
**Solution:**
- Verify default admin exists: 
  ```sql
  SELECT * FROM admins WHERE username = 'admin';
  ```
- Reset password as described above

### Table Not Displaying
```
Database error
```
**Solution:**
- Run `database.sql` to create tables
- Check SQL syntax in PHPMyAdmin
- Verify table names match `config/db.php`

---

## 📋 Configuration Checklist

- [ ] Database created and populated
- [ ] `config/db.php` updated with correct credentials
- [ ] Admin account verified in `admins` table
- [ ] Folder permissions allow file access
- [ ] PHP version 7.2 or higher
- [ ] MySQL version 5.6 or higher
- [ ] Tailwind CDN accessible (internet connection required)

---

## 🚀 Production Deployment

Before going live, update these files:

### 1. Change Admin Credentials
```sql
UPDATE admins SET password = PASSWORD('StrongPasswordHere123!'), email = 'your@email.com' WHERE id = 1;
```

### 2. Update Database Config (`config/db.php`)
```php
// Change from localhost if using remote server
define('DB_HOST', 'your-server.com');
define('DB_USER', 'production_user');
define('DB_PASS', 'SecurePassword123!');
```

### 3. Enable Error Logging
```php
error_reporting(E_ALL);
ini_set('display_errors', 0);  // Don't display on browser
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/error.log');
```

### 4. Set HTTPS
Configure SSL certificate for secure connections

### 5. Backup Database Regularly
```bash
mysqldump -u root -p quranic_memorization > backup.sql
```

---

## 📞 Contact Information

**Support Email**: support@quranicportal.com  
**Phone**: +1 (555) 123-4567  
**Portal**: http://localhost/registeeation_form/

---

## 📄 License & Terms

This system is built for educational and religious purposes. All code is open source and can be modified as needed.

### Created with ❤️ for the Qur'anic Community
**"And We have certainly made the Qur'an easy for remembrance, so is there any who will remember?" - Qur'an 54:17**

---

## 🔄 Version History

- **v1.0** (April 2026) - Initial release
  - Student registration system
  - Admin dashboard
  - Payment tracking
  - Status management

---

## 🆘 Need Help?

1. Check the **Troubleshooting** section above
2. Review PHP/MySQL error logs
3. Verify database connection in `config/db.php`
4. Check browser console for JavaScript errors
5. Ensure all files are in correct folders

---

**Last Updated**: April 23, 2026  
**Maintained By**: Development Team  
**Status**: Production Ready ✅

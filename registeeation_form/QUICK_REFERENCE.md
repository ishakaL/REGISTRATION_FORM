# 🎯 Quick Reference Guide - All Features & Endpoints

## 📋 Table of Contents
- [Public Endpoints](#public-endpoints)
- [Admin Endpoints](#admin-endpoints)
- [Database Tables](#database-tables)
- [Form Fields](#form-fields)
- [Status Values](#status-values)
- [Validation Rules](#validation-rules)
- [Error Messages](#error-messages)

---

## 🌐 Public Endpoints

### Homepage
```
URL: /index.php
Method: GET
Auth: None
Features:
  - Program information
  - Statistics cards
  - Features section
  - Call-to-action buttons
  - Navigation menu
```

### Registration Form
```
URL: /register.php
Method: GET
Auth: None
Features:
  - Student registration form
  - JavaScript validation
  - Responsive design
  - Form field pre-population
  - Error display
```

### Process Registration
```
URL: /register.php
Method: POST
Auth: None
Required Fields:
  - full_name (string, 3-100 chars)
  - age (int, >= 18)
  - school (string, max 100 chars)
  - ruwayat (enum)
  - phone (string, valid format)
  - memorization_level (enum)
  - terms (checkbox)
Returns:
  - Redirect to success.php on success
  - Back to register.php on error
Database:
  - INSERT into students table
  - status = 'pending'
  - payment_status = 'unpaid'
```

### Success Page
```
URL: /success.php
Method: GET
Auth: None
Features:
  - Confirmation message
  - Next steps explanation
  - Important notes
  - Contact information
  - Action buttons
```

---

## 🔐 Admin Endpoints

### Admin Login Page
```
URL: /admin/login.php
Method: GET
Auth: None
Features:
  - Admin login form
  - Demo credentials display
  - Error messages
  - Back link
```

### Admin Authentication
```
URL: /admin/login.php
Method: POST
Auth: None
Parameters:
  - username (string)
  - password (string)
Returns:
  - Session created on success
  - Redirect to dashboard
  - Error message on failure
Database:
  - Query: admins table
  - Verify: password_verify()
```

### Admin Dashboard
```
URL: /admin/dashboard.php
Method: GET
Auth: Required (session)
Features:
  - Statistics cards (5 metrics)
  - Quick action buttons
  - System information
  - Recent activity links
  - Professional layout
Data Displayed:
  - Total students count
  - Pending applications
  - Approved students
  - Paid students
  - Unpaid students
```

### Student Management List
```
URL: /admin/students.php
Method: GET
Auth: Required
Parameters:
  - filter (optional): all|pending|approved|rejected|paid|unpaid
  - search (optional): search term
  - sort (optional): created_at|name|status|payment
Features:
  - Student table display
  - Search functionality
  - Filter buttons
  - Sort options
  - Action buttons per row
  - Pagination ready
```

### Get Student Details (AJAX)
```
URL: /admin/students.php?action=get_details&id=X
Method: GET
Auth: Required
Returns:
  - HTML modal content
  - All student information
  - Formatted for display
```

### Update Student Status
```
URL: /admin/update-status.php
Method: POST
Auth: Required
Parameters:
  - student_id (int, required)
  - status (enum: approved|rejected|pending)
Returns:
  - JSON: {"success": true, "message": "..."}
Database:
  - UPDATE students SET status = ?
```

### Mark Payment Received
```
URL: /admin/mark-paid.php
Method: POST
Auth: Required
Parameters:
  - student_id (int, required)
Returns:
  - JSON: {"success": true, "message": "..."}
Database:
  - UPDATE students SET payment_status = 'paid'
```

### View Student Details
```
URL: /admin/students.php
Method: GET with AJAX call
Features:
  - Modal popup display
  - Full student information
  - Formatted details
  - Close button
```

### Admin Logout
```
URL: /admin/logout.php
Method: GET/POST
Auth: Required
Features:
  - Session destruction
  - Redirect to login page
  - Cookie cleanup
```

---

## 🗄️ Database Tables

### `students` Table
```sql
CREATE TABLE students (
  id INT PRIMARY KEY AUTO_INCREMENT,
  full_name VARCHAR(100) NOT NULL,
  age INT NOT NULL CHECK (age >= 18),
  school VARCHAR(100) NOT NULL,
  ruwayat VARCHAR(50) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  memorization_level VARCHAR(50) NOT NULL,
  status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  payment_status ENUM('unpaid', 'paid') DEFAULT 'unpaid',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_payment_status (payment_status),
  INDEX idx_created_at (created_at)
);
```

### `admins` Table
```sql
CREATE TABLE admins (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_username (username)
);
```

---

## 📝 Form Fields

### Student Registration Form
```
1. Full Name
   Type: text
   Required: yes
   Max Length: 100
   Min Length: 3
   Pattern: alphanumeric + spaces
   Placeholder: "Enter your full name"

2. Age
   Type: number
   Required: yes
   Min: 18
   Max: 100
   Placeholder: "Must be 18 or older"

3. School/Institute
   Type: text
   Required: yes
   Max Length: 100
   Placeholder: "Your school or institute"

4. Ruwayat (Program Track)
   Type: select
   Required: yes
   Options:
     - Ruwayat 1 - Beginner
     - Ruwayat 2 - Intermediate
     - Ruwayat 3 - Advanced
     - Ruwayat 4 - Master
     - Ruwayat 5 - Hafiz Track

5. Phone Number
   Type: tel
   Required: yes
   Pattern: /^[0-9\+\-\s\(\)]+$/
   Placeholder: "Your contact number"

6. Memorization Level
   Type: select
   Required: yes
   Options:
     - Beginner (0-5 Surahs)
     - Intermediate (6-15 Surahs)
     - Advanced (16-30 Surahs)
     - Expert (Juzz-based)
     - Hafiz (Full Qur'an)

7. Terms & Conditions
   Type: checkbox
   Required: yes
   Text: "I agree to terms and conditions..."
```

### Admin Login Form
```
1. Username
   Type: text
   Required: yes
   Placeholder: "Enter your username"
   Autofocus: yes

2. Password
   Type: password
   Required: yes
   Placeholder: "Enter your password"

3. Remember Me
   Type: checkbox
   Required: no
```

---

## 🏷️ Status Values

### Student Status
```
- pending
  Description: Application submitted, awaiting admin review
  Color: Yellow
  Actions Available: Approve, Reject
  
- approved
  Description: Application approved, awaiting payment
  Color: Green
  Actions Available: Reject, Mark Paid
  
- rejected
  Description: Application rejected
  Color: Red
  Actions Available: None (can view only)
```

### Payment Status
```
- unpaid
  Description: Payment not yet received
  Color: Red
  Actions Available: Mark as Paid
  
- paid
  Description: Payment received
  Color: Green
  Actions Available: None (complete)
```

---

## ✅ Validation Rules

### Client-Side (JavaScript)
```javascript
Full Name:
  - Required: yes
  - Min length: 3
  - Max length: 100
  - Pattern: alphanumeric + spaces

Age:
  - Required: yes
  - Minimum: 18
  - Maximum: 100
  - Type: integer

School:
  - Required: yes
  - Min length: 1
  - Max length: 100

Ruwayat:
  - Required: yes
  - Must be selected from dropdown
  - Enum values enforced

Phone:
  - Required: yes
  - Pattern: /^[0-9\+\-\s\(\)]+$/
  - Allow: digits, +, -, spaces, ()

Memorization Level:
  - Required: yes
  - Must be selected from dropdown
  - Enum values enforced

Terms:
  - Required: yes
  - Must be checked
```

### Server-Side (PHP)
```php
Full Name:
  - Required: yes
  - Length: 3-100 chars
  - Sanitized: htmlspecialchars()
  - Trimmed: trim()

Age:
  - Required: yes
  - Range: 18-100
  - Type: integer cast
  - Database: CHECK constraint

School:
  - Required: yes
  - Max length: 100
  - Sanitized: htmlspecialchars()
  - Trimmed: trim()

Phone:
  - Required: yes
  - Pattern: /^[0-9\+\-\s\(\)]+$/
  - Length: 1-20 chars
  - Sanitized: htmlspecialchars()

Memorization Level:
  - Required: yes
  - Enum validation
  - Allowed values list checked
```

---

## ❌ Error Messages

### Registration Errors
```
"Full Name is required"
"Full Name must be between 3 and 100 characters"

"Age is required"
"Age must be 18 or older"
"Age must be between 18 and 100"

"School/Institute is required"
"School name too long"

"Please select a Ruwayat"

"Phone Number is required"
"Invalid phone number format"

"Please select a Memorization Level"

"You must agree to the terms and conditions"

"Error registering student. Please try again."
"Database error. Please try again."
```

### Admin Login Errors
```
"Username and password are required"
"Invalid credentials"
"Database error. Please try again."
"Connection failed: [error message]"
```

### Admin Panel Errors
```
"Unauthorized"
"Invalid request method"
"Invalid student ID"
"Invalid status"
"Database error"
"Error updating student status"
"Error updating payment status"
"Error loading details"
```

---

## 🔐 Security Credentials (Test Only)

### Default Admin Account
```
Username: admin
Password: admin123
```

⚠️ **IMPORTANT:** Change immediately in production!

```sql
-- Change password
UPDATE admins SET password = PASSWORD('NewPassword123') WHERE username = 'admin';

-- Or use bcrypt in PHP
UPDATE admins SET password = '$2y$10/...[bcrypt_hash]...' WHERE username = 'admin';
```

---

## 📊 Quick API Response Examples

### Student Registration Success
```
HTTP/1.1 302 Found
Location: success.php
Set-Cookie: PHPSESSID=...
```

### Admin Login Success
```
HTTP/1.1 302 Found
Location: admin/dashboard.php
Set-Cookie: PHPSESSID=...; admin_id=1
```

### Update Status Success
```json
HTTP/1.1 200 OK
Content-Type: application/json

{
  "success": true,
  "message": "Student status updated successfully"
}
```

### Mark Paid Success
```json
HTTP/1.1 200 OK
Content-Type: application/json

{
  "success": true,
  "message": "Payment marked successfully"
}
```

### Error Response
```json
HTTP/1.1 200 OK
Content-Type: application/json

{
  "success": false,
  "message": "Invalid student ID"
}
```

---

## 🎨 Color Reference

### Status Colors
```
Pending: bg-yellow-600 (Yellow)
Approved: bg-green-600 (Green)
Rejected: bg-red-600 (Red)
Paid: bg-green-600 (Green)
Unpaid: bg-red-600 (Red)
```

### UI Colors
```
Primary: from-green-600 to-green-700
Secondary: from-purple-600 to-purple-700
Background: from-slate-900 via-slate-800 to-slate-900
Text Primary: text-white
Text Secondary: text-gray-300
Text Muted: text-gray-400
```

---

## 📱 Responsive Breakpoints

```
Mobile (< 768px)
  - Single column
  - Full width forms
  - Stacked buttons
  - Reduced padding

Tablet (768px - 1024px)
  - Two columns where applicable
  - Adjusted padding
  - Side-by-side forms

Desktop (> 1024px)
  - Full layout
  - Grid layouts
  - Hover effects
  - Optimized spacing
```

---

## 🔗 Important URLs

```
Public:
  http://localhost/registeeation_form/
  http://localhost/registeeation_form/register.php
  http://localhost/registeeation_form/success.php
  http://localhost/registeeation_form/setup-guide.html

Admin:
  http://localhost/registeeation_form/admin/login.php
  http://localhost/registeeation_form/admin/dashboard.php
  http://localhost/registeeation_form/admin/students.php

Documentation:
  /README.md
  /API_DOCUMENTATION.md
  /CUSTOMIZATION_GUIDE.md
  /PROJECT_SUMMARY.md
  /database.sql
  /config/db.php
```

---

## ⚡ Performance Tips

```
Optimize:
  - Use database indexes (already configured)
  - Implement pagination (50+ students)
  - Enable gzip compression
  - Cache statistics (if high traffic)
  - Use CDN for Tailwind CSS

Monitor:
  - Database query times
  - Page load times
  - Session usage
  - Error logs
  - Disk space usage
```

---

## 🧪 Testing Scenarios

### Test 1: Student Registration
```
1. Fill form with valid data
2. Submit
3. Verify success page
4. Check database for entry
5. Verify status = pending
```

### Test 2: Admin Login
```
1. Go to admin/login.php
2. Enter: admin / admin123
3. Verify redirected to dashboard
4. Check session created
5. Logout and verify session cleared
```

### Test 3: Approve Student
```
1. Login as admin
2. Go to students page
3. Find pending student
4. Click Approve
5. Confirm in database: status = approved
```

### Test 4: Mark Payment
```
1. Login as admin
2. Find approved student
3. Click "Mark Paid"
4. Confirm in database: payment_status = paid
```

### Test 5: Search Function
```
1. Go to students page
2. Search by name/phone/school
3. Verify filtered results
4. Test with no results
```

---

**Last Updated:** April 23, 2026  
**Version:** 1.0.0  
**Completeness:** 100% ✅

# API Documentation - Qur'anic Portal

## Overview
This document describes all endpoints and API interactions for the Qur'anic Memorization Portal system.

---

## 🌐 Public Endpoints (No Authentication Required)

### 1. Homepage
**URL:** `index.php`  
**Method:** GET  
**Description:** Display program information and landing page  
**Response:** HTML page with hero section, features, and CTAs  

---

### 2. Student Registration Form
**URL:** `register.php`  
**Method:** GET  
**Description:** Display registration form  
**Response:** HTML form with Tailwind styling  

---

### 3. Register Student (Form Submission)
**URL:** `register.php`  
**Method:** POST  
**Description:** Process student registration  

**Request Parameters:**
```
POST Data:
- full_name (string, required, 3-100 chars)
- age (integer, required, >= 18)
- school (string, required, max 100 chars)
- ruwayat (string, required, enum)
- phone (string, required, valid format)
- memorization_level (string, required, enum)
- terms (checkbox, required)
```

**Validation Rules:**
- Age must be >= 18
- Phone must match regex: `/^[0-9\+\-\s\(\)]+$/`
- Full name must be 3-100 characters
- All required fields must be filled
- Terms checkbox must be checked

**Success Response:** Redirect to `success.php`  
**Error Response:** Redirect back to `register.php` with error session

**Database Action:**
```sql
INSERT INTO students 
(full_name, age, school, ruwayat, phone, memorization_level, status, payment_status, created_at) 
VALUES (?, ?, ?, ?, ?, ?, 'pending', 'unpaid', NOW())
```

---

### 4. Registration Success Page
**URL:** `success.php`  
**Method:** GET  
**Description:** Display success message after registration  
**Response:** HTML confirmation page with next steps  

---

## 🔐 Admin Endpoints (Authentication Required)

### 5. Admin Login
**URL:** `admin/login.php`  
**Method:** GET  
**Description:** Display admin login form  
**Response:** HTML login page  

---

### 6. Admin Authentication
**URL:** `admin/login.php`  
**Method:** POST  
**Description:** Authenticate admin user  

**Request Parameters:**
```
POST Data:
- username (string, required)
- password (string, required)
```

**Validation:**
- Username must be provided
- Password must be provided
- Credentials verified against `admins` table

**Success Response:**
```php
$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_username'] = $admin['username'];
// Redirect to admin/dashboard.php
```

**Error Response:** Display error message, stay on login page

**Database Query:**
```sql
SELECT id, username, password FROM admins WHERE username = ?
```

---

### 7. Admin Dashboard
**URL:** `admin/dashboard.php`  
**Method:** GET  
**Authentication:** Required (checks `$_SESSION['admin_id']`)  
**Description:** Display admin overview with statistics  

**Data Retrieved:**
```sql
- Total students: COUNT(*)
- Pending students: COUNT(*) WHERE status = 'pending'
- Approved students: COUNT(*) WHERE status = 'approved'
- Paid students: COUNT(*) WHERE payment_status = 'paid'
- Unpaid students: COUNT(*) WHERE payment_status = 'unpaid'
```

**Response:** HTML dashboard with stats cards and action buttons  

---

### 8. Student Management (List & Filter)
**URL:** `admin/students.php`  
**Method:** GET  
**Authentication:** Required  
**Description:** Display student list with filtering and searching  

**Query Parameters:**
```
GET Parameters:
- filter (optional): 'all', 'pending', 'approved', 'rejected', 'paid', 'unpaid'
- search (optional): search term for name/phone/school
- sort (optional): 'created_at', 'name', 'status', 'payment'
```

**Database Query (Dynamic):**
```sql
SELECT * FROM students 
WHERE 1=1 
  AND (filter applied if specified)
  AND (LIKE conditions if search provided)
ORDER BY (sort field)
```

**Response:** HTML table with student data and action buttons  

---

### 9. Get Student Details (AJAX)
**URL:** `admin/students.php?action=get_details&id=X`  
**Method:** GET  
**Authentication:** Required  
**Description:** Fetch single student details for modal display  

**Query Parameters:**
```
GET Parameters:
- action = 'get_details'
- id (integer): student ID
```

**Database Query:**
```sql
SELECT * FROM students WHERE id = ?
```

**Response:** HTML snippet with student details (displayed in modal)

---

### 10. Update Student Status
**URL:** `admin/update-status.php`  
**Method:** POST  
**Authentication:** Required  
**Description:** Update student approval status  

**Request Parameters:**
```json
POST Data (application/x-www-form-urlencoded):
{
  "student_id": integer,
  "status": string (approved|rejected|pending)
}
```

**Validation:**
- student_id must be > 0
- status must be one of: approved, rejected, pending

**Database Action:**
```sql
UPDATE students SET status = ? WHERE id = ?
```

**Response (JSON):**
```json
Success:
{
  "success": true,
  "message": "Student status updated successfully"
}

Error:
{
  "success": false,
  "message": "Error updating student status"
}
```

**Possible Error Messages:**
- "Unauthorized" (not logged in)
- "Invalid request method" (not POST)
- "Invalid student ID"
- "Invalid status"
- "Database error"

---

### 11. Mark Payment as Paid
**URL:** `admin/mark-paid.php`  
**Method:** POST  
**Authentication:** Required  
**Description:** Update student payment status to paid  

**Request Parameters:**
```json
POST Data (application/x-www-form-urlencoded):
{
  "student_id": integer
}
```

**Validation:**
- student_id must be > 0

**Database Action:**
```sql
UPDATE students SET payment_status = 'paid' WHERE id = ?
```

**Response (JSON):**
```json
Success:
{
  "success": true,
  "message": "Payment marked successfully"
}

Error:
{
  "success": false,
  "message": "Error updating payment status"
}
```

---

### 12. Admin Logout
**URL:** `admin/logout.php`  
**Method:** GET/POST  
**Authentication:** Required  
**Description:** Destroy session and logout admin  

**Session Action:**
```php
session_destroy();
// Clear session variables
// Redirect to admin/login.php
```

**Response:** Redirect to login page  

---

## 📊 Database Queries Reference

### Get All Students (with pagination ready)
```sql
SELECT * FROM students 
ORDER BY created_at DESC 
LIMIT 10 OFFSET 0;
```

### Get Pending Students
```sql
SELECT * FROM students 
WHERE status = 'pending' 
ORDER BY created_at DESC;
```

### Get Approved & Paid Students
```sql
SELECT * FROM students 
WHERE status = 'approved' 
AND payment_status = 'paid' 
ORDER BY created_at DESC;
```

### Search Students
```sql
SELECT * FROM students 
WHERE full_name LIKE '%search%' 
   OR phone LIKE '%search%' 
   OR school LIKE '%search%' 
ORDER BY full_name ASC;
```

### Get Statistics
```sql
SELECT 
  COUNT(*) as total,
  SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
  SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
  SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
  SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid,
  SUM(CASE WHEN payment_status = 'unpaid' THEN 1 ELSE 0 END) as unpaid
FROM students;
```

---

## 🔒 Security Features

### SQL Injection Prevention
All endpoints use **prepared statements** with `bind_param()`:
```php
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
```

### Session Management
```php
session_start(); // Start session
// Check: if (!isset($_SESSION['admin_id'])) { redirect to login; }
// Logout: session_destroy();
```

### Password Hashing
```php
// Verification
password_verify($plainPassword, $hashedPassword);
```

### Input Sanitization
```php
$input = htmlspecialchars(trim($_POST['value']));
```

---

## 🔄 Request Flow Examples

### Student Registration Flow
```
1. User fills form on register.php
2. JavaScript validates (client-side)
3. User clicks submit
4. POST request to register.php
5. PHP validates again (server-side)
6. Data inserted into students table
7. Redirect to success.php
```

### Admin Approval Flow
```
1. Admin logs in: POST admin/login.php
2. Session created: $_SESSION['admin_id']
3. Admin views students: GET admin/students.php
4. Admin clicks "Approve": JavaScript fetch()
5. AJAX POST to admin/update-status.php
6. Status updated in database
7. Student table refreshed
```

---

## 📱 Response Codes

| Code | Meaning | Example |
|------|---------|---------|
| 200 | OK | Form submission successful |
| 302 | Redirect | After successful login/registration |
| 400 | Bad Request | Invalid form data |
| 401 | Unauthorized | Not logged in (admin panel) |
| 404 | Not Found | Page doesn't exist |
| 500 | Server Error | Database connection failed |

---

## 🧪 Testing Endpoints

### Test Student Registration
```bash
curl -X POST http://localhost/registeeation_form/register.php \
  -d "full_name=Test Student&age=20&school=Test School&ruwayat=Ruwayat 1&phone=5551234567&memorization_level=Beginner&terms=on"
```

### Test Admin Login
```bash
curl -X POST http://localhost/registeeation_form/admin/login.php \
  -d "username=admin&password=admin123" \
  -c cookies.txt
```

### Test Student Status Update (with session)
```bash
curl -X POST http://localhost/registeeation_form/admin/update-status.php \
  -d "student_id=1&status=approved" \
  -b cookies.txt \
  -H "Content-Type: application/x-www-form-urlencoded"
```

---

## 📝 Error Handling

### Common Error Messages

**Registration Errors:**
- "Full Name is required"
- "Age must be 18 or older"
- "School/Institute is required"
- "Please select a Ruwayat"
- "Phone Number is required"
- "Invalid phone number format"
- "Please select a Memorization Level"
- "You must agree to the terms"

**Admin Errors:**
- "Username and password are required"
- "Invalid credentials"
- "Database error. Please try again."

**Update Errors:**
- "Unauthorized"
- "Invalid request method"
- "Invalid student ID"
- "Invalid status"
- "Database error"

---

## 🔐 Session Security

**Session Variables:**
```php
$_SESSION['admin_id']        // Admin user ID
$_SESSION['admin_username']  // Admin username
$_SESSION['errors']          // Validation errors
$_SESSION['db_error']        // Database errors
```

**Session Timeout:** Default PHP configuration (usually 24 minutes)  
**Secure Cookies:** Configure in production  

---

## 📈 Performance Considerations

### Database Indexes
```sql
CREATE INDEX idx_status ON students(status);
CREATE INDEX idx_payment_status ON students(payment_status);
CREATE INDEX idx_created_at ON students(created_at);
CREATE INDEX idx_username ON admins(username);
```

### Query Optimization
- Use LIMIT for pagination
- Use WHERE clauses to filter early
- Use indexes on frequently searched columns

---

## 🚀 API Endpoint Summary Table

| Endpoint | Method | Auth | Purpose |
|----------|--------|------|---------|
| `index.php` | GET | No | Home page |
| `register.php` | GET | No | Show form |
| `register.php` | POST | No | Submit form |
| `success.php` | GET | No | Confirmation |
| `admin/login.php` | GET | No | Login form |
| `admin/login.php` | POST | No | Authenticate |
| `admin/dashboard.php` | GET | Yes | Stats view |
| `admin/students.php` | GET | Yes | List students |
| `admin/students.php` | GET | Yes | Get details (AJAX) |
| `admin/update-status.php` | POST | Yes | Update status |
| `admin/mark-paid.php` | POST | Yes | Mark payment |
| `admin/logout.php` | GET/POST | Yes | Logout |

---

**Last Updated:** April 23, 2026  
**Version:** 1.0  
**Status:** Production Ready ✅

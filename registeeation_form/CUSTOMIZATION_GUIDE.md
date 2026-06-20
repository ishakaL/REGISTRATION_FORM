# Advanced Customization & Developer Guide

## Table of Contents
1. [Adding Custom Fields](#adding-custom-fields)
2. [Modifying Database Schema](#modifying-database-schema)
3. [Customizing Styling](#customizing-styling)
4. [Adding New Admin Features](#adding-new-admin-features)
5. [Email Notifications](#email-notifications)
6. [Export to CSV/PDF](#export-to-csvpdf)
7. [Advanced Validation](#advanced-validation)

---

## Adding Custom Fields

### Example: Add "Guardian Name" Field

#### Step 1: Add Database Column
```sql
ALTER TABLE students ADD COLUMN guardian_name VARCHAR(100) AFTER full_name;
ALTER TABLE students ADD COLUMN guardian_phone VARCHAR(20) AFTER guardian_name;
```

#### Step 2: Update Registration Form (register.php)
Add after full_name field:
```html
<!-- Guardian Name -->
<div>
    <label for="guardian_name" class="block text-white font-semibold mb-2">Guardian Name</label>
    <input type="text" id="guardian_name" name="guardian_name" 
           class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
           placeholder="Parent or guardian name" required>
</div>

<!-- Guardian Phone -->
<div>
    <label for="guardian_phone" class="block text-white font-semibold mb-2">Guardian Phone</label>
    <input type="tel" id="guardian_phone" name="guardian_phone" 
           class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
           placeholder="Guardian contact number" required>
</div>
```

#### Step 3: Add Validation (register.php - JavaScript)
```javascript
const guardianName = document.getElementById('guardian_name').value.trim();
const guardianPhone = document.getElementById('guardian_phone').value.trim();

if (!guardianName) {
    errors.push('Guardian Name is required');
    hasErrors = true;
}

if (!guardianPhone) {
    errors.push('Guardian Phone is required');
    hasErrors = true;
} else if (!/^[0-9\+\-\s\(\)]+$/.test(guardianPhone)) {
    errors.push('Invalid guardian phone format');
    hasErrors = true;
}
```

#### Step 4: Add Server-side Validation (register.php - PHP)
```php
$guardianName = trim($_POST['guardian_name'] ?? '');
$guardianPhone = trim($_POST['guardian_phone'] ?? '');

if (empty($guardianName)) {
    $errors[] = 'Guardian Name is required';
}

if (empty($guardianPhone) || !preg_match('/^[0-9\+\-\s\(\)]+$/', $guardianPhone)) {
    $errors[] = 'Valid guardian phone is required';
}
```

#### Step 5: Update INSERT Statement
```php
$stmt = $conn->prepare("INSERT INTO students 
    (full_name, guardian_name, guardian_phone, age, school, ruwayat, phone, 
     memorization_level, status, payment_status, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'unpaid', NOW())");

$stmt->bind_param('sssissss', $fullName, $guardianName, $guardianPhone, $age, 
                   $school, $ruwayat, $phone, $memorization_level);
```

#### Step 6: Update Admin Display (admin/students.php)
Add column to table:
```html
<th class="px-6 py-3 text-left text-white font-semibold">Guardian</th>
```

Add cell:
```php
<td class="px-6 py-3 text-gray-300">
    <?php echo htmlspecialchars($student['guardian_name']); ?>
</td>
```

---

## Modifying Database Schema

### Add Status History Tracking

#### Create Audit Table
```sql
CREATE TABLE status_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50),
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (changed_by) REFERENCES admins(id),
    INDEX idx_student_id (student_id),
    INDEX idx_changed_at (changed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### Update Status Handler (admin/update-status.php)
```php
// Get old status
$stmt = $conn->prepare("SELECT status FROM students WHERE id = ?");
$stmt->bind_param('i', $student_id);
$stmt->execute();
$result = $stmt->get_result();
$old_status = $result->fetch_assoc()['status'] ?? null;

// Update status
$stmt = $conn->prepare("UPDATE students SET status = ? WHERE id = ?");
$stmt->bind_param('si', $status, $student_id);
$stmt->execute();

// Log to history
$stmt = $conn->prepare("INSERT INTO status_history 
    (student_id, old_status, new_status, changed_by, changed_at) 
    VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param('issi', $student_id, $old_status, $status, $_SESSION['admin_id']);
$stmt->execute();
```

---

## Customizing Styling

### Change Color Scheme (Green → Blue)

Replace in all files:
```
from-green-600 → from-blue-600
from-green-700 → from-blue-700
to-green-700 → to-blue-700
hover:bg-green-700 → hover:bg-blue-700
text-green-400 → text-blue-400
text-green-100 → text-blue-100
focus:ring-green-500 → focus:ring-blue-500
bg-green-500 → bg-blue-500
```

### Create Custom CSS (Alternative to Tailwind)

Create `assets/custom.css`:
```css
:root {
    --primary-color: #16a34a;  /* Green */
    --primary-dark: #15803d;
    --secondary-color: #9333ea;  /* Purple */
    --danger-color: #dc2626;
    --text-primary: #ffffff;
    --bg-dark: #0f172a;
}

.btn-primary {
    background-color: var(--primary-color);
    color: var(--text-primary);
    padding: 12px 24px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.btn-primary:hover {
    background-color: var(--primary-dark);
}
```

---

## Adding New Admin Features

### Add Student Notes Field

#### 1. Add Database Column
```sql
ALTER TABLE students ADD COLUMN admin_notes TEXT AFTER payment_status;
```

#### 2. Create Notes Form (admin/students.php - in modal)
```html
<div class="mt-4">
    <textarea id="studentNotes" class="w-full px-4 py-2 rounded bg-slate-700 text-white" 
              rows="4" placeholder="Add internal notes..."></textarea>
    <button onclick="saveNotes(<?php echo $student['id']; ?>)" 
            class="mt-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Save Notes
    </button>
</div>
```

#### 3. Create Endpoint (admin/save-notes.php)
```php
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../config/db.php';

$student_id = (int)($_POST['student_id'] ?? 0);
$notes = trim($_POST['notes'] ?? '');

$stmt = $conn->prepare("UPDATE students SET admin_notes = ? WHERE id = ?");
$stmt->bind_param('si', $notes, $student_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Notes saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error saving notes']);
}
$stmt->close();
$conn->close();
?>
```

#### 4. Add JavaScript Handler
```javascript
function saveNotes(studentId) {
    const notes = document.getElementById('studentNotes').value;
    
    fetch('save-notes.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'student_id=' + studentId + '&notes=' + encodeURIComponent(notes)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Notes saved successfully!');
        } else {
            alert('Error: ' + data.message);
        }
    });
}
```

---

## Email Notifications

### Install PHPMailer
```bash
composer require phpmailer/phpmailer
```

### Send Registration Confirmation Email

Create `admin/send-email.php`:
```php
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

function sendRegistrationEmail($studentEmail, $studentName) {
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@gmail.com';
        $mail->Password = 'your-app-password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('noreply@quranicportal.com', 'Qur\'anic Portal');
        $mail->addAddress($studentEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Registration Confirmation - Qur\'anic Portal';
        $mail->Body = "
            <h2>Welcome to Qur'anic Portal, $studentName!</h2>
            <p>Your registration has been received. Our team will review it within 24-48 hours.</p>
            <p>You will receive an email with the approval status.</p>
            <p>Best regards,<br>Qur'anic Portal Team</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Error: {$mail->ErrorInfo}";
        return false;
    }
}
?>
```

### Update Registration Form
```php
// After successful insertion
if ($stmt->execute()) {
    sendRegistrationEmail($email, $fullName);
    header('Location: success.php');
    exit;
}
```

---

## Export to CSV/PDF

### Export Students to CSV

Create `admin/export-csv.php`:
```php
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    die('Unauthorized');
}

require_once '../config/db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="students_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');

// Header row
fputcsv($output, ['ID', 'Name', 'Age', 'School', 'Ruwayat', 'Phone', 'Level', 'Status', 'Payment', 'Date']);

// Data rows
$stmt = $conn->prepare("SELECT * FROM students ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id'],
        $row['full_name'],
        $row['age'],
        $row['school'],
        $row['ruwayat'],
        $row['phone'],
        $row['memorization_level'],
        $row['status'],
        $row['payment_status'],
        $row['created_at']
    ]);
}

fclose($output);
$stmt->close();
$conn->close();
exit;
?>
```

### Add Export Button (admin/students.php)
```html
<a href="export-csv.php" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
    📥 Export to CSV
</a>
```

---

## Advanced Validation

### Regex Patterns

```javascript
// Email validation
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// Phone number (international)
const phoneRegex = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;

// URL validation
const urlRegex = /^https?:\/\/.+/;

// Arabic name validation
const arabicRegex = /[\u0600-\u06FF]/;

// Alphanumeric with spaces
const alphanumericRegex = /^[a-zA-Z0-9\s\-']+$/;
```

### Custom Validation Function

```php
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateAge($age) {
    $age = (int)$age;
    return $age >= 18 && $age <= 100;
}

function validatePhone($phone) {
    return preg_match('/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/', $phone);
}

function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}
```

---

## Creating Reports

### Enrollment Report

```php
function generateEnrollmentReport() {
    global $conn;
    
    $data = [
        'total' => $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'],
        'monthly' => [],
        'by_level' => [],
        'by_status' => []
    ];
    
    // Monthly breakdown
    $result = $conn->query("
        SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count
        FROM students
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ");
    
    while ($row = $result->fetch_assoc()) {
        $data['monthly'][$row['month']] = $row['count'];
    }
    
    return $data;
}
```

---

## Performance Optimization

### Implement Pagination

```php
$page = (int)($_GET['page'] ?? 1);
$perPage = 10;
$offset = ($page - 1) * $perPage;

$stmt = $conn->prepare("
    SELECT * FROM students 
    ORDER BY created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
```

### Add Caching

```php
$cacheKey = 'student_count_' . date('Y-m-d');
$cached = $_SESSION[$cacheKey] ?? null;

if (!$cached) {
    $cached = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
    $_SESSION[$cacheKey] = $cached;
}

return $cached;
```

---

## Security Hardening

### Add CSRF Protection

```php
session_start();

// Generate token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// In forms
<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

// Validate
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token mismatch');
}
```

### Rate Limiting

```php
function checkRateLimit($ip, $limit = 5) {
    if (!isset($_SESSION['requests'][$ip])) {
        $_SESSION['requests'][$ip] = [];
    }
    
    $_SESSION['requests'][$ip][] = time();
    $_SESSION['requests'][$ip] = array_filter(
        $_SESSION['requests'][$ip],
        function($time) { return $time > time() - 3600; }
    );
    
    return count($_SESSION['requests'][$ip]) <= $limit;
}
```

---

**Last Updated:** April 23, 2026  
**Version:** 1.0  
**Status:** Advanced Features Available ✅

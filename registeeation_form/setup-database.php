<?php
/**
 * Database Setup - Creates tables if they don't exist
 * Run this once: http://localhost/registeeation_form/setup-database.php
 */

require_once 'config/db.php';

$message = '';
$success = false;

// Create students table
$createStudentsTable = "CREATE TABLE IF NOT EXISTS students (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($createStudentsTable) === TRUE) {
    $message .= "✅ Students table created successfully!<br>";
} else {
    $message .= "❌ Error creating students table: " . $conn->error . "<br>";
}

// Create admins table
$createAdminsTable = "CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($createAdminsTable) === TRUE) {
    $message .= "✅ Admins table created successfully!<br>";
} else {
    $message .= "❌ Error creating admins table: " . $conn->error . "<br>";
}

// Check if admin user exists, if not insert it
$checkAdmin = $conn->query("SELECT * FROM admins WHERE username = 'admin'");
if (!$checkAdmin) {
    $message .= "⚠️ Could not check for existing admin: " . $conn->error . "<br>";
} elseif ($checkAdmin->num_rows == 0) {
    // Insert default admin - password: admin123 (bcrypt hashed)
    $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
    $insertAdmin = $conn->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
    
    if ($insertAdmin) {
        $email = 'admin@quranicportal.com';
        $insertAdmin->bind_param('sss', $admin_username, $admin_password, $email);
        $admin_username = 'admin';
        $admin_password = $hashedPassword;
        
        if ($insertAdmin->execute()) {
            $message .= "✅ Default admin user created (username: admin, password: admin123)!<br>";
            $success = true;
        } else {
            $message .= "❌ Error creating admin user: " . $insertAdmin->error . "<br>";
        }
        $insertAdmin->close();
    } else {
        $message .= "❌ Could not prepare admin insert: " . $conn->error . "<br>";
    }
} else {
    $message .= "✅ Admin user already exists!<br>";
    $success = true;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
        <div class="bg-slate-800 rounded-xl shadow-2xl overflow-hidden border border-slate-700 p-8">
            <h1 class="text-3xl font-bold text-white mb-6">Database Setup</h1>
            
            <div class="bg-slate-700 rounded-lg p-6 mb-6 border border-slate-600">
                <div class="text-lg text-gray-100 font-mono leading-relaxed">
                    <?php echo $message; ?>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="bg-green-500 bg-opacity-10 border border-green-500 rounded-lg p-4 mb-6">
                    <h3 class="text-green-400 font-semibold mb-2">✅ Setup Complete!</h3>
                    <p class="text-green-300 text-sm mb-4">Your database is now ready to use.</p>
                </div>
                <a href="register.php" class="inline-block w-full text-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition">
                    Go to Registration Form
                </a>
            <?php else: ?>
                <div class="bg-red-500 bg-opacity-10 border border-red-500 rounded-lg p-4">
                    <h3 class="text-red-400 font-semibold mb-2">⚠️ Setup Incomplete</h3>
                    <p class="text-red-300 text-sm">Please check the errors above and ensure your database is properly configured.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

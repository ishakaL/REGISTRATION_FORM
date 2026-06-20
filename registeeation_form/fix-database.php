<?php
/**
 * Complete Database Fix and Verification
 * Run this: http://localhost/registeeation_form/fix-database.php
 */

require_once 'config/db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Fix & Verification</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen">
    <div class="max-w-4xl mx-auto p-8">
        <div class="bg-slate-800 rounded-xl shadow-2xl overflow-hidden border border-slate-700">
            <div class="bg-green-700 p-6">
                <h1 class="text-3xl font-bold text-white">🔧 Database Fix & Verification</h1>
            </div>
            
            <div class="p-8 space-y-6">

<?php
// Test 1: Database Connection
echo "<div class='space-y-2'>";
echo "<h2 class='text-xl font-bold text-white'>1️⃣ Database Connection</h2>";

if ($conn->connect_error) {
    echo "<div class='bg-red-500 bg-opacity-20 border border-red-500 rounded p-4'>";
    echo "<p class='text-red-300'>❌ Connection Failed: " . htmlspecialchars($conn->connect_error) . "</p>";
    echo "</div>";
    exit;
} else {
    echo "<div class='bg-green-500 bg-opacity-20 border border-green-500 rounded p-4'>";
    echo "<p class='text-green-300'>✅ Connected to: <strong>" . DB_NAME . "</strong></p>";
    echo "</div>";
}
echo "</div>";

// Test 2: Create/Verify Students Table
echo "<div class='space-y-2 mt-6'>";
echo "<h2 class='text-xl font-bold text-white'>2️⃣ Students Table</h2>";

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
    echo "<div class='bg-green-500 bg-opacity-20 border border-green-500 rounded p-4'>";
    echo "<p class='text-green-300'>✅ Students table is ready</p>";
    echo "</div>";
} else {
    echo "<div class='bg-red-500 bg-opacity-20 border border-red-500 rounded p-4'>";
    echo "<p class='text-red-300'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
    echo "</div>";
}
echo "</div>";

// Test 3: Create/Verify Admins Table
echo "<div class='space-y-2 mt-6'>";
echo "<h2 class='text-xl font-bold text-white'>3️⃣ Admins Table</h2>";

$createAdminsTable = "CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($createAdminsTable) === TRUE) {
    echo "<div class='bg-green-500 bg-opacity-20 border border-green-500 rounded p-4'>";
    echo "<p class='text-green-300'>✅ Admins table is ready</p>";
    echo "</div>";
} else {
    echo "<div class='bg-red-500 bg-opacity-20 border border-red-500 rounded p-4'>";
    echo "<p class='text-red-300'>❌ Error: " . htmlspecialchars($conn->error) . "</p>";
    echo "</div>";
}
echo "</div>";

// Test 4: Create/Verify Admin User
echo "<div class='space-y-2 mt-6'>";
echo "<h2 class='text-xl font-bold text-white'>4️⃣ Admin User</h2>";

$checkAdmin = $conn->query("SELECT id, username FROM admins WHERE username = 'admin'");

if ($checkAdmin && $checkAdmin->num_rows > 0) {
    echo "<div class='bg-green-500 bg-opacity-20 border border-green-500 rounded p-4'>";
    echo "<p class='text-green-300'>✅ Admin user already exists</p>";
    echo "</div>";
} else {
    // Create admin user
    $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)");
    
    if ($stmt) {
        $email = 'admin@quranicportal.com';
        $stmt->bind_param('sss', $username, $password, $email);
        $username = 'admin';
        $password = $hashedPassword;
        
        if ($stmt->execute()) {
            echo "<div class='bg-green-500 bg-opacity-20 border border-green-500 rounded p-4'>";
            echo "<p class='text-green-300'>✅ Admin user created successfully</p>";
            echo "<p class='text-green-300 text-sm mt-2'><strong>Username:</strong> admin</p>";
            echo "<p class='text-green-300 text-sm'><strong>Password:</strong> admin123</p>";
            echo "</div>";
        } else {
            echo "<div class='bg-red-500 bg-opacity-20 border border-red-500 rounded p-4'>";
            echo "<p class='text-red-300'>❌ Error creating admin: " . htmlspecialchars($stmt->error) . "</p>";
            echo "</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='bg-red-500 bg-opacity-20 border border-red-500 rounded p-4'>";
        echo "<p class='text-red-300'>❌ Error preparing statement: " . htmlspecialchars($conn->error) . "</p>";
        echo "</div>";
    }
}
echo "</div>";

// Test 5: Show Sample Data
echo "<div class='space-y-2 mt-6'>";
echo "<h2 class='text-xl font-bold text-white'>5️⃣ Student Records (Sample)</h2>";

$result = $conn->query("SELECT COUNT(*) as total FROM students");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='bg-blue-500 bg-opacity-20 border border-blue-500 rounded p-4'>";
    echo "<p class='text-blue-300'>Total Students: <strong>" . $row['total'] . "</strong></p>";
    echo "</div>";
    
    // Show latest records
    $latestResult = $conn->query("SELECT id, full_name, age, ruwayat, created_at FROM students ORDER BY created_at DESC LIMIT 5");
    if ($latestResult && $latestResult->num_rows > 0) {
        echo "<div class='bg-slate-700 rounded p-4 mt-4 overflow-x-auto'>";
        echo "<table class='w-full text-sm text-gray-300'>";
        echo "<tr class='border-b border-slate-600'><th class='text-left py-2'>ID</th><th class='text-left py-2'>Name</th><th class='text-left py-2'>Age</th><th class='text-left py-2'>Ruwayat</th><th class='text-left py-2'>Date</th></tr>";
        
        while ($record = $latestResult->fetch_assoc()) {
            echo "<tr class='border-b border-slate-600'>";
            echo "<td class='py-2'>" . htmlspecialchars($record['id']) . "</td>";
            echo "<td class='py-2'>" . htmlspecialchars($record['full_name']) . "</td>";
            echo "<td class='py-2'>" . htmlspecialchars($record['age']) . "</td>";
            echo "<td class='py-2'>" . htmlspecialchars($record['ruwayat']) . "</td>";
            echo "<td class='py-2'>" . htmlspecialchars($record['created_at']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    }
}
echo "</div>";

$conn->close();
?>

            </div>

            <div class="bg-slate-700 p-6 border-t border-slate-600">
                <h3 class="text-lg font-bold text-white mb-4">📋 Next Steps:</h3>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <span class="text-green-400 font-bold">1.</span>
                        <div>
                            <p class="text-white font-semibold">Fill out the registration form</p>
                            <p class="text-gray-400 text-sm"><a href="../register.php" class="text-green-400 hover:text-green-300">Go to Register</a></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-green-400 font-bold">2.</span>
                        <div>
                            <p class="text-white font-semibold">Login as admin to view submissions</p>
                            <p class="text-gray-400 text-sm"><a href="../admin/login.php" class="text-green-400 hover:text-green-300">Go to Admin Login</a></p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-green-400 font-bold">3.</span>
                        <div>
                            <p class="text-white font-semibold">Check PhpMyAdmin to view all data</p>
                            <p class="text-gray-400 text-sm"><a href="http://localhost/phpmyadmin/" class="text-green-400 hover:text-green-300" target="_blank">Go to PhpMyAdmin</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

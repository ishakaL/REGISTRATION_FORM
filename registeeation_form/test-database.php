<?php
/**
 * Database Connection Test
 */

require_once 'config/db.php';

echo "<!DOCTYPE html>";
echo "<html><head><meta charset='UTF-8'><title>Database Test</title>";
echo "<script src='https://cdn.tailwindcss.com'></script></head>";
echo "<body class='bg-slate-900 text-white p-8'>";
echo "<div class='max-w-2xl mx-auto'>";

// Test 1: Connection
echo "<h2 class='text-2xl font-bold mb-4'>🔍 Database Test Results</h2>";

if ($conn->connect_error) {
    echo "<div class='bg-red-600 p-4 rounded mb-4'>";
    echo "❌ <strong>Connection Failed:</strong> " . htmlspecialchars($conn->connect_error);
    echo "</div>";
    exit;
} else {
    echo "<div class='bg-green-600 p-4 rounded mb-4'>";
    echo "✅ <strong>Database Connected!</strong> Using database: <code>" . htmlspecialchars(DB_NAME) . "</code>";
    echo "</div>";
}

// Test 2: Check if students table exists
echo "<h3 class='text-xl font-bold mt-6 mb-3'>Table Status</h3>";
$result = $conn->query("SHOW TABLES LIKE 'students'");

if ($result && $result->num_rows > 0) {
    echo "<div class='bg-green-600 p-4 rounded mb-4'>";
    echo "✅ <strong>Students table exists!</strong>";
    echo "</div>";
    
    // Show table structure
    $columns = $conn->query("DESCRIBE students");
    echo "<div class='bg-slate-800 p-4 rounded border border-slate-700 mb-4'>";
    echo "<strong>Table Structure:</strong>";
    echo "<table class='w-full mt-2 text-sm'>";
    while ($col = $columns->fetch_assoc()) {
        echo "<tr class='border-b border-slate-700'>";
        echo "<td class='py-2'><code>" . htmlspecialchars($col['Field']) . "</code></td>";
        echo "<td class='py-2'>" . htmlspecialchars($col['Type']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
} else {
    echo "<div class='bg-red-600 p-4 rounded mb-4'>";
    echo "❌ <strong>Students table does NOT exist!</strong>";
    echo "<p class='mt-2'>Run this first: <a href='setup-database.php' class='underline'>setup-database.php</a></p>";
    echo "</div>";
    exit;
}

// Test 3: Check if we can insert data
echo "<h3 class='text-xl font-bold mt-6 mb-3'>Insert Test</h3>";

$testName = 'Test User ' . date('His');
$testAge = 20;
$testSchool = 'Test School';
$testRuwayat = 'Ruwayat 1';
$testPhone = '555-1234';
$testLevel = 'Beginner';

$stmt = $conn->prepare("INSERT INTO students (full_name, age, school, ruwayat, phone, memorization_level, status, payment_status) 
                        VALUES (?, ?, ?, ?, ?, ?, 'pending', 'unpaid')");

if (!$stmt) {
    echo "<div class='bg-red-600 p-4 rounded mb-4'>";
    echo "❌ <strong>Prepare Error:</strong> " . htmlspecialchars($conn->error);
    echo "</div>";
} else {
    $stmt->bind_param('sisss', $testName, $testAge, $testSchool, $testRuwayat, $testPhone, $testLevel);
    
    if ($stmt->execute()) {
        echo "<div class='bg-green-600 p-4 rounded mb-4'>";
        echo "✅ <strong>Test Insert Successful!</strong>";
        echo "<p class='mt-2'>Inserted: <code>" . htmlspecialchars($testName) . "</code></p>";
        echo "</div>";
    } else {
        echo "<div class='bg-red-600 p-4 rounded mb-4'>";
        echo "❌ <strong>Execute Error:</strong> " . htmlspecialchars($stmt->error);
        echo "</div>";
    }
    $stmt->close();
}

// Test 4: Show sample data
echo "<h3 class='text-xl font-bold mt-6 mb-3'>Current Records in Database</h3>";
$result = $conn->query("SELECT id, full_name, age, ruwayat, created_at FROM students ORDER BY created_at DESC LIMIT 10");

if ($result && $result->num_rows > 0) {
    echo "<div class='bg-slate-800 p-4 rounded border border-slate-700'>";
    echo "<table class='w-full text-sm'>";
    echo "<tr class='border-b border-slate-700'><th class='py-2 text-left'>ID</th><th class='py-2 text-left'>Name</th><th class='py-2 text-left'>Age</th><th class='py-2 text-left'>Ruwayat</th><th class='py-2 text-left'>Created</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr class='border-b border-slate-700'>";
        echo "<td class='py-2'>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td class='py-2'>" . htmlspecialchars($row['full_name']) . "</td>";
        echo "<td class='py-2'>" . htmlspecialchars($row['age']) . "</td>";
        echo "<td class='py-2'>" . htmlspecialchars($row['ruwayat']) . "</td>";
        echo "<td class='py-2'>" . htmlspecialchars($row['created_at']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
} else {
    echo "<div class='bg-yellow-600 p-4 rounded'>";
    echo "⚠️ No records found in database";
    echo "</div>";
}

$conn->close();

echo "</div></body></html>";
?>

<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

// Prepare dashboard data
$query = "SELECT COUNT(*) as total FROM students";
$result = $conn->query($query);
$total_students = $result->fetch_assoc()['total'];

$query = "SELECT COUNT(*) as pending FROM students WHERE status = 'pending'";
$result = $conn->query($query);
$pending_students = $result->fetch_assoc()['pending'];

$query = "SELECT COUNT(*) as approved FROM students WHERE status = 'approved'";
$result = $conn->query($query);
$approved_students = $result->fetch_assoc()['approved'];

$query = "SELECT COUNT(*) as paid FROM students WHERE payment_status = 'paid'";
$result = $conn->query($query);
$paid_students = $result->fetch_assoc()['paid'];

$query = "SELECT COUNT(*) as unpaid FROM students WHERE payment_status = 'unpaid'";
$result = $conn->query($query);
$unpaid_students = $result->fetch_assoc()['unpaid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Qur'anic Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900">
    <!-- Navigation Bar -->
    <nav class="bg-gradient-to-r from-purple-700 to-purple-800 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-4 justify-between items-start md:flex-row md:items-center">
            <div class="flex items-center gap-3">
                <div class="text-white text-2xl font-bold">📖</div>
                <h1 class="text-white text-2xl font-bold">Admin Dashboard</h1>
            </div>
            <div class="flex flex-col gap-3 items-start md:flex-row md:items-center md:gap-6">
                <span class="text-purple-200 font-semibold">
                    Welcome, <span class="text-white"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                </span>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-10">
        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
            <!-- Total Students -->
            <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg p-6 text-white shadow-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-blue-100 text-sm">Total Students</p>
                        <p class="text-4xl font-bold"><?php echo $total_students; ?></p>
                    </div>
                    <div class="text-4xl opacity-30">👥</div>
                </div>
            </div>

            <!-- Pending -->
            <div class="bg-gradient-to-br from-yellow-600 to-yellow-700 rounded-lg p-6 text-white shadow-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-yellow-100 text-sm">Pending Review</p>
                        <p class="text-4xl font-bold"><?php echo $pending_students; ?></p>
                    </div>
                    <div class="text-4xl opacity-30">⏳</div>
                </div>
            </div>

            <!-- Approved -->
            <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-lg p-6 text-white shadow-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-green-100 text-sm">Approved</p>
                        <p class="text-4xl font-bold"><?php echo $approved_students; ?></p>
                    </div>
                    <div class="text-4xl opacity-30">✓</div>
                </div>
            </div>

            <!-- Paid -->
            <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg p-6 text-white shadow-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-purple-100 text-sm">Payment Received</p>
                        <p class="text-4xl font-bold"><?php echo $paid_students; ?></p>
                    </div>
                    <div class="text-4xl opacity-30">💰</div>
                </div>
            </div>

            <!-- Unpaid -->
            <div class="bg-gradient-to-br from-red-600 to-red-700 rounded-lg p-6 text-white shadow-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-red-100 text-sm">Pending Payment</p>
                        <p class="text-4xl font-bold"><?php echo $unpaid_students; ?></p>
                    </div>
                    <div class="text-4xl opacity-30">❌</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <a href="students.php" class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center gap-2">
                <span text-2xl>👥</span> View All Students
            </a>
            <a href="students.php?filter=pending" class="bg-gradient-to-r from-yellow-600 to-yellow-700 hover:from-yellow-700 hover:to-yellow-800 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center gap-2">
                <span text-2xl>⏳</span> Review Pending
            </a>
            <a href="students.php?filter=approved" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center gap-2">
                <span text-2xl>✓</span> View Approved
            </a>
        </div>

        <!-- Quick Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-700">
                <h2 class="text-2xl font-bold text-white mb-6">Quick Actions</h2>
                <div class="space-y-3">
                    <button onclick="window.location.href='students.php'" class="w-full text-left bg-slate-700 hover:bg-slate-600 text-white p-4 rounded-lg transition flex items-center gap-3">
                        <span>📋</span>
                        <span>View Student List</span>
                    </button>
                    <button onclick="window.location.href='students.php?filter=pending'" class="w-full text-left bg-slate-700 hover:bg-slate-600 text-white p-4 rounded-lg transition flex items-center gap-3">
                        <span>🔍</span>
                        <span>Review Applications</span>
                    </button>
                    <button onclick="window.location.href='students.php?sort=created_at'" class="w-full text-left bg-slate-700 hover:bg-slate-600 text-white p-4 rounded-lg transition flex items-center gap-3">
                        <span>📅</span>
                        <span>Latest Registrations</span>
                    </button>
                </div>
            </div>

            <!-- System Info -->
            <div class="bg-slate-800 rounded-lg shadow-lg p-6 border border-slate-700">
                <h2 class="text-2xl font-bold text-white mb-6">System Information</h2>
                <div class="space-y-3 text-gray-300">
                    <div class="flex justify-between items-center pb-3 border-b border-slate-700">
                        <span>Database Status:</span>
                        <span class="text-green-400 font-semibold">Connected ✓</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-700">
                        <span>Admin User:</span>
                        <span class="text-white font-semibold"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-700">
                        <span>Current Date:</span>
                        <span class="text-white font-semibold"><?php echo date('F j, Y'); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Current Time:</span>
                        <span class="text-white font-semibold"><?php echo date('H:i:s'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-800 text-gray-400 py-8 px-4 border-t border-slate-700 mt-20">
        <div class="max-w-6xl mx-auto text-center">
            <p>&copy; 2026 Qur'anic Memorization Portal. Admin Panel.</p>
        </div>
    </footer>
</body>
</html>

<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';

// FIX: The duration field was not appearing in the Student Management table because:
// 1. The SQL query already fetches all columns including 'duration' with SELECT *
// 2. However, the table header and row cells did not include a column for duration
// 3. This fix adds the "Duration" header and displays the duration value in each row
// 4. The duration data is already stored in the database and fetched correctly

// Get filter and search parameters
$filter = $_GET['filter'] ?? 'all';
$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'created_at';

// Build query
$query = "SELECT * FROM students WHERE 1=1";
$params = [];
$types = '';

// Apply filter
if ($filter === 'pending') {
    $query .= " AND status = 'pending'";
} elseif ($filter === 'approved') {
    $query .= " AND status = 'approved'";
} elseif ($filter === 'rejected') {
    $query .= " AND status = 'rejected'";
} elseif ($filter === 'paid') {
    $query .= " AND payment_status = 'paid'";
} elseif ($filter === 'unpaid') {
    $query .= " AND payment_status = 'unpaid'";
}

// Apply search
if (!empty($search)) {
    $query .= " AND (full_name LIKE ? OR phone LIKE ? OR school LIKE ?)";
    $searchTerm = "%{$search}%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
    $types .= 'sss';
}

// Apply sorting
if ($sort === 'name') {
    $query .= " ORDER BY full_name ASC";
} elseif ($sort === 'status') {
    $query .= " ORDER BY status ASC";
} elseif ($sort === 'payment') {
    $query .= " ORDER BY payment_status ASC";
} else {
    $query .= " ORDER BY created_at DESC";
}

// Execute query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$students = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management - Qur'anic Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900">
    <!-- Navigation Bar -->
    <nav class="bg-gradient-to-r from-purple-700 to-purple-800 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-4 justify-between items-start md:flex-row md:items-center">
            <div class="flex items-center gap-3">
                <div class="text-white text-2xl font-bold">📖</div>
                <h1 class="text-white text-2xl font-bold">Student Management</h1>
            </div>
            <div class="flex flex-col gap-3 items-start md:flex-row md:items-center md:gap-4">
                <a href="dashboard.php" class="text-purple-200 hover:text-white transition">← Dashboard</a>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-10">
        <!-- Search and Filter Section -->
        <div class="bg-slate-800 rounded-lg shadow-lg p-6 mb-8 border border-slate-700">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-4">
                <!-- Search Bar -->
                <form method="GET" action="" class="md:col-span-2">
                    <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <input type="text" name="search" placeholder="Search by name, phone, or school..." value="<?php echo htmlspecialchars($search); ?>"
                               class="flex-1 px-4 py-2 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 border border-slate-600 w-full">
                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition w-full sm:w-auto">
                            Search
                        </button>
                    </div>
                </form>

                <!-- Filter Buttons -->
                <div class="flex flex-wrap gap-2">
                    <a href="students.php" class="<?php echo $filter === 'all' ? 'bg-purple-600' : 'bg-slate-700 hover:bg-slate-600'; ?> text-white font-bold py-2 px-3 rounded-lg transition text-sm">
                        All (<?php echo count($students); ?>)
                    </a>
                    <a href="students.php?filter=pending" class="<?php echo $filter === 'pending' ? 'bg-yellow-600' : 'bg-slate-700 hover:bg-slate-600'; ?> text-white font-bold py-2 px-3 rounded-lg transition text-sm">
                        Pending
                    </a>
                </div>

                <!-- Sort Buttons -->
                <div class="flex flex-wrap gap-2">
                    <select onchange="location.href = 'students.php?filter=<?php echo urlencode($filter); ?>&search=<?php echo urlencode($search); ?>&sort=' + this.value"
                            class="w-full px-4 py-2 rounded-lg bg-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-purple-500 border border-slate-600 sm:w-auto">
                        <option value="created_at" <?php echo $sort === 'created_at' ? 'selected' : ''; ?>>Latest</option>
                        <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name</option>
                        <option value="status" <?php echo $sort === 'status' ? 'selected' : ''; ?>>Status</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Students Table -->
        <div class="bg-slate-800 rounded-lg shadow-lg overflow-hidden border border-slate-700">
            <?php if (empty($students)): ?>
                <div class="p-8 text-center text-gray-400">
                    <p class="text-lg">No students found matching your criteria.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-sm sm:text-base">
                        <thead class="bg-slate-700 border-b border-slate-600">
                            <tr>
                                <th class="px-6 py-3 text-left text-white font-semibold">Name</th>
                                <th class="px-6 py-3 text-left text-white font-semibold">Age</th>
                                <th class="px-6 py-3 text-left text-white font-semibold">School</th>
                                <th class="px-6 py-3 text-left text-white font-semibold">Phone</th>
                                <th class="px-6 py-3 text-left text-white font-semibold">Level</th>
                                <!-- FIX: Added Duration column header to display the duration field in the student management table -->
                                <th class="px-6 py-3 text-left text-white font-semibold">Duration</th>
                                <th class="px-6 py-3 text-center text-white font-semibold">Status</th>
                                <th class="px-6 py-3 text-center text-white font-semibold">Payment</th>
                                <th class="px-6 py-3 text-center text-white font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr class="border-b border-slate-700 hover:bg-slate-700 transition">
                                    <td class="px-6 py-3 text-white font-semibold">
                                        <?php echo htmlspecialchars($student['full_name']); ?>
                                    </td>
                                    <td class="px-6 py-3 text-gray-300">
                                        <?php echo $student['age']; ?>
                                    </td>
                                    <td class="px-6 py-3 text-gray-300">
                                        <?php echo htmlspecialchars($student['school']); ?>
                                    </td>
                                    <td class="px-6 py-3 text-gray-300">
                                        <?php echo htmlspecialchars($student['phone']); ?>
                                    </td>
                                    <td class="px-6 py-3 text-gray-300">
                                        <?php echo htmlspecialchars($student['memorization_level']); ?>
                                    </td>
                                    <!-- FIX: Added Duration column data to display the student's duration value in the table row -->
                                    <td class="px-6 py-3 text-gray-300">
                                        <?php echo htmlspecialchars($student['duration']); ?>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                                            <?php 
                                            if ($student['status'] === 'approved') echo 'bg-green-600 text-white';
                                            elseif ($student['status'] === 'rejected') echo 'bg-red-600 text-white';
                                            else echo 'bg-yellow-600 text-white';
                                            ?>">
                                            <?php echo ucfirst($student['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                                            <?php echo $student['payment_status'] === 'paid' ? 'bg-green-600 text-white' : 'bg-red-600 text-white'; ?>">
                                            <?php echo ucfirst($student['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        <div class="flex flex-wrap gap-2 justify-center">
                                            <button onclick="viewDetails(<?php echo $student['id']; ?>)" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded transition text-sm">
                                                View
                                            </button>
                                            <?php if ($student['status'] !== 'approved'): ?>
                                                <button onclick="approveStudent(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['full_name']); ?>')" class="bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded transition text-sm">
                                                    Approve
                                                </button>
                                            <?php endif; ?>
                                            <?php if ($student['status'] !== 'rejected'): ?>
                                                <button onclick="rejectStudent(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['full_name']); ?>')" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1 px-3 rounded transition text-sm">
                                                    Reject
                                                </button>
                                            <?php endif; ?>
                                            <?php if ($student['payment_status'] !== 'paid'): ?>
                                                <button onclick="markPaid(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['full_name']); ?>')" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-1 px-3 rounded transition text-sm">
                                                    Pay
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Student Details Modal (Hidden by default) -->
    <div id="detailsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-slate-800 rounded-lg shadow-2xl max-w-2xl w-full border border-slate-700">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-white">Student Details</h2>
                <button onclick="closeModal()" class="text-2xl text-white hover:text-purple-200">×</button>
            </div>
            <div id="detailsContent" class="p-6"></div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-800 text-gray-400 py-8 px-4 border-t border-slate-700 mt-20">
        <div class="max-w-6xl mx-auto text-center">
            <p>&copy; 2026 Qur'anic Memorization Portal. Student Management System.</p>
        </div>
    </footer>

    <!-- JavaScript Functions -->
    <script>
        function viewDetails(studentId) {
            fetch('students.php?action=get_details&id=' + studentId)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('detailsContent').innerHTML = html;
                    document.getElementById('detailsModal').classList.remove('hidden');
                })
                .catch(error => alert('Error loading details'));
        }

        function closeModal() {
            document.getElementById('detailsModal').classList.add('hidden');
        }

        function approveStudent(studentId, name) {
            if (confirm('Approve application for ' + name + '?')) {
                fetch('update-status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'student_id=' + studentId + '&status=approved'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Student approved successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        function rejectStudent(studentId, name) {
            if (confirm('Reject application for ' + name + '?')) {
                fetch('update-status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'student_id=' + studentId + '&status=rejected'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Student rejected!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        function markPaid(studentId, name) {
            if (confirm('Mark payment as received for ' + name + '?')) {
                fetch('mark-paid.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'student_id=' + studentId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Payment marked successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
    </script>

    <?php
    // Handle AJAX requests for student details
    if ($_GET['action'] ?? '' === 'get_details') {
        $student_id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param('i', $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($student = $result->fetch_assoc()) {
            ?>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-400 text-sm">Full Name</p>
                        <p class="text-white font-semibold"><?php echo htmlspecialchars($student['full_name']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Age</p>
                        <p class="text-white font-semibold"><?php echo $student['age']; ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">School</p>
                        <p class="text-white font-semibold"><?php echo htmlspecialchars($student['school']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Ruwayat</p>
                        <p class="text-white font-semibold"><?php echo htmlspecialchars($student['ruwayat']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Phone</p>
                        <p class="text-white font-semibold"><?php echo htmlspecialchars($student['phone']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Memorization Level</p>
                        <p class="text-white font-semibold"><?php echo htmlspecialchars($student['memorization_level']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Status</p>
                        <p class="text-white font-semibold"><?php echo ucfirst($student['status']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Payment Status</p>
                        <p class="text-white font-semibold"><?php echo ucfirst($student['payment_status']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Registered On</p>
                        <p class="text-white font-semibold"><?php echo date('F j, Y H:i', strtotime($student['created_at'])); ?></p>
                    </div>
                </div>
            </div>
            <?php
        }
        $stmt->close();
        exit;
    }
    ?>
</body>
</html>

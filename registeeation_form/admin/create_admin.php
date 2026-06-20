<?php
session_start();

$message = '';
$success = false;

// Handle admin creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/db.php';
    
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Validate inputs
    if (empty($username) || empty($email) || empty($password)) {
        $message = 'All fields are required';
    } elseif (strlen($username) < 3) {
        $message = 'Username must be at least 3 characters';
    } elseif (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email format';
    } else {
        // Hash password securely before storing
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Use prepared statement for secure database insertion
        $stmt = $conn->prepare("INSERT INTO admins (username, email, password) VALUES (?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param('sss', $username, $email, $hashedPassword);
            
            if ($stmt->execute()) {
                $message = 'Admin account created successfully! You can now login.';
                $success = true;
                // Clear form fields
                $username = '';
                $email = '';
                $password = '';
            } else {
                // Check for duplicate username
                if (strpos($stmt->error, 'Duplicate entry') !== false) {
                    $message = 'Username already exists. Please choose a different username.';
                } else {
                    $message = 'Error creating admin account: ' . $stmt->error;
                }
            }
            $stmt->close();
        } else {
            $message = 'Database error. Please try again.';
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account - Qur'anic Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Navigation Bar -->
    <nav class="bg-green-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="text-white text-2xl font-bold">📖</div>
                <h1 class="text-white text-2xl font-bold">Qur'anic Portal</h1>
            </div>
            <div class="flex gap-4">
                <a href="../index.php" class="text-white font-semibold hover:text-green-100 transition">Home</a>
                <a href="../register.php" class="text-white font-semibold hover:text-green-100 transition">Register</a>
                <a href="login.php" class="text-white font-semibold hover:text-green-100 transition">Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Create Admin Section -->
    <section class="min-h-screen flex items-center justify-center px-4 py-20">
        <div class="w-full max-w-md">
            <!-- Create Admin Card -->
            <div class="bg-slate-800 rounded-xl shadow-2xl overflow-hidden border border-slate-700">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-8 text-center">
                    <div class="text-4xl mb-3">👤</div>
                    <h1 class="text-3xl font-bold text-white">Create Admin Account</h1>
                    <p class="text-blue-100 mt-2">Secure Admin Registration</p>
                </div>

                <!-- Form -->
                <div class="p-8">
                    <?php if ($message): ?>
                        <div class="<?php echo $success ? 'bg-green-500 border-green-500' : 'bg-red-500 border-red-500'; ?> bg-opacity-10 border rounded-lg p-4 mb-6">
                            <p class="<?php echo $success ? 'text-green-400' : 'text-red-400'; ?> font-semibold"><?php echo htmlspecialchars($message); ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="space-y-6">
                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-white font-semibold mb-2">Username</label>
                            <input type="text" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($username ?? ''); ?>"
                                   class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-slate-600"
                                   placeholder="Enter username (min 3 characters)" required autofocus>
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-white font-semibold mb-2">Email</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                   class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-slate-600"
                                   placeholder="Enter email address" required>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-white font-semibold mb-2">Password</label>
                            <input type="password" id="password" name="password" 
                                   class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-slate-600"
                                   placeholder="Enter password (min 6 characters)" required>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-105">
                            Create Admin Account
                        </button>
                    </form>

                    <!-- Info -->
                    <div class="mt-8 bg-slate-700 rounded-lg p-4 text-sm">
                        <p class="text-gray-300 mb-2 font-semibold">Security Features:</p>
                        <ul class="text-gray-400 text-xs space-y-1">
                            <li>✓ Passwords are securely hashed using bcrypt</li>
                            <li>✓ Prepared statements prevent SQL injection</li>
                            <li>✓ Input validation on all fields</li>
                            <li>✓ Only hashed passwords stored in database</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-6">
                <a href="../index.php" class="text-gray-400 hover:text-gray-300 transition">← Back to Home</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-gray-400 py-8 px-4 border-t border-slate-700 fixed bottom-0 w-full">
        <div class="text-center text-sm">
            <p>&copy; 2026 Qur'anic Memorization Portal - Secure Admin Creation</p>
        </div>
    </footer>
</body>
</html>

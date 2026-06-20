<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/db.php';
    
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Validate inputs
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required';
    } else {
        // Prepare statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
        
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $admin = $result->fetch_assoc();
                
                // Verify password using hashed passwords stored in the database.
                if (password_verify($password, $admin['password'])) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'Invalid credentials';
                }
            } else {
                $error = 'Invalid credentials';
            }
            $stmt->close();
        } else {
            $error = 'Database error. Please try again.';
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
    <title>Admin Login - Qur'anic Portal</title>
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
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="min-h-screen flex items-center justify-center px-4 py-20">
        <div class="w-full max-w-md">
            <!-- Login Card -->
            <div class="bg-slate-800 rounded-xl shadow-2xl overflow-hidden border border-slate-700">
                <!-- Header -->
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-8 py-8 text-center">
                    <div class="text-4xl mb-3">🔐</div>
                    <h1 class="text-3xl font-bold text-white">Admin Login</h1>
                    <p class="text-purple-100 mt-2">Secure Portal Access</p>
                </div>

                <!-- Form -->
                <div class="p-8">
                    <?php if ($error): ?>
                        <div class="bg-red-500 bg-opacity-10 border border-red-500 rounded-lg p-4 mb-6">
                            <p class="text-red-400 font-semibold"><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="space-y-6">
                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-white font-semibold mb-2">Username</label>
                            <input type="text" id="username" name="username" 
                                   class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 border border-slate-600"
                                   placeholder="Enter your username" required autofocus>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-white font-semibold mb-2">Password</label>
                            <input type="password" id="password" name="password" 
                                   class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 border border-slate-600"
                                   placeholder="Enter your password" required>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="remember" name="remember" class="accent-purple-600">
                            <label for="remember" class="text-gray-300 text-sm">Remember me</label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-105">
                            Sign In
                        </button>
                    </form>

                    <!-- Demo Info -->
                    <div class="mt-8 bg-slate-700 rounded-lg p-4 text-sm">
                        <p class="text-gray-300 mb-2 font-semibold">Demo Credentials:</p>
                        <p class="text-gray-400">Username: <span class="text-green-400 font-mono">admin</span></p>
                        <p class="text-gray-400">Password: <span class="text-green-400 font-mono">admin123</span></p>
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
            <p>&copy; 2026 Qur'anic Memorization Portal Admin Panel</p>
        </div>
    </footer>
</body>
</html>

<?php
session_start();

// Handle registration form submission before any HTML output so header redirects work properly.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'config/db.php';

    // Sanitize inputs
    $fullName = trim($_POST['full_name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $school = trim($_POST['school'] ?? '');
    $ruwayat = trim($_POST['ruwayat'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $memorization_level = trim($_POST['memorization_level'] ?? '');
    // Sanitize duration: only allow predefined options to prevent injection.
    $duration = ($_POST['duration'] ?? '') === 'Morning (Fri, Sat, Sun 9AM-12PM)' ? 'Morning (Fri, Sat, Sun 9AM-12PM)' : (($_POST['duration'] ?? '') === 'Evening (Wed, Thu, Fri 3PM-6PM)' ? 'Evening (Wed, Thu, Fri 3PM-6PM)' : '');

    // Server-side validation
    $errors = [];

    if (empty($fullName)) {
        $errors[] = 'Full Name is required';
    } elseif (strlen($fullName) < 3 || strlen($fullName) > 100) {
        $errors[] = 'Full Name must be between 3 and 100 characters';
    }

    if ($age < 18 || $age > 100) {
        $errors[] = 'Age must be between 18 and 100';
    }

    if (empty($school)) {
        $errors[] = 'School/Institute is required';
    } elseif (strlen($school) > 100) {
        $errors[] = 'School name too long';
    }

    if (empty($ruwayat)) {
        $errors[] = 'Ruwayat is required';
    }

    if (empty($phone)) {
        $errors[] = 'Phone Number is required';
    } elseif (!preg_match('/^[0-9\+\-\s\(\)]+$/', $phone)) {
        $errors[] = 'Invalid phone number format';
    }

    if (empty($memorization_level)) {
        $errors[] = 'Memorization Level is required';
    }

    if (empty($duration)) {
        $errors[] = 'Duration/Schedule is required';
    }

    // If validation fails, show errors and redirect back
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: register.php');
        exit;
    }

    // Prepare and execute insert statement
    $stmt = $conn->prepare("INSERT INTO students (full_name, age, school, ruwayat, phone, memorization_level, duration, status, payment_status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'unpaid', NOW())");

    if ($stmt) {
        // Bind parameters: 7 placeholders with 7 values.
        $stmt->bind_param('sisssss', $fullName, $age, $school, $ruwayat, $phone, $memorization_level, $duration);

        if ($stmt->execute()) {
            // Success - redirect to success page
            header('Location: success.php');
            exit;
        } else {
            // Database error - show actual error
            $_SESSION['db_error'] = 'Error registering student: ' . $stmt->error;
            header('Location: register.php');
            exit;
        }
        $stmt->close();
    } else {
        // Prepare error - show actual error
        $_SESSION['db_error'] = 'Database error: ' . $conn->error;
        header('Location: register.php');
        exit;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Qur'anic Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Navigation Bar -->
    <nav class="bg-green-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-4 justify-between items-start md:flex-row md:items-center">
            <div class="flex items-center gap-3">
                <div class="text-white text-2xl font-bold">📖</div>
                <h1 class="text-white text-2xl font-bold">Qur'anic Portal</h1>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="index.php" class="text-white font-semibold hover:text-green-100 transition">Home</a>
                <a href="register.php" class="text-white font-semibold hover:text-green-100 transition">Register</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="min-h-screen flex items-center justify-center px-4 py-16 sm:py-20">
        <div class="w-full max-w-2xl mx-auto px-2 sm:px-4">
            <!-- Card Container -->
            <div class="bg-slate-800 rounded-xl shadow-2xl overflow-hidden border border-slate-700">
                <!-- Header -->
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-8 py-8">
                    <h1 class="text-4xl font-bold text-white mb-2">Student Registration</h1>
                    <p class="text-green-100">Join our 6-week Intensive plan to learn the 7 Qira'at + Ash-Shatibiyyah</p>
                </div>

                <!-- Form -->
                <form id="registrationForm" method="POST" action="" class="p-8 space-y-6">
                    <!-- Error Message Container -->
                    <div id="errorContainer">
                        <?php
                        if (isset($_SESSION['errors']) && is_array($_SESSION['errors'])) {
                            echo '<div class="bg-red-500 bg-opacity-10 border border-red-500 rounded-lg p-4 mb-4">';
                            echo '<h3 class="text-red-400 font-semibold mb-2">Please fix the following errors:</h3>';
                            echo '<ul class="text-red-300 text-sm list-disc list-inside">';
                            foreach ($_SESSION['errors'] as $errorItem) {
                                echo '<li>' . htmlspecialchars($errorItem) . '</li>';
                            }
                            echo '</ul>';
                            echo '</div>';
                            unset($_SESSION['errors']);
                        }

                        if (isset($_SESSION['db_error'])) {
                            echo '<div class="bg-red-500 bg-opacity-10 border border-red-500 rounded-lg p-4 mb-4">';
                            echo '<h3 class="text-red-400 font-semibold mb-2">Database Error:</h3>';
                            echo '<p class="text-red-300 text-sm">' . htmlspecialchars($_SESSION['db_error']) . '</p>';
                            echo '</div>';
                            unset($_SESSION['db_error']);
                        }
                        ?>
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label for="fullName" class="block text-white font-semibold mb-2">Full Name *</label>
                        <input type="text" id="fullName" name="full_name" 
                               class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
                               placeholder="Enter your full name" required>
                        <span class="error-message text-red-400 text-sm mt-1 hidden"></span>
                    </div>

                    <!-- Age -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="age" class="block text-white font-semibold mb-2">Age *</label>
                            <input type="number" id="age" name="age" min="18" max="100"
                                   class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
                                   placeholder="Must be 18 or older" required>
                            <span class="error-message text-red-400 text-sm mt-1 hidden"></span>
                        </div>

                        <!-- School -->
                        <div>
                            <label for="school" class="block text-white font-semibold mb-2">School/Institute *</label>
                            <input type="text" id="school" name="school" 
                                   class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
                                   placeholder="Your school or institute" required>
                            <span class="error-message text-red-400 text-sm mt-1 hidden"></span>
                        </div>
                    </div>

                    <!-- Ruwayat -->
                    <div>
                        <label for="ruwayat" class="block text-white font-semibold mb-2">Ruwayat (Program Track) *</label>
                        <input type="text" id="ruwayat" name="ruwayat" 
                               class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
                               placeholder="Enter your Ruwayat" required>
                        <span class="error-message text-red-400 text-sm mt-1 hidden"></span>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="phone" class="block text-white font-semibold mb-2">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" 
                               class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
                               placeholder="Your contact number" required>
                        <span class="error-message text-red-400 text-sm mt-1 hidden"></span>
                    </div>

                    <!-- Memorization Level -->
                    <div>
                        <label for="memorization_level" class="block text-white font-semibold mb-2">Current Memorization Level *</label>
                        <select id="memorization_level" name="memorization_level" 
                                class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
                                required>
                            <option value="">-- Select Level --</option>
                            <option value="Beginner">Beginner (0-5 Surahs)</option>
                            <option value="Intermediate">Intermediate (6-15 Surahs)</option>
                            <option value="Advanced">Advanced (16-30 Surahs)</option>
                            <option value="Expert">Expert (Juzz-based)</option>
                            <option value="Hafiz">Hafiz (Full Qur'an)</option>
                        </select>
                        <span class="error-message text-red-400 text-sm mt-1 hidden"></span>
                    </div>

                    <!-- Duration/Schedule -->
                    <div>
                        <label for="duration" class="block text-white font-semibold mb-2">Duration/Schedule *</label>
                        <p class="text-gray-400 text-sm mb-3">Select your preferred class schedule:</p>
                        <select id="duration" name="duration" 
                                class="w-full px-4 py-3 rounded-lg bg-slate-700 text-white focus:outline-none focus:ring-2 focus:ring-green-500 border border-slate-600"
                                required>
                            <option value="">-- Select Schedule --</option>
                            <option value="Morning (Fri, Sat, Sun 9AM-12PM)">Morning Classes: Friday, Saturday, Sunday (9:00 AM - 12:00 PM)</option>
                            <option value="Evening (Wed, Thu, Fri 3PM-6PM)">Evening Classes: Wednesday, Thursday, Friday (3:00 PM - 6:00 PM)</option>
                        </select>
                        <span class="error-message text-red-400 text-sm mt-1 hidden"></span>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="flex items-start gap-3">
                        <input type="checkbox" id="terms" name="terms" 
                               class="mt-1 w-4 h-4 accent-green-600" required>
                        <label for="terms" class="text-gray-300 text-sm">
                            I agree to the terms and conditions and understand that my application will be reviewed by the admin team.
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500">
                        Submit Registration
                    </button>

                    <p class="text-center text-gray-400 text-sm">
                        Already registered? <a href="index.php" class="text-green-400 hover:text-green-300">Back to Home</a>
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-gray-400 py-8 px-4 border-t border-slate-700 mt-20">
        <div class="max-w-6xl mx-auto text-center">
            <p>&copy; 2026 Qur'anic Memorization Portal. All rights reserved.</p>
        </div>
    </footer>

    <!-- JavaScript Validation -->
    <script>
        // Form validation
        document.getElementById('registrationForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Clear previous errors
            document.getElementById('errorContainer').innerHTML = '';
            document.querySelectorAll('.error-message').forEach(el => el.classList.add('hidden'));
            
            // Get form values
            const fullName = document.getElementById('fullName').value.trim();
            const age = parseInt(document.getElementById('age').value);
            const school = document.getElementById('school').value.trim();
            const ruwayat = document.getElementById('ruwayat').value;
            const phone = document.getElementById('phone').value.trim();
            const memorization_level = document.getElementById('memorization_level').value;
            const duration = document.getElementById('duration').value;
            const terms = document.getElementById('terms').checked;
            
            let hasErrors = false;
            let errors = [];
            
            // Validation
            if (!fullName) {
                errors.push('Full Name is required');
                hasErrors = true;
            }
            
            if (!age || age < 18) {
                errors.push('Age must be 18 or older');
                hasErrors = true;
            }
            
            if (!school) {
                errors.push('School/Institute is required');
                hasErrors = true;
            }
            
            if (!ruwayat) {
                errors.push('Please select a Ruwayat');
                hasErrors = true;
            }
            
            if (!phone) {
                errors.push('Phone Number is required');
                hasErrors = true;
            } else if (!/^[0-9\+\-\s\(\)]+$/.test(phone)) {
                errors.push('Invalid phone number format');
                hasErrors = true;
            }
            
            if (!memorization_level) {
                errors.push('Please select a Memorization Level');
                hasErrors = true;
            }
            
            if (!duration) {
                errors.push('Please select a Duration/Schedule');
                hasErrors = true;
            }
            
            if (!terms) {
                errors.push('You must agree to the terms and conditions');
                hasErrors = true;
            }
            
            // Display errors
            if (hasErrors) {
                const errorContainer = document.getElementById('errorContainer');
                const errorHTML = '<div class="bg-red-500 bg-opacity-10 border border-red-500 rounded-lg p-4 mb-4"><h3 class="text-red-400 font-semibold mb-2">Please fix the following errors:</h3><ul class="text-red-300 text-sm list-disc list-inside">' + 
                                  errors.map(e => '<li>' + e + '</li>').join('') + 
                                  '</ul></div>';
                errorContainer.innerHTML = errorHTML;
                return;
            }
            
            // Submit form
            this.submit();
        });
    </script>

</body>
</html>

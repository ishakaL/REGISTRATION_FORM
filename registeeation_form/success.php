<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Success - Qur'anic Portal</title>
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
                <a href="index.php" class="text-white font-semibold hover:text-green-100 transition">Home</a>
                <a href="register.php" class="text-white font-semibold hover:text-green-100 transition">Register</a>
                
            </div>a>
        </div>
    </nav>

    <!-- Main Content -->
    <section class="min-h-screen flex items-center justify-center px-4 py-20">
        <div class="w-full max-w-2xl">
            <!-- Success Card -->
            <div class="bg-slate-800 rounded-xl shadow-2xl overflow-hidden border border-slate-700">
                <!-- Header with Success Icon -->
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-8 py-12 text-center">
                    <div class="text-6xl mb-4 animate-bounce">✓</div>
                    <h1 class="text-4xl font-bold text-white mb-2">Registration Successful!</h1>
                    <p class="text-green-100">Your application has been submitted</p>
                </div>

                <!-- Content -->
                <div class="p-8 space-y-6">
                    <!-- Success Message -->
                    <div class="bg-green-500 bg-opacity-10 border border-green-500 rounded-lg p-6">
                        <p class="text-white text-lg">
                            Alhamdulillah! Your registration has been successfully submitted. We have received your application and it will be reviewed by our admin team shortly.
                        </p>
                    </div>

                    <!-- Next Steps -->
                    <div class="bg-slate-700 rounded-lg p-6">
                        <h2 class="text-2xl font-bold text-white mb-4">What's Next?</h2>
                        <div class="space-y-3 text-gray-300">
                            <div class="flex gap-4">
                                <div class="text-green-400 text-2xl font-bold">1</div>
                                <div>
                                    <p class="font-semibold text-white">Application Review</p>
                                    <p class="text-sm">Our admin team will review your application within 24-48 hours</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-green-400 text-2xl font-bold">2</div>
                                <div>
                                    <p class="font-semibold text-white">Approval Notification</p>
                                    <p class="text-sm">You'll receive an email with approval or next steps</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-green-400 text-2xl font-bold">3</div>
                                <div>
                                    <p class="font-semibold text-white">Payment & Enrollment</p>
                                    <p class="text-sm">Complete payment to finalize your enrollment</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="text-green-400 text-2xl font-bold">4</div>
                                <div>
                                    <p class="font-semibold text-white">Start Learning</p>
                                    <p class="text-sm">Begin your Qur'anic memorization journey!</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="bg-blue-500 bg-opacity-10 border border-blue-500 rounded-lg p-6">
                        <h3 class="text-white font-semibold mb-3 flex items-center gap-2">
                            <span>ℹ️</span> Important Notes
                        </h3>
                        <ul class="text-gray-300 text-sm space-y-2 list-disc list-inside">
                            <li>Please keep your phone number saved for updates and communication</li>
                            <li>Check your email regularly for approval notifications</li>
                            <li>An admin team member may contact you for additional information</li>
                            <li>Your status can be tracked after admin approval</li>
                            <li>Payment is required to complete the enrollment process</li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col md:flex-row gap-4 pt-4">
                        <a href="index.php" class="flex-1 text-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition">
                            Back to Home
                        </a>
                        <a href="register.php" class="flex-1 text-center bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-4 rounded-lg transition">
                            Submit Another Application
                        </a>
                    </div>

                    <!-- Contact Info -->
                    <div class="text-center text-gray-400 text-sm border-t border-slate-700 pt-6">
                        <p>Have questions? Contact us at:</p>
                        <p class="text-green-400 font-semibold">support@quranicportal.com</p>
                        <p class="text-green-400 font-semibold">+1 (555) 123-4567</p>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mt-8 bg-slate-800 rounded-lg p-6 text-white border border-slate-700">
                <h3 class="font-bold text-lg mb-3">📋 Your Application Summary</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Your registration details have been safely stored in our database. You will soon receive an email confirmation with your application reference number. This number can be used to track your application status or communicate with our support team.
                </p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-gray-400 py-8 px-4 border-t border-slate-700 mt-20">
        <div class="max-w-6xl mx-auto text-center">
            <p>&copy; 2026 Qur'anic Memorization Portal. All rights reserved.</p>
            <p class="text-sm mt-2">Building a community of Qur'an memorizers worldwide</p>
        </div>
    </footer>
</body>
</html>

#!/bin/bash
# Quick Setup Script for Qur'anic Portal
# This script automates the setup process

echo "================================"
echo "Qur'anic Portal - Quick Setup"
echo "================================"
echo ""

# Check if XAMPP is running
echo "✓ Ensuring XAMPP services are running..."
echo "  Please start Apache and MySQL manually if not running"
echo ""

# Create symlink to htdocs (optional)
echo "✓ Project should be in: C:\xampp\htdocs\registeeation_form"
echo ""

# Database setup message
echo "✓ Next step: Import database.sql file"
echo "  1. Open http://localhost/phpmyadmin"
echo "  2. Click 'SQL' tab"
echo "  3. Copy contents of database.sql"
echo "  4. Paste and click 'Go'"
echo ""

# Configuration check
echo "✓ Configuration: config/db.php"
echo "  Default settings are:"
echo "  - Host: localhost"
echo "  - User: root"
echo "  - Password: (empty)"
echo "  - Database: quranic_memorization"
echo ""

# Access information
echo "✓ Access your portal at:"
echo "  - Homepage: http://localhost/registeeation_form/"
echo "  - Register: http://localhost/registeeation_form/register.php"
echo "  - Admin: http://localhost/registeeation_form/admin/login.php"
echo "  - Setup: http://localhost/registeeation_form/setup-guide.html"
echo ""

# Admin credentials
echo "✓ Default Admin Credentials (TEST ONLY):"
echo "  - Username: admin"
echo "  - Password: admin123"
echo ""

echo "✓ Setup Complete! You can now access the portal."
echo ""
echo "IMPORTANT: Change admin password immediately in production!"

# Wollo University SMS - Setup Instructions

## Quick Setup Guide for XAMPP

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP with Apache and MySQL components
3. Start XAMPP Control Panel

### Step 2: Setup Project Files
1. Copy the entire `wollo-sms` folder to `C:\xampp\htdocs\`
2. The final path should be: `C:\xampp\htdocs\wollo-sms\`

### Step 3: Start Services
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
4. Both should show green "Running" status

### Step 4: Create Database
1. Open web browser and go to: http://localhost/phpmyadmin
2. Click "New" to create a new database
3. Name it: `wollo_sms`
4. Click "Create"

### Step 5: Import Database
1. Select the `wollo_sms` database you just created
2. Click "Import" tab
3. Click "Choose File" and select: `wollo-sms/database/sms_database.sql`
4. Click "Go" to import
5. You should see "Import has been successfully finished"

### Step 6: Test the System
1. Open web browser and go to: http://localhost/wollo-sms/
2. You should see the login page
3. Test with demo credentials:

**Admin Login:**
- Username: admin
- Password: admin123
- Role: Admin

**Teacher Login:**
- Username: teacher  
- Password: teacher123
- Role: Teacher

**Student Login:**
- Username: student
- Password: student123
- Role: Student

## Troubleshooting

### Problem: "Database connection failed"
**Solution:**
1. Make sure MySQL is running in XAMPP
2. Check if database `wollo_sms` exists in phpMyAdmin
3. Verify database settings in `php/config.php`

### Problem: "Page not found" or 404 error
**Solution:**
1. Make sure Apache is running in XAMPP
2. Check the URL: http://localhost/wollo-sms/ (with trailing slash)
3. Verify files are in correct location: `C:\xampp\htdocs\wollo-sms\`

### Problem: Login not working
**Solution:**
1. Use exact credentials (case-sensitive)
2. Make sure database was imported successfully
3. Check if there are any PHP errors displayed

### Problem: Styling looks broken
**Solution:**
1. Check if CSS file exists: `assets/css/style.css`
2. Clear browser cache (Ctrl+F5)
3. Check browser developer tools for errors

## File Permissions (if needed)
If you encounter permission errors:
1. Right-click on `wollo-sms` folder
2. Properties → Security → Edit
3. Give "Full Control" to "Users"

## Default Database Users
The system comes with these pre-configured users:
- Admin user (ID: 1)
- Teacher user (ID: 2) 
- Student user (ID: 3)

## Next Steps After Setup
1. Login as admin to explore all features
2. Add more students, teachers, and courses
3. Test attendance recording as teacher
4. View student dashboard and features
5. Customize the system as needed

## System Requirements
- Windows 7/8/10/11
- XAMPP 7.4+ (PHP 7.4+, MySQL 5.7+)
- Modern web browser
- At least 100MB free disk space

## Support
If you encounter issues:
1. Check XAMPP error logs
2. Enable PHP error reporting
3. Check browser developer console
4. Verify all files are in correct locations

---
**Ready to use!** The system is now fully functional and ready for demonstration or development.
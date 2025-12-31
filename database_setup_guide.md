# Rastanman University SMS - Database Setup Guide

## Quick Setup Instructions

### Step 1: Start XAMPP
1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services
3. Make sure both services show "Running" status

### Step 2: Create Database
1. Open your web browser
2. Go to `http://localhost/phpmyadmin`
3. Click "New" on the left sidebar
4. Create a new database named: `rastanman_sms`
5. Set collation to: `utf8mb4_general_ci`

### Step 3: Import Database Structure
1. Select the `rastanman_sms` database you just created
2. Click the "Import" tab
3. Click "Choose File" and select: `database/sms_database.sql`
4. Click "Go" to import the database structure and sample data

### Step 4: Verify Setup
1. Go to `http://localhost/rastanman/`
2. Try logging in with demo credentials:
   - **Admin**: username=`admin`, password=`admin123`
   - **Teacher**: username=`teacher`, password=`teacher123`
   - **Student**: username=`student`, password=`student123`

## Default Demo Credentials

The system includes built-in demo credentials that work even without database setup:

| Role | Username | Password | Full Name |
|------|----------|----------|-----------|
| Admin | admin | admin123 | System Administrator |
| Teacher | teacher | teacher123 | Biniyam Birhane MSc |
| Student | student | student123 | Student User |

## Troubleshooting

### Issue: "Database connection failed"
- **Solution**: Make sure MySQL is running in XAMPP and the database `rastanman_sms` exists

### Issue: "Table doesn't exist" errors
- **Solution**: Import the `database/sms_database.sql` file through phpMyAdmin

### Issue: Login works but dashboard shows errors
- **Solution**: The database tables may not be fully imported. Re-import the SQL file

### Issue: Can't access localhost/rastanman
- **Solution**: 
  1. Make sure Apache is running in XAMPP
  2. Verify the project folder is in `C:\xampp\htdocs\rastanman\`
  3. Try `http://localhost/rastanman/index.html`

## Project Structure
```
rastanman/
├── index.html              # Login page
├── assets/
│   ├── css/
│   │   └── modern-style.css # Modern UI styles
│   └── js/
│       └── main.js         # JavaScript functionality
├── php/
│   ├── config.php          # Database configuration
│   └── login.php           # Login handler
├── admin/
│   └── dashboard.php       # Admin dashboard
├── teacher/
│   └── dashboard.php       # Teacher dashboard
├── student/
│   └── dashboard.php       # Student dashboard
└── database/
    └── sms_database.sql    # Database structure & sample data
```

## Features Included

✅ **Modern UI Design**
- Horizontal navigation with hover effects
- Responsive design for all devices
- Glassmorphism effects and animations
- Interactive demo credential cards

✅ **User Authentication**
- Role-based access (Admin, Teacher, Student)
- Secure password hashing
- Session management

✅ **Dashboard Features**
- Real-time statistics
- System activity logs
- Quick action buttons
- Notification system

✅ **Database Integration**
- Complete user management
- Course and enrollment tracking
- Attendance recording
- Audit trail logging

## Next Steps

1. **Customize Branding**: Update university name, colors, and logos
2. **Add More Features**: Implement additional modules as needed
3. **Security**: Change default passwords in production
4. **Backup**: Regular database backups for data safety

For technical support, check the main README.md file or contact the system administrator.
# 🔐 Registration System Implementation Guide

## Overview
The Rastanman University SMS now includes a complete user registration system with enhanced security, role-based access control, and proper user management.

## 🆕 New Features Added

### 1. User Registration System
- **Self-Registration**: Students and teachers can register themselves
- **Role Selection**: Users choose between Student or Teacher roles
- **Department Assignment**: Users select their department during registration
- **Account Approval**: Admin approval required for new accounts
- **Secure Authentication**: Password hashing and validation

### 2. Enhanced Database Structure
- **Users Table**: Centralized user authentication
- **Departments Table**: Organized department management
- **Extended Profiles**: Detailed student and teacher information
- **System Logs**: Complete audit trail
- **Security Features**: Password hashing, status management

### 3. Admin User Management
- **User Approval**: Activate/deactivate user accounts
- **Role Management**: View and manage all user roles
- **Department Oversight**: Monitor department assignments
- **User Deletion**: Remove users when necessary
- **Registration Monitoring**: Track new registrations

### 4. Enhanced Security
- **Password Hashing**: Secure password storage using PHP password_hash()
- **Input Validation**: Comprehensive form validation
- **SQL Injection Protection**: Prepared statements throughout
- **Session Security**: Proper session management
- **Audit Logging**: Track all user actions

## 📋 Setup Instructions

### Step 1: Database Update
1. **Import New Database Schema**:
   ```sql
   -- Use the new database file
   mysql -u username -p rastanman_sms < database/sms_database_v2.sql
   ```

2. **Or Update Existing Database**:
   - Backup your current database
   - Run the migration scripts (if you have existing data)
   - Import the new schema

### Step 2: File Structure
The new system includes these additional files:
```
rastanman-university-sms/
├── register.php                    # Registration form
├── php/
│   ├── register_process.php       # Registration processing
│   └── login.php                  # Updated authentication
├── admin/
│   └── user_management.php        # User management panel
└── database/
    └── sms_database_v2.sql        # Updated database schema
```

### Step 3: Configuration
1. **Update Database Connection**: Ensure `php/config.php` points to the correct database
2. **Set Permissions**: Make sure the uploads directory is writable
3. **Test Registration**: Try registering a new user

## 🔑 Default Accounts

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Role**: Administrator
- **Status**: Active

### Demo Teacher Account
- **Username**: `biniyam2121`
- **Password**: `teacher123`
- **Role**: Teacher
- **Status**: Active

### Demo Student Account
- **Username**: `student`
- **Password**: `student123`
- **Role**: Student
- **Status**: Active

## 🎯 How It Works

### Registration Process
1. **User Registration**:
   - User visits `register.php`
   - Fills out registration form
   - Selects role (Student/Teacher)
   - Provides required information
   - Submits form

2. **Account Creation**:
   - System validates input
   - Creates user account with "pending" status
   - Generates unique student/teacher ID
   - Creates profile record
   - Logs the registration

3. **Admin Approval**:
   - Admin logs into system
   - Goes to User Management
   - Reviews pending registrations
   - Activates approved accounts
   - Users can now log in

### Login Process
1. **Enhanced Authentication**:
   - System checks database first
   - Falls back to demo accounts if needed
   - Verifies password hash
   - Checks account status
   - Loads user profile information
   - Creates secure session

### User Management
1. **Admin Controls**:
   - View all registered users
   - Change user status (Active/Inactive/Pending)
   - Delete user accounts
   - Monitor departments
   - View registration logs

## 🛡️ Security Features

### Password Security
- **Hashing**: All passwords are hashed using PHP's `password_hash()`
- **Verification**: Passwords verified using `password_verify()`
- **Strength Requirements**: Minimum 6 characters
- **Confirmation**: Password confirmation required

### Input Validation
- **Server-Side**: All inputs validated on the server
- **Client-Side**: JavaScript validation for better UX
- **Sanitization**: All inputs sanitized before database insertion
- **Type Checking**: Proper data type validation

### Access Control
- **Role-Based**: Users only access their role's features
- **Session Management**: Secure session handling
- **Status Checking**: Account status verified on each login
- **Audit Trail**: All actions logged for security

## 📊 Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    profile_picture VARCHAR(255) NULL
);
```

### Departments Table
```sql
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    description TEXT,
    head_teacher_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### System Logs Table
```sql
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🔧 Customization Options

### Adding New Departments
1. **Via Database**:
   ```sql
   INSERT INTO departments (name, code, description) VALUES 
   ('New Department', 'ND', 'Description of new department');
   ```

2. **Via Admin Panel**: Future enhancement for web-based department management

### Modifying Registration Fields
1. **Update `register.php`**: Add new form fields
2. **Update `register_process.php`**: Handle new fields
3. **Update Database**: Add new columns if needed

### Changing Password Requirements
1. **Client-Side**: Update JavaScript validation in `register.php`
2. **Server-Side**: Update validation in `register_process.php`

## 🚀 Usage Examples

### Student Registration
1. Visit `register.php`
2. Fill in personal information
3. Select "Student" role
4. Choose department and year of study
5. Create username and password
6. Submit registration
7. Wait for admin approval
8. Login once approved

### Teacher Registration
1. Visit `register.php`
2. Fill in personal information
3. Select "Teacher" role
4. Choose department and position
5. Add education and specialization
6. Create username and password
7. Submit registration
8. Wait for admin approval
9. Login once approved

### Admin User Management
1. Login as admin
2. Go to "User Management"
3. View all registered users
4. Change status from "Pending" to "Active"
5. Monitor user activity
6. Delete users if necessary

## 🔍 Troubleshooting

### Common Issues

**Registration Form Not Submitting**
- Check JavaScript console for errors
- Verify all required fields are filled
- Ensure passwords match
- Check terms and conditions checkbox

**Database Connection Errors**
- Verify database credentials in `php/config.php`
- Ensure database exists and is accessible
- Check MySQL service is running

**Login Issues After Registration**
- Verify account status is "Active"
- Check username and password are correct
- Ensure role matches registration

**Permission Errors**
- Check file permissions on uploads directory
- Verify web server has write access
- Check PHP error logs

## 📈 Future Enhancements

### Planned Features
- **Email Verification**: Email confirmation for new registrations
- **Password Reset**: Forgot password functionality
- **Bulk User Import**: CSV import for multiple users
- **Advanced Permissions**: Granular permission system
- **Two-Factor Authentication**: Enhanced security option

### Integration Possibilities
- **LDAP Integration**: Connect with existing directory services
- **Single Sign-On**: SSO integration
- **API Development**: REST API for mobile apps
- **Notification System**: Email/SMS notifications

## 📞 Support

For technical support or questions:
1. Check this documentation first
2. Review the troubleshooting section
3. Check system logs for errors
4. Test with demo accounts first

## 🎉 Benefits

### For Students
- **Self-Service Registration**: No need to wait for manual account creation
- **Immediate Access**: Quick registration process
- **Secure Accounts**: Personal data protection
- **Profile Management**: Complete profile control

### For Teachers
- **Professional Profiles**: Detailed academic information
- **Department Integration**: Proper department assignment
- **Course Management**: Ready for course assignments
- **Secure Access**: Role-based permissions

### For Administrators
- **User Oversight**: Complete user management
- **Security Control**: Account approval process
- **Audit Trail**: Complete activity logging
- **Scalable System**: Easy to manage growing user base

The registration system transforms the SMS from a demo system into a production-ready application with proper user management, security, and scalability.
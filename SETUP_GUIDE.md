# 🚀 Rastanman University SMS - Complete Setup Guide

This guide will walk you through setting up the Rastanman University Student Management System on your local machine and deploying it to GitHub.

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **XAMPP** (or similar LAMP/WAMP stack)
- **Git** for version control
- **GitHub account** (github.com/BiniyamBirhaneAshine)
- **Modern web browser** (Chrome, Firefox, Safari, Edge)
- **Text editor** (VS Code, Sublime Text, etc.)

## 🔧 Local Development Setup

### Step 1: Download and Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP with Apache, MySQL, and PHP components
3. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Set Up Project Files
1. Navigate to your XAMPP installation directory
2. Go to the `htdocs` folder (usually `C:\xampp\htdocs` on Windows)
3. Create a new folder named `rastanman-university-sms`
4. Copy all project files into this folder

### Step 3: Database Configuration
1. Open your web browser and go to `http://localhost/phpmyadmin`
2. Create a new database named `rastanman_sms`
3. Import the database schema:
   - Click on the `rastanman_sms` database
   - Go to the "Import" tab
   - Choose the file `database/sms_database.sql`
   - Click "Go" to import

### Step 4: Configure Database Connection
1. Open `php/config.php` in your text editor
2. Update the database credentials if needed:
   ```php
   <?php
   $servername = "localhost";
   $username = "root";        // Default XAMPP username
   $password = "";            // Default XAMPP password (empty)
   $dbname = "rastanman_sms";
   ?>
   ```

### Step 5: Test the Installation
1. Open your web browser
2. Navigate to `http://localhost/rastanman-university-sms`
3. You should see the login page
4. Test with default credentials:
   - Admin: `admin` / `admin123`
   - Teacher: `teacher` / `teacher123`
   - Student: `student` / `student123`

## 📤 GitHub Repository Setup

### Step 1: Create GitHub Repository
1. Go to [GitHub.com](https://github.com) and sign in to your account
2. Click the "+" icon in the top right corner
3. Select "New repository"
4. Fill in the repository details:
   - **Repository name**: `rastanman-university-sms`
   - **Description**: `Modern Student Management System for Rastanman University`
   - **Visibility**: Choose Public or Private
   - **Initialize**: Don't initialize with README (we already have one)
5. Click "Create repository"

### Step 2: Initialize Git in Your Project
Open terminal/command prompt in your project directory and run:

```bash
# Initialize Git repository
git init

# Add all files to staging
git add .

# Create initial commit
git commit -m "Initial commit: Rastanman University SMS with profile management system"

# Add GitHub repository as remote origin
git remote add origin https://github.com/BiniyamBirhaneAshine/rastanman-university-sms.git

# Push to GitHub
git push -u origin main
```

### Step 3: Verify Upload
1. Go to your GitHub repository page
2. Refresh the page to see all uploaded files
3. Check that the README.md displays properly with all formatting

## 🔐 Security Configuration

### Change Default Passwords
After installation, immediately change the default passwords:

1. **Admin Password**:
   - Login as admin
   - Go to profile settings
   - Change password from `admin123` to a strong password

2. **Database Security**:
   - Create a dedicated MySQL user for the application
   - Grant only necessary permissions
   - Update `php/config.php` with new credentials

3. **File Permissions**:
   ```bash
   # Set proper permissions (Linux/Mac)
   chmod 755 uploads/
   chmod 644 *.php
   chmod 600 php/config.php
   ```

## 🌐 Production Deployment

### For Web Hosting
1. **Upload Files**: Use FTP/SFTP to upload all files to your web hosting
2. **Database Setup**: Create database and import `sms_database.sql`
3. **Configuration**: Update `php/config.php` with hosting database credentials
4. **SSL Certificate**: Enable HTTPS for security
5. **File Permissions**: Set appropriate permissions for uploads directory

### Environment Variables (Recommended)
Create a `.env` file for production:
```env
DB_HOST=your_database_host
DB_NAME=rastanman_sms
DB_USER=your_database_user
DB_PASS=your_secure_password
UPLOAD_MAX_SIZE=5242880
SESSION_TIMEOUT=3600
```

## 🧪 Testing Checklist

After setup, test the following features:

### Authentication
- [ ] Admin login works
- [ ] Teacher login works  
- [ ] Student login works
- [ ] Logout functionality
- [ ] Session management

### Student Portal
- [ ] Dashboard loads correctly
- [ ] Course viewing works
- [ ] Attendance records display
- [ ] Grade reports show
- [ ] Profile editing functions
- [ ] Password change works
- [ ] Profile picture upload

### Teacher Portal
- [ ] Dashboard displays properly
- [ ] Course management works
- [ ] Student list loads
- [ ] Grade management functions
- [ ] Profile editing works
- [ ] Social media links save

### Admin Portal
- [ ] Admin dashboard loads
- [ ] User management works
- [ ] Reports generate correctly
- [ ] System statistics display

### General Features
- [ ] Responsive design on mobile
- [ ] All navigation links work
- [ ] Forms validate properly
- [ ] File uploads function
- [ ] Error handling works

## 🐛 Troubleshooting

### Common Issues and Solutions

**1. Database Connection Error**
```
Error: Could not connect to database
```
**Solution**: 
- Check if MySQL service is running in XAMPP
- Verify database credentials in `php/config.php`
- Ensure database `rastanman_sms` exists

**2. File Upload Issues**
```
Error: Failed to upload file
```
**Solution**:
- Check if `uploads/` directory exists and has write permissions
- Verify PHP `upload_max_filesize` setting
- Ensure file types are allowed (JPG, PNG, GIF)

**3. Session Problems**
```
Error: Session expired or invalid
```
**Solution**:
- Clear browser cookies and cache
- Check PHP session configuration
- Verify session directory permissions

**4. Styling Issues**
```
Page appears unstyled or broken
```
**Solution**:
- Check if CSS files are loading (browser developer tools)
- Verify file paths are correct
- Clear browser cache

**5. JavaScript Errors**
```
Buttons not working or forms not submitting
```
**Solution**:
- Check browser console for JavaScript errors
- Verify Font Awesome CDN is loading
- Ensure JavaScript files are included

## 📞 Support

If you encounter issues:

1. **Check the troubleshooting section above**
2. **Review browser console for errors**
3. **Verify all prerequisites are installed**
4. **Test with default credentials first**
5. **Check file permissions and paths**

## 🎯 Next Steps

After successful setup:

1. **Customize the system** for your specific needs
2. **Add real student and teacher data**
3. **Configure email notifications** (future enhancement)
4. **Set up automated backups**
5. **Monitor system performance**
6. **Plan for scaling** as user base grows

## 📚 Additional Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [XAMPP Documentation](https://www.apachefriends.org/docs/)
- [Git Documentation](https://git-scm.com/doc)
- [GitHub Guides](https://guides.github.com/)

---

**Happy coding! 🚀**

*This setup guide is part of the Rastanman University Student Management System project by Biniyam Birhane Ashine.*
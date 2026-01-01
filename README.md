# 🎓 Rastanman University Student Management System

[![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black)](https://javascript.com)
[![CSS3](https://img.shields.io/badge/CSS3-Modern-1572B6?style=flat-square&logo=css3&logoColor=white)](https://www.w3.org/Style/CSS/)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

A modern, responsive web-based student management system built for Rastanman University. Features a beautiful glassmorphism UI, comprehensive profile management, and role-based access control.

## ✨ Features

### 🎯 Core Functionality
- **Multi-Role System**: Separate portals for Students, Teachers, and Administrators
- **Secure Authentication**: Role-based access control with session management
- **Responsive Design**: Mobile-first approach with modern UI/UX
- **Real-time Updates**: Dynamic content loading and form validation

### 👨‍🎓 Student Portal
- 📚 **Course Management**: View enrolled courses and course details
- 📊 **Grade Tracking**: Comprehensive grade reports with GPA calculation
- 📅 **Attendance Monitoring**: Detailed attendance records and statistics
- 👤 **Profile Management**: Complete profile editing with social media integration
- 🔐 **Security Features**: Password change and profile picture upload

### 👨‍🏫 Teacher Portal
- 📖 **Course Administration**: Manage teaching courses and curriculum
- 👥 **Student Management**: View and manage enrolled students
- 📝 **Grade Management**: Input and track student grades and assignments
- 📋 **Attendance Tracking**: Record and monitor student attendance
- 🏢 **Professional Profile**: Office hours, specialization, and contact management

### 👨‍💼 Admin Portal
- 🎛️ **System Administration**: Complete system oversight and control
- 📈 **Reporting Dashboard**: Comprehensive analytics and reports
- 👥 **User Management**: Manage students, teachers, and system users
- 📊 **Academic Oversight**: Monitor courses, grades, and attendance system-wide

### 🎨 Modern UI Features
- **Glassmorphism Design**: Beautiful translucent effects and modern aesthetics
- **Smooth Animations**: CSS3 transitions and JavaScript interactions
- **Dark/Light Themes**: Adaptive color schemes for better user experience
- **Mobile Responsive**: Optimized for all device sizes and orientations

## 🚀 Technology Stack

| Category | Technologies |
|----------|-------------|
| **Frontend** | HTML5, CSS3, JavaScript (ES6+), Font Awesome 6.4.0 |
| **Backend** | PHP 7.4+, Session Management, File Upload Handling |
| **Database** | MySQL 5.7+, Structured Schema Design |
| **Styling** | Modern CSS Grid/Flexbox, CSS Variables, Animations |
| **Security** | Password Hashing, Input Validation, XSS Protection |

## 📦 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser

### Quick Setup
1. **Clone the repository**
   ```bash
   git clone https://github.com/BiniyamBirhaneAshine/rastanman-university-sms.git
   cd rastanman-university-sms
   ```

2. **Set up web server**
   - Place files in your web server directory (e.g., `htdocs` for XAMPP)
   - Ensure PHP and MySQL services are running

3. **Database setup**
   ```sql
   -- Create database
   CREATE DATABASE rastanman_sms;
   
   -- Import schema
   mysql -u username -p rastanman_sms < database/sms_database.sql
   ```

4. **Configure database connection**
   ```php
   // Edit php/config.php
   $servername = "localhost";
   $username = "your_username";
   $password = "your_password";
   $dbname = "rastanman_sms";
   ```

5. **Set permissions**
   ```bash
   chmod 755 uploads/
   chmod 644 *.php
   ```

6. **Access the system**
   - Open your web browser
   - Navigate to `http://localhost/rastanman-university-sms`

## 🔑 Default Login Credentials

| Role | Username | Password | Access Level |
|------|----------|----------|--------------|
| **Administrator** | `admin` | `admin123` | Full system access |
| **Teacher** | `teacher` | `teacher123` | Course and student management |
| **Student** | `student` | `student123` | Personal academic portal |

> ⚠️ **Security Note**: Change default passwords immediately after installation!

## 📁 Project Structure

```
rastanman-university-sms/
├── 📁 admin/                    # Administrator portal
│   ├── dashboard.php           # Admin dashboard
│   ├── students.php           # Student management
│   ├── teachers.php           # Teacher management
│   ├── courses.php            # Course administration
│   ├── attendance.php         # Attendance oversight
│   └── reports.php            # System reports
├── 📁 student/                  # Student portal
│   ├── simple_dashboard.php   # Student dashboard
│   ├── courses.php            # Course viewing
│   ├── grades.php             # Grade reports
│   ├── attendance.php         # Attendance records
│   └── profile.php            # Profile management
├── 📁 teacher/                  # Teacher portal
│   ├── simple_dashboard.php   # Teacher dashboard
│   ├── courses.php            # Course management
│   ├── students.php           # Student oversight
│   ├── grades.php             # Grade management
│   └── profile.php            # Professional profile
├── 📁 assets/                   # Static resources
│   ├── css/
│   │   ├── modern-style.css   # Main stylesheet
│   │   └── style.css          # Legacy styles
│   └── js/
│       └── main.js            # JavaScript functionality
├── 📁 database/                 # Database files
│   ├── sms_database.sql       # Database schema
│   └── setup_guide.md         # Database setup instructions
├── 📁 php/                      # Core PHP files
│   ├── config.php             # Database configuration
│   ├── login.php              # Authentication logic
│   └── logout.php             # Session termination
├── 📁 uploads/                  # File upload directory
├── index.php                   # Main entry point
├── README.md                   # This file
└── LICENSE                     # MIT License
```

## 🎯 Key Features Breakdown

### Profile Management System
- **Personal Information**: Complete profile editing with validation
- **Social Media Integration**: GitHub, LinkedIn, Instagram, YouTube, Twitter, Facebook
- **Profile Pictures**: Drag-and-drop upload with image validation
- **Password Security**: Secure password change with strength validation
- **Professional Details**: Office hours, specialization (for teachers)

### Academic Management
- **Course Tracking**: Comprehensive course enrollment and management
- **Grade System**: Detailed grading with GPA calculation
- **Attendance Monitoring**: Real-time attendance tracking and reporting
- **Academic Calendar**: Semester and academic year management

### Security Features
- **Role-Based Access**: Strict permission controls for different user types
- **Session Management**: Secure session handling and timeout
- **Input Validation**: XSS and SQL injection protection
- **File Upload Security**: Image type and size validation

## 🛠️ Development

### Contributing
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Code Style
- Follow PSR-12 coding standards for PHP
- Use meaningful variable and function names
- Comment complex logic and algorithms
- Maintain consistent indentation (4 spaces)

## 📱 Browser Support

| Browser | Version | Status |
|---------|---------|--------|
| Chrome | 80+ | ✅ Fully Supported |
| Firefox | 75+ | ✅ Fully Supported |
| Safari | 13+ | ✅ Fully Supported |
| Edge | 80+ | ✅ Fully Supported |

## 🔧 Configuration

### Environment Variables
Create a `.env` file for production deployment:
```env
DB_HOST=localhost
DB_NAME=rastanman_sms
DB_USER=your_username
DB_PASS=your_password
UPLOAD_MAX_SIZE=5242880
SESSION_TIMEOUT=3600
```

### Performance Optimization
- Enable PHP OPcache for better performance
- Use MySQL query optimization
- Implement CSS/JS minification for production
- Configure proper caching headers

## 📊 System Requirements

### Minimum Requirements
- **PHP**: 7.4+
- **MySQL**: 5.7+
- **RAM**: 512MB
- **Storage**: 100MB
- **Web Server**: Apache 2.4+ or Nginx 1.18+

### Recommended Requirements
- **PHP**: 8.0+
- **MySQL**: 8.0+
- **RAM**: 1GB+
- **Storage**: 500MB+
- **SSL Certificate**: For production deployment

## 🐛 Troubleshooting

### Common Issues

**Database Connection Error**
```php
// Check php/config.php settings
// Verify MySQL service is running
// Confirm database exists and user has permissions
```

**File Upload Issues**
```php
// Check uploads/ directory permissions
// Verify PHP upload_max_filesize setting
// Ensure file types are allowed
```

**Session Problems**
```php
// Check PHP session configuration
// Verify session directory permissions
// Clear browser cookies and cache
```

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Biniyam Birhane**
- GitHub: [@biniyam2121](https://github.com/biniyam2121)
- LinkedIn: [Biniyam Birhane](https://www.linkedin.com/in/biniyam-birhane-81935a388)
- Email: bbiniyam887@gmail.com

## 🙏 Acknowledgments

- Rastanman University for project requirements and support
- Font Awesome for beautiful icons
- Google Fonts for typography
- The PHP and MySQL communities for excellent documentation

## 📈 Roadmap

- [ ] **API Development**: RESTful API for mobile app integration
- [ ] **Real-time Notifications**: WebSocket implementation for live updates
- [ ] **Advanced Analytics**: Detailed reporting and data visualization
- [ ] **Mobile App**: Native mobile application development
- [ ] **Multi-language Support**: Internationalization and localization
- [ ] **Cloud Integration**: AWS/Azure deployment options

---

<div align="center">
  <p>Made with ❤️ for Rastanman University</p>
  <p>© 2024 Biniyam Birhane Ashine. All rights reserved.</p>
</div>
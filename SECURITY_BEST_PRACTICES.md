# 🔒 Security Best Practices - Rastanman University SMS

## 🎯 Security Overview

This document outlines comprehensive security measures to protect the Student Management System from common vulnerabilities and ensure data privacy compliance.

## 🛡️ Critical Security Vulnerabilities to Address

### 1. SQL Injection Prevention
**Current Risk**: High - Direct SQL queries without parameterization
**Solution**: Implement prepared statements everywhere

```php
// ❌ VULNERABLE CODE
$query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $query);

// ✅ SECURE CODE
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = ?");
$stmt->execute([$email, 'active']);
$result = $stmt->fetchAll();
```

### 2. Cross-Site Scripting (XSS) Protection
**Current Risk**: Medium - User input not properly escaped
**Solution**: Comprehensive output encoding

```php
// ❌ VULNERABLE CODE
echo "Welcome " . $_POST['name'];

// ✅ SECURE CODE
echo "Welcome " . htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');

// For HTML attributes
echo '<input value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '">';

// For JavaScript context
echo '<script>var name = "' . addslashes(htmlspecialchars($name, ENT_QUOTES, 'UTF-8')) . '";</script>';
```

### 3. Cross-Site Request Forgery (CSRF) Protection
**Current Risk**: High - No CSRF tokens implemented
**Solution**: CSRF token validation for all state-changing operations

```php
// Generate CSRF token
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && 
           hash_equals($_SESSION['csrf_token'], $token);
}

// Usage in forms
echo '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';

// Validation in processing
if (!validateCSRFToken($_POST['csrf_token'])) {
    die('CSRF token validation failed');
}
```

### 4. Session Security Enhancement
**Current Risk**: Medium - Basic session management
**Solution**: Secure session configuration

```php
// Secure session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // HTTPS only
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

// Session regeneration on privilege escalation
function secureLogin($userId, $role) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['role'] = $role;
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
}

// Session timeout check
function checkSessionTimeout() {
    $timeout = 1800; // 30 minutes
    if (isset($_SESSION['last_activity']) && 
        (time() - $_SESSION['last_activity'] > $timeout)) {
        session_destroy();
        header('Location: /login.php?timeout=1');
        exit();
    }
    $_SESSION['last_activity'] = time();
}
```

## 🔐 Authentication & Authorization

### 1. Password Security
```php
class PasswordSecurity {
    const MIN_LENGTH = 8;
    const HASH_COST = 12;
    
    public static function validatePassword($password) {
        // Length check
        if (strlen($password) < self::MIN_LENGTH) {
            return ['valid' => false, 'message' => 'Password too short'];
        }
        
        // Complexity check
        $checks = [
            'uppercase' => preg_match('/[A-Z]/', $password),
            'lowercase' => preg_match('/[a-z]/', $password),
            'numbers' => preg_match('/\d/', $password),
            'special' => preg_match('/[^A-Za-z0-9]/', $password)
        ];
        
        if (array_sum($checks) < 3) {
            return ['valid' => false, 'message' => 'Password not complex enough'];
        }
        
        // Common password check
        if (self::isCommonPassword($password)) {
            return ['valid' => false, 'message' => 'Password too common'];
        }
        
        return ['valid' => true];
    }
    
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536, // 64 MB
            'time_cost' => 4,       // 4 iterations
            'threads' => 3          // 3 threads
        ]);
    }
    
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    private static function isCommonPassword($password) {
        $commonPasswords = [
            'password', '123456', 'password123', 'admin', 'qwerty',
            'letmein', 'welcome', 'monkey', '1234567890'
        ];
        return in_array(strtolower($password), $commonPasswords);
    }
}
```

### 2. Multi-Factor Authentication (MFA)
```php
class MFAService {
    public function generateSecret() {
        return base32_encode(random_bytes(20));
    }
    
    public function generateQRCode($secret, $email) {
        $issuer = 'Rastanman University SMS';
        $url = "otpauth://totp/{$issuer}:{$email}?secret={$secret}&issuer={$issuer}";
        return $url;
    }
    
    public function verifyTOTP($secret, $code, $window = 1) {
        $time = floor(time() / 30);
        
        for ($i = -$window; $i <= $window; $i++) {
            $calculatedCode = $this->calculateTOTP($secret, $time + $i);
            if (hash_equals($calculatedCode, $code)) {
                return true;
            }
        }
        return false;
    }
    
    private function calculateTOTP($secret, $time) {
        $key = base32_decode($secret);
        $time = pack('N*', 0) . pack('N*', $time);
        $hash = hash_hmac('sha1', $time, $key, true);
        $offset = ord($hash[19]) & 0xf;
        $code = (
            ((ord($hash[$offset + 0]) & 0x7f) << 24) |
            ((ord($hash[$offset + 1]) & 0xff) << 16) |
            ((ord($hash[$offset + 2]) & 0xff) << 8) |
            (ord($hash[$offset + 3]) & 0xff)
        ) % 1000000;
        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }
}
```

### 3. Account Lockout Protection
```php
class AccountSecurity {
    const MAX_ATTEMPTS = 5;
    const LOCKOUT_DURATION = 900; // 15 minutes
    
    public static function recordFailedLogin($email) {
        $stmt = $pdo->prepare("
            INSERT INTO failed_logins (email, ip_address, attempt_time) 
            VALUES (?, ?, NOW())
        ");
        $stmt->execute([$email, $_SERVER['REMOTE_ADDR']]);
        
        // Check if account should be locked
        $attempts = self::getRecentFailedAttempts($email);
        if ($attempts >= self::MAX_ATTEMPTS) {
            self::lockAccount($email);
        }
    }
    
    public static function isAccountLocked($email) {
        $stmt = $pdo->prepare("
            SELECT locked_until FROM users 
            WHERE email = ? AND locked_until > NOW()
        ");
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    }
    
    private static function lockAccount($email) {
        $lockUntil = date('Y-m-d H:i:s', time() + self::LOCKOUT_DURATION);
        $stmt = $pdo->prepare("
            UPDATE users SET locked_until = ? WHERE email = ?
        ");
        $stmt->execute([$lockUntil, $email]);
        
        // Log security event
        SecurityLogger::log('ACCOUNT_LOCKED', $email, $_SERVER['REMOTE_ADDR']);
    }
}
```

## 🛡️ Input Validation & Sanitization

### 1. Comprehensive Input Validator
```php
class InputValidator {
    public static function validateEmail($email) {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        // Check for disposable email domains
        $disposableDomains = ['10minutemail.com', 'tempmail.org', 'guerrillamail.com'];
        $domain = substr(strrchr($email, "@"), 1);
        
        return !in_array($domain, $disposableDomains);
    }
    
    public static function validatePhone($phone) {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Check length (assuming international format)
        return strlen($phone) >= 10 && strlen($phone) <= 15;
    }
    
    public static function validateName($name) {
        // Allow letters, spaces, hyphens, apostrophes
        return preg_match('/^[a-zA-Z\s\-\'\.]+$/', $name) && 
               strlen($name) >= 2 && 
               strlen($name) <= 100;
    }
    
    public static function validateStudentId($studentId) {
        // Format: S + Year + 3 digits (e.g., S2024001)
        return preg_match('/^S\d{4}\d{3}$/', $studentId);
    }
    
    public static function sanitizeInput($input, $type = 'string') {
        switch ($type) {
            case 'email':
                return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            case 'url':
                return filter_var($input, FILTER_SANITIZE_URL);
            case 'html':
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
            default:
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
        }
    }
}
```

### 2. File Upload Security
```php
class FileUploadSecurity {
    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    const MAX_FILE_SIZE = 5242880; // 5MB
    const UPLOAD_PATH = '/var/www/uploads/';
    
    public static function validateUpload($file) {
        $errors = [];
        
        // Check file size
        if ($file['size'] > self::MAX_FILE_SIZE) {
            $errors[] = 'File too large';
        }
        
        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, self::ALLOWED_TYPES)) {
            $errors[] = 'Invalid file type';
        }
        
        // Check file extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        
        if (!in_array($extension, $allowedExtensions)) {
            $errors[] = 'Invalid file extension';
        }
        
        // Scan for malware (if ClamAV is available)
        if (function_exists('cl_scanfile')) {
            $scanResult = cl_scanfile($file['tmp_name']);
            if ($scanResult !== CL_CLEAN) {
                $errors[] = 'File failed security scan';
            }
        }
        
        return empty($errors) ? true : $errors;
    }
    
    public static function secureUpload($file, $userId) {
        $validation = self::validateUpload($file);
        if ($validation !== true) {
            return ['success' => false, 'errors' => $validation];
        }
        
        // Generate secure filename
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = hash('sha256', $userId . time() . $file['name']) . '.' . $extension;
        
        // Create user-specific directory
        $userDir = self::UPLOAD_PATH . $userId . '/';
        if (!is_dir($userDir)) {
            mkdir($userDir, 0755, true);
        }
        
        $destination = $userDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Set secure permissions
            chmod($destination, 0644);
            
            return ['success' => true, 'filename' => $filename, 'path' => $destination];
        }
        
        return ['success' => false, 'errors' => ['Upload failed']];
    }
}
```

## 🔍 Security Headers & Configuration

### 1. HTTP Security Headers
```php
class SecurityHeaders {
    public static function setSecurityHeaders() {
        // Prevent XSS attacks
        header('X-XSS-Protection: 1; mode=block');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Prevent clickjacking
        header('X-Frame-Options: DENY');
        
        // HSTS (HTTPS only)
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
        }
        
        // Content Security Policy
        $csp = "default-src 'self'; " .
               "script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; " .
               "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; " .
               "font-src 'self' https://fonts.gstatic.com; " .
               "img-src 'self' data: https:; " .
               "connect-src 'self'; " .
               "frame-ancestors 'none';";
        
        header("Content-Security-Policy: $csp");
        
        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Feature Policy
        header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
    }
}
```

### 2. Database Security Configuration
```sql
-- Create dedicated database user with minimal privileges
CREATE USER 'sms_app'@'localhost' IDENTIFIED BY 'strong_random_password';

-- Grant only necessary privileges
GRANT SELECT, INSERT, UPDATE, DELETE ON rastanman_sms.* TO 'sms_app'@'localhost';

-- Remove dangerous privileges
REVOKE FILE, PROCESS, SUPER ON *.* FROM 'sms_app'@'localhost';

-- Enable SSL for database connections
REQUIRE SSL;

-- Configure secure MySQL settings
SET GLOBAL log_bin_trust_function_creators = 0;
SET GLOBAL local_infile = 0;
SET GLOBAL secure_file_priv = '/var/lib/mysql-files/';
```

## 📊 Security Monitoring & Logging

### 1. Security Event Logger
```php
class SecurityLogger {
    const LOG_FILE = '/var/log/sms_security.log';
    
    public static function log($event, $details, $severity = 'INFO') {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $event,
            'severity' => $severity,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'user_id' => $_SESSION['user_id'] ?? null,
            'details' => $details
        ];
        
        $logLine = json_encode($logEntry) . "\n";
        
        // Write to file
        file_put_contents(self::LOG_FILE, $logLine, FILE_APPEND | LOCK_EX);
        
        // Send to SIEM if critical
        if ($severity === 'CRITICAL') {
            self::sendToSIEM($logEntry);
        }
        
        // Database logging for important events
        if (in_array($event, ['LOGIN_FAILED', 'ACCOUNT_LOCKED', 'PRIVILEGE_ESCALATION'])) {
            self::logToDatabase($logEntry);
        }
    }
    
    private static function logToDatabase($logEntry) {
        global $pdo;
        
        $stmt = $pdo->prepare("
            INSERT INTO security_logs (event, severity, ip_address, user_agent, user_id, details, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $logEntry['event'],
            $logEntry['severity'],
            $logEntry['ip_address'],
            $logEntry['user_agent'],
            $logEntry['user_id'],
            json_encode($logEntry['details']),
            $logEntry['timestamp']
        ]);
    }
}
```

### 2. Intrusion Detection
```php
class IntrusionDetection {
    public static function detectSQLInjection($input) {
        $patterns = [
            '/(\bunion\b.*\bselect\b)/i',
            '/(\bselect\b.*\bfrom\b)/i',
            '/(\binsert\b.*\binto\b)/i',
            '/(\bdelete\b.*\bfrom\b)/i',
            '/(\bdrop\b.*\btable\b)/i',
            '/(\bor\b.*=.*)/i',
            '/(\'.*or.*\'.*=.*\')/i'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                SecurityLogger::log('SQL_INJECTION_ATTEMPT', [
                    'input' => $input,
                    'pattern' => $pattern
                ], 'CRITICAL');
                return true;
            }
        }
        return false;
    }
    
    public static function detectXSSAttempt($input) {
        $patterns = [
            '/<script[^>]*>.*?<\/script>/is',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<iframe[^>]*>.*?<\/iframe>/is'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                SecurityLogger::log('XSS_ATTEMPT', [
                    'input' => $input,
                    'pattern' => $pattern
                ], 'HIGH');
                return true;
            }
        }
        return false;
    }
    
    public static function detectBruteForce($email) {
        global $pdo;
        
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as attempts 
            FROM failed_logins 
            WHERE email = ? AND attempt_time > DATE_SUB(NOW(), INTERVAL 1 HOUR)
        ");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        
        if ($result['attempts'] > 10) {
            SecurityLogger::log('BRUTE_FORCE_DETECTED', [
                'email' => $email,
                'attempts' => $result['attempts']
            ], 'CRITICAL');
            return true;
        }
        
        return false;
    }
}
```

## 🔐 Data Protection & Privacy

### 1. Data Encryption
```php
class DataEncryption {
    private static $key;
    
    public static function init() {
        self::$key = base64_decode($_ENV['ENCRYPTION_KEY']);
    }
    
    public static function encrypt($data) {
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', self::$key, 0, $iv);
        return base64_encode($iv . $encrypted);
    }
    
    public static function decrypt($encryptedData) {
        $data = base64_decode($encryptedData);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, 'AES-256-CBC', self::$key, 0, $iv);
    }
    
    public static function hashSensitiveData($data) {
        return hash('sha256', $data . $_ENV['HASH_SALT']);
    }
}
```

### 2. GDPR Compliance
```php
class GDPRCompliance {
    public static function anonymizeUser($userId) {
        global $pdo;
        
        $pdo->beginTransaction();
        
        try {
            // Anonymize personal data
            $stmt = $pdo->prepare("
                UPDATE users SET 
                    full_name = 'Anonymized User',
                    email = CONCAT('anonymized_', id, '@deleted.local'),
                    phone = NULL,
                    profile_picture = NULL
                WHERE id = ?
            ");
            $stmt->execute([$userId]);
            
            // Log anonymization
            SecurityLogger::log('USER_ANONYMIZED', ['user_id' => $userId], 'INFO');
            
            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollback();
            return false;
        }
    }
    
    public static function exportUserData($userId) {
        global $pdo;
        
        $userData = [];
        
        // Get user information
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userData['user'] = $stmt->fetch();
        
        // Get student data if applicable
        $stmt = $pdo->prepare("SELECT * FROM students WHERE user_id = ?");
        $stmt->execute([$userId]);
        $userData['student'] = $stmt->fetch();
        
        // Get grades
        $stmt = $pdo->prepare("
            SELECT g.*, c.course_name 
            FROM grades g 
            JOIN courses c ON g.course_id = c.id 
            WHERE g.student_id = (SELECT id FROM students WHERE user_id = ?)
        ");
        $stmt->execute([$userId]);
        $userData['grades'] = $stmt->fetchAll();
        
        return json_encode($userData, JSON_PRETTY_PRINT);
    }
}
```

## ✅ Security Checklist

### Pre-Deployment Security Audit
- [ ] All SQL queries use prepared statements
- [ ] All user input is validated and sanitized
- [ ] CSRF tokens implemented on all forms
- [ ] XSS protection in place for all output
- [ ] Session security configured properly
- [ ] Password hashing uses strong algorithms
- [ ] File upload restrictions implemented
- [ ] Security headers configured
- [ ] Database user has minimal privileges
- [ ] Error messages don't leak sensitive information
- [ ] Logging captures security events
- [ ] Backup and recovery procedures tested
- [ ] SSL/TLS properly configured
- [ ] Rate limiting implemented
- [ ] Account lockout mechanisms in place

### Regular Security Maintenance
- [ ] Security patches applied monthly
- [ ] Penetration testing quarterly
- [ ] Log analysis weekly
- [ ] Backup verification monthly
- [ ] Access review quarterly
- [ ] Security training annually
- [ ] Incident response plan updated annually
- [ ] Vulnerability scanning monthly

This comprehensive security framework will transform your SMS from a basic application into a secure, enterprise-grade system that protects sensitive educational data and maintains user trust.
<!-- config.php - Database and Email Configuration -->
<?php
/**
 * Application Configuration File
 * Database and Email Settings
 */

// Database Configuration (MySQL)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'registration_db');
define('DB_PORT', 3306);

// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('FROM_EMAIL', 'noreply@registrationform.com');
define('FROM_NAME', 'Registration Form');

// Application Settings
define('SITE_URL', 'http://localhost/application_website');
define('SITE_NAME', 'Online Registration Form');
define('LOG_FILE', 'submissions.log');
define('DEBUG_MODE', true);

// Security Settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_UPLOAD_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', array('pdf', 'doc', 'docx', 'jpg', 'png'));

/**
 * Database Connection Function
 * @return mysqli|false
 */
function getDbConnection() {
    $conn = new mysqli(
        DB_HOST,
        DB_USER,
        DB_PASSWORD,
        DB_NAME,
        DB_PORT
    );

    if ($conn->connect_error) {
        error_log('Database connection failed: ' . $conn->connect_error);
        if (DEBUG_MODE) {
            die('Database Error: ' . $conn->connect_error);
        }
        return false;
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}

/**
 * Log submission to database
 * @param array $data
 * @return bool
 */
function logToDatabase($data) {
    $conn = getDbConnection();
    if (!$conn) return false;

    $sql = "INSERT INTO applications 
            (first_name, last_name, email, phone, address, city, state, 
             zipcode, dob, gender, qualification, experience, submitted_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssssssi",
        $data['firstName'],
        $data['lastName'],
        $data['email'],
        $data['phone'],
        $data['address'],
        $data['city'],
        $data['state'],
        $data['zipcode'],
        $data['dob'],
        $data['gender'],
        $data['qualification'],
        $data['experience']
    );

    $result = $stmt->execute();
    $stmt->close();
    $conn->close();

    return $result;
}

/**
 * Send confirmation email
 * @param string $email
 * @param string $name
 * @param array $data
 * @return bool
 */
function sendConfirmationEmail($email, $name, $data) {
    $subject = "Application Confirmation - " . SITE_NAME;
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; }
            .container { max-width: 600px; margin: 0 auto; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                     color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; }
            .data-row { padding: 10px 0; border-bottom: 1px solid #eee; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>" . SITE_NAME . "</h1>
            </div>
            <div class='content'>
                <p>Dear $name,</p>
                <p>Thank you for submitting your application. We have received your information:</p>
                <div class='data-row'><strong>Email:</strong> {$data['email']}</div>
                <div class='data-row'><strong>Phone:</strong> {$data['phone']}</div>
                <div class='data-row'><strong>City:</strong> {$data['city']}</div>
                <p>We will review your application and contact you soon.</p>
                <p>Best regards,<br>" . SITE_NAME . "</p>
            </div>
            <div class='footer'>
                <p>&copy; 2025 " . SITE_NAME . ". All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= 'From: <' . FROM_EMAIL . '>' . "\r\n";

    return mail($email, $subject, $message, $headers);
}

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Validate email
 * @param string $email
 * @return bool
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number
 * @param string $phone
 * @return bool
 */
function validatePhone($phone) {
    $pattern = '/^[\d\s\-\+\(\)]{10,}$/';
    return preg_match($pattern, $phone) === 1;
}

/**
 * Calculate age from date of birth
 * @param string $dob (format: YYYY-MM-DD)
 * @return int
 */
function calculateAge($dob) {
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;
    return $age;
}

/**
 * Log error to file
 * @param string $message
 * @return void
 */
function logError($message) {
    $logMessage = date('Y-m-d H:i:s') . ' - ' . $message . "\n";
    error_log($logMessage, 3, 'error.log');
}

/**
 * Format phone number
 * @param string $phone
 * @return string
 */
function formatPhone($phone) {
    $phone = preg_replace('/\D/', '', $phone);
    if (strlen($phone) == 10) {
        return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6);
    }
    return $phone;
}

// Session configuration
if (!isset($_SESSION)) {
    session_start();
    session_regenerate_id(true);
}

// Error handling
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    logError("[$errno] $errstr in $errfile:$errline");
    if (DEBUG_MODE) {
        echo "Error: $errstr";
    }
});

?>

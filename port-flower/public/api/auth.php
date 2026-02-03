<?php
/**
 * Authentication API
 * Handles login, register, logout via AJAX
 */

// Buffer output to prevent any stray output before JSON
ob_start();

require_once '../../config/config.php';

// Clear any buffered output and set JSON header
ob_end_clean();
header('Content-Type: application/json');

// Handle logout via GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: ' . SITE_URL);
    exit;
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

// Verify CSRF token
if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
    jsonResponse(['success' => false, 'message' => 'Invalid security token'], 403);
}

switch ($action) {
    case 'login':
        handleLogin($input);
        break;
    case 'register':
        handleRegister($input);
        break;
    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}

/**
 * Handle user login
 */
function handleLogin($data)
{
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        jsonResponse(['success' => false, 'message' => 'Email and password are required']);
    }

    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email AND role = 'user'");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            jsonResponse(['success' => false, 'message' => 'Invalid email or password']);
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        jsonResponse(['success' => true, 'message' => 'Login successful', 'user' => ['name' => $user['name']]]);

    } catch (Exception $e) {
        jsonResponse(['success' => false, 'message' => 'An error occurred. Please try again.'], 500);
    }
}

/**
 * Handle user registration
 */
function handleRegister($data)
{
    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $password = $data['password'] ?? '';

    // Validation
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (!isValidEmail($email)) {
        $errors[] = 'Valid email is required';
    }

    if (!isValidPhone($phone)) {
        $errors[] = 'Phone must be exactly 10 digits';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }

    if (!empty($errors)) {
        jsonResponse(['success' => false, 'message' => implode('. ', $errors)]);
    }

    try {
        $db = Database::getInstance()->getConnection();

        // Check if email exists
        $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Email already registered']);
        }

        // Create user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (:name, :email, :phone, :password, 'user')");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $hashedPassword
        ]);

        $userId = $db->lastInsertId();

        // Auto login
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'user';

        jsonResponse(['success' => true, 'message' => 'Registration successful']);

    } catch (Exception $e) {
        jsonResponse(['success' => false, 'message' => 'Registration failed. Please try again.'], 500);
    }
}

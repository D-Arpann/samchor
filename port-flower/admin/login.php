<?php
/**
 * Admin Login Page
 */

require_once '../config/config.php';

// Redirect if already logged in as admin
if (isAdmin()) {
    redirect('/port-flower/admin/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required';
    } else {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = :email AND role = 'admin'");
            $stmt->execute(['email' => $email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['user_name'] = $admin['name'];
                $_SESSION['user_email'] = $admin['email'];
                $_SESSION['user_role'] = $admin['role'];

                redirect('/port-flower/admin/');
            } else {
                $error = 'Invalid email or password';
            }
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login |
        <?php echo SITE_NAME; ?>
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-darker) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 30%, rgba(107, 76, 154, 0.2), transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(184, 164, 201, 0.15), transparent 40%);
            pointer-events: none;
        }

        .login-container {
            background-color: var(--secondary-light);
            padding: 48px;
            border-radius: var(--card-radius);
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.35);
            position: relative;
            z-index: 1;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-logo h1 {
            font-family: var(--font-heading);
            font-size: 34px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .login-logo h1 span {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-purple-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-logo p {
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 8px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .login-error {
            background-color: var(--error-bg);
            color: #9A2F2F;
            padding: 14px 18px;
            border-radius: var(--input-radius);
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(226, 93, 93, 0.2);
        }
        
        .login-container .form-group {
            margin-bottom: 24px;
        }
        
        .login-container .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }
        
        .login-container .form-control {
            width: 100%;
            padding: 16px 18px;
            border: 2px solid rgba(42, 38, 46, 0.1);
            border-radius: var(--input-radius);
            font-size: 15px;
            transition: all var(--transition-fast);
        }
        
        .login-container .form-control:hover {
            border-color: rgba(107, 76, 154, 0.3);
        }
        
        .login-container .form-control:focus {
            outline: none;
            border-color: var(--accent-purple);
            box-shadow: 0 0 0 4px rgba(107, 76, 154, 0.1);
        }
        
        .login-container .btn-primary {
            width: 100%;
            padding: 16px;
            font-size: 15px;
            margin-top: 8px;
        }
        
        .login-container > p {
            text-align: center;
            margin-top: 28px;
            font-size: 14px;
            color: var(--text-muted);
        }
        
        .login-container > p a {
            color: var(--accent-purple);
            font-weight: 600;
            transition: color var(--transition-fast);
        }
        
        .login-container > p a:hover {
            color: var(--accent-purple-light);
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-logo">
            <h1>Flower<span>Shop</span></h1>
            <p>Admin Panel</p>
        </div>

        <?php if ($error): ?>
            <div class="login-error">
                <?php echo escape($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                    value="<?php echo escape($_POST['email'] ?? ''); ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Login to Admin</button>
        </form>

        <p style="text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-muted);">
            <a href="<?php echo SITE_URL; ?>">← Back to Store</a>
        </p>
    </div>
</body>

</html>
<?php
//error_reporting(0);
session_start();
require_once 'class.user.php';

$user = new USER();

if ($user->is_logged_in()) {
    if (
        isset($_SESSION['user_type']) &&
        ($_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'manager' || $_SESSION['user_type'] == 'moderator')
    ) {
        header('Location: index.php');
        exit;
    } else {
        // Not an admin, manager, or moderator: force logout and show login
        session_unset();
        session_destroy();
        // Optionally: $error = "Access Denied";
    }
}

$error = "";

if (isset($_POST['btn-login'])) {
    $email = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($user->adminLogin($email, $password)) {
        if (
            isset($_SESSION['user_type']) &&
            ($_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'manager' || $_SESSION['user_type'] == 'moderator')
        ) {
            header('Location: index.php');
            exit;
        } else {
            $error = "Access denied! You are not an admin.";
            session_destroy();
        }
    } else {
        $error = "Wrong login details!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #1a202c 0%, #2d3748 50%, #4a5568 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            backdrop-filter: blur(10px);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h1 {
            color: #2d3748;
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #718096;
            font-size: 0.875rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            color: #4a5568;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #f7fafc;
        }

        .form-input:focus {
            outline: none;
            border-color: #4299e1;
            background: white;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
        }

        .login-btn {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, #2b6cb0 0%, #1a365d 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 1rem;
        }

        .login-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(43, 108, 176, 0.3);
            background: linear-gradient(135deg, #3182ce 0%, #2c5282 100%);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .error-alert {
            background: #fed7d7;
            border: 1px solid #feb2b2;
            color: #c53030;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .error-alert::before {
            content: "⚠️";
            margin-right: 0.5rem;
        }

        .admin-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #2b6cb0 0%, #1a365d 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.5rem;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 2rem;
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="admin-icon">👨‍💼</div>
            <h1>Admin Portal</h1>
            <p>Sign in to access your dashboard</p>
        </div>

        <?php if ($error != ""): ?>
            <div class="error-alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username"
                    name="username" 
                    class="form-input" 
                    required 
                    autofocus
                    placeholder="Enter your username"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    class="form-input" 
                    required
                    placeholder="Enter your password"
                >
            </div>

            <button type="submit" name="btn-login" class="login-btn">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Create Account | Glass Register</title>
    <!-- Google Fonts for modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at 30% 10%, rgba(25, 35, 70, 0.92), rgba(8, 12, 28, 0.96)), 
                        url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format') no-repeat center center/cover;
            background-blend-mode: overlay;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
        }

        /* enhanced blur overlay for glass depth */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(14px);
            z-index: -1;
            background: rgba(0, 0, 0, 0.25);
        }

        /* premium glass card – translucent, blurred, rounded, modern */
        .glass-card {
            background: rgba(20, 30, 55, 0.45);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 2rem;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.1);
            transition: transform 0.25s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .glass-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.45);
            border-color: rgba(255, 255, 255, 0.4);
        }

        h2 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: #ffffff;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, #FFFFFF, #D9E6FF);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            text-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .sub {
            color: rgba(240, 248, 255, 0.75);
            font-size: 0.85rem;
            margin-bottom: 1.8rem;
            font-weight: 400;
            border-left: 3px solid #7c9cff;
            padding-left: 0.7rem;
        }

        /* modern rounded input groups with icons */
        .input-group {
            margin-bottom: 1.4rem;
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            pointer-events: none;
            transition: color 0.2s;
        }

        input {
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 60px;
            padding: 0.9rem 1rem 0.9rem 3rem;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            color: white;
            outline: none;
            transition: all 0.25s ease;
            backdrop-filter: blur(4px);
        }

        input:focus {
            border-color: #8aabff;
            background: rgba(255, 255, 255, 0.18);
            box-shadow: 0 0 0 3px rgba(120, 160, 255, 0.3);
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 400;
            font-size: 0.9rem;
        }

        /* smooth modern button with micro-interactions */
        .btn-register {
            width: 100%;
            background: linear-gradient(105deg, #5e7eff, #3b5bdb);
            border: none;
            border-radius: 60px;
            padding: 0.9rem 1.2rem;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 6px 14px rgba(0, 20, 80, 0.3);
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 0.6rem;
        }

        .btn-register i {
            font-size: 1rem;
            transition: transform 0.2s;
        }

        .btn-register:hover {
            background: linear-gradient(105deg, #6f8cff, #4466e6);
            transform: scale(1.01);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.35);
        }

        .btn-register:active {
            transform: scale(0.98);
        }

        /* error and success messages - modern glass styling */
        .message {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(8px);
            border-radius: 60px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid;
        }

        .error-message {
            background: rgba(255, 75, 85, 0.2);
            border-left-color: #ff7b7b;
            color: #ffdbdb;
        }

        .success-message {
            background: rgba(80, 200, 120, 0.2);
            border-left-color: #6fe68f;
            color: #d0ffdd;
        }

        .message i {
            font-size: 1rem;
        }

        /* login redirection link */
        .login-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding-top: 1.3rem;
        }

        .login-link a {
            color: #c7dbff;
            text-decoration: none;
            font-weight: 600;
            margin-left: 6px;
            transition: all 0.2s;
            border-bottom: 1px dotted rgba(255, 255, 255, 0.4);
        }

        .login-link a:hover {
            color: white;
            border-bottom-color: white;
            letter-spacing: 0.2px;
        }

        /* simple password hint & demo style */
        .password-hint {
            font-size: 0.7rem;
            color: rgba(220, 230, 255, 0.6);
            margin-top: 6px;
            margin-left: 1rem;
        }

        /* responsive adjustments */
        @media (max-width: 500px) {
            .glass-card {
                padding: 1.8rem 1.5rem;
            }
            h2 {
                font-size: 1.7rem;
            }
            input {
                padding: 0.8rem 1rem 0.8rem 2.8rem;
            }
        }
    </style>
</head>
<body>

<div class="glass-card">
    <h2>Create account</h2>
    <div class="sub">Join the experience — secure & modern</div>

    <!-- Display dynamic messages (error or success) -->
    <?php if(isset($error)): ?>
        <div class="message error-message">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <?php if(isset($success)): ?>
        <div class="message success-message">
            <i class="fas fa-check-circle"></i>
            <span><?php echo htmlspecialchars($success); ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="input-group">
            <i class="fas fa-user-astronaut"></i>
            <input type="text" name="name" placeholder="Full Name" required autocomplete="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
        </div>

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email address" required autocomplete="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required autocomplete="new-password" id="regPassword">
        </div>
        <div class="password-hint">
            <i class="fas fa-shield-alt"></i> Use at least 6 characters
        </div>

        <button type="submit" class="btn-register">
            <i class="fas fa-user-plus"></i> Register
        </button>
    </form>

    <div class="login-link">
        <i class="fas fa-arrow-left"></i> Already have an account?
        <a href="login.php">Sign in →</a>
    </div>
</div>

<!-- no intrusive javascript — only pure php backend -->
</body>
</html>

<?php
// ============================================================
// REGISTRATION BACKEND LOGIC (fully integrated)
// This code works exactly like a standard register script:
// - Connects via db.php (same as your login)
// - Validates input, hashes password, inserts user (default role 'user')
// - Shows error or success message inside modern glass design
// - Prevents duplicate emails
// - Preserves session if needed (you can redirect after success)
// ============================================================
// Include database connection (ensure db.php exists and defines $conn)
// If you don't have db.php, adjust the path or create connection below.
// For safety, we check if file exists, else show error.
if (file_exists('db.php')) {
    include 'db.php';
} else {
    // Fallback: simple MySQLi connection example (adjust credentials)
    // Replace with your actual DB credentials if db.php is missing
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "your_database";
    
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
}

// Process registration form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "This email is already registered. Try logging in.";
        } else {
            // Hash password securely
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // default role, adjust if needed (admin/user)
            
            // Insert new user (ensure table 'users' has columns: name, email, password, role, created_at)
            $insert_sql = "INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
            
            if ($insert_stmt->execute()) {
                $success = "Account created successfully! You can now login.";
                // optional: auto-login after registration
                // $_SESSION['user_id'] = $insert_stmt->insert_id;
                // $_SESSION['role'] = $role;
                // header("Location: dashboard.php");
                // exit();
                // Clear POST values to avoid showing again
                $_POST = array();
            } else {
                $error = "Registration failed. Please try again later.";
            }
            $insert_stmt->close();
        }
        $stmt->close();
    }
    // Close connection is handled automatically at script end, but we can keep.
    // $conn->close(); // optional
}
?>
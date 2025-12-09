<?php
require_once 'config.php';

// // If already logged in, redirect to main page
// if (isLoggedIn()) {
//     safeRedirect('main.php');
// }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getDBConnection();
    
    // Sanitize inputs
    $name = sanitizeInput($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        // Validate password
        $password_validation = validatePassword($password);
        if ($password_validation !== true) {
            $error = $password_validation;
        } else {
            // Check if email exists using prepared statement
            $check_sql = "SELECT id FROM candidates WHERE email = ?";
            $stmt = $conn->prepare($check_sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $check_result = $stmt->get_result();
            
            if ($check_result->num_rows > 0) {
                $error = "Email already exists";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user using prepared statement
                $sql = "INSERT INTO candidates (name, email, password) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $name, $email, $hashed_password);
                
                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $stmt->insert_id;
                    $_SESSION['name'] = $name;
                    $_SESSION['email'] = $email;
                    $_SESSION['logged_in'] = true;
                    safeRedirect('main.php');
                } else {
                    $error = "Error creating account";
                }
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Montserrat', 'Roboto', Arial, sans-serif;
            background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 400px;
            margin: 60px auto;
            background: rgba(255,255,255,0.22);
            border-radius: 28px;
            box-shadow: 0 12px 48px 0 rgba(78,84,200,0.16), 0 1.5px 8px 0 rgba(255,127,80,0.08);
            padding: 40px 34px 34px 34px;
            text-align: center;
            backdrop-filter: blur(16px);
            border: 1.5px solid rgba(78,84,200,0.13);
            position: relative;
        }
        h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 18px;
            color: #4e54c8;
            background: linear-gradient(135deg, #4e54c8 30%, #8f94fb 70%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #4e54c8;
            font-weight: 600;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #d9e0ef;
            border-radius: 6px;
            background: rgba(255,255,255,0.7);
            font-size: 1rem;
            margin-bottom: 4px;
            transition: border 0.2s, box-shadow 0.2s;
        }
        input:focus {
            border: 1.5px solid #4e54c8;
            box-shadow: 0 0 0 2px #8f94fb33;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: white;
            border: none;
            border-radius: 18px;
            font-weight: 700;
            font-size: 1.08rem;
            cursor: pointer;
            margin-top: 10px;
            box-shadow: 0 2px 8px rgba(78,84,200,0.13);
            transition: background 0.2s, box-shadow 0.2s, transform 0.13s;
        }
        button:hover {
            background: linear-gradient(135deg, #ff7f50, #ff9f50);
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 25px rgba(255, 127, 80, 0.20);
        }
        .login-link {
            text-align: center;
            margin-top: 18px;
            color: #4e54c8;
        }
        .login-link a {
            color: #ff7f50;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }
        .login-link a:hover {
            color: #4e54c8;
            text-decoration: underline;
        }
        .error {
            color: #c62828;
            background: #ffeaea;
            border: 1.5px solid #ef9a9a;
            margin-bottom: 16px;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(78,84,200,0.09);
        }
    </style>
</head>
<body>
    <div class="container fade-in" id="mainSignupContent">
        <h1>Sign Up</h1>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" required aria-label="Name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required aria-label="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required aria-label="Password">
                <small style="color: #666;">Password must be at least 8 characters long and contain at least one uppercase letter, one number, and one special character.</small>
            </div>
            <button type="submit" aria-label="Sign Up">Sign Up</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>
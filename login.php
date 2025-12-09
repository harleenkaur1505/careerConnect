<?php
require_once 'config.php';

// If already logged in, redirect to main page
if (isLoggedIn()) {
    safeRedirect('main.php');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getDBConnection();
    
    // Sanitize inputs
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    // Validate inputs
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
        $error = "Password must be at least " . PASSWORD_MIN_LENGTH . " characters long";
    } else {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, name, password FROM candidates WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $email;
                safeRedirect('main.php');
            } else {
                $error = "Invalid password";
            }
        } else {
            $error = "Email not found";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{
            font-family: 'Montserrat', 'Roboto', Arial, sans-serif;
            background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 390px;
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
        .signup-link {
            text-align: center;
            margin-top: 18px;
            color: #4e54c8;
        }
        .signup-link a {
            color: #ff7f50;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }
        .signup-link a:hover {
            color: #4e54c8;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container fade-in" id="mainLoginContent">
        <h1>Login</h1>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required aria-label="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required aria-label="Password">
            </div>
            <button type="submit" aria-label="Login">Login</button>
        </form>
        <div class="signup-link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>
</body>
</html> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <style>
        /* General Reset and Background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            /* Matches the gradient from your Welcome page */
            background: linear-gradient(135deg, #135058 0%,  #02204a 100% );
            color: white;
        }

        /* The Main Card Container */
        .form-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 380px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        h2 {
            margin-bottom: 25px;
            font-size: 30px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Input Styling */
        input {
            width: 100%;
            padding: 12px 15px;
            margin: 12px 0;
            display: inline-block;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            outline: none;
            transition: 0.3s;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #00d2ff;
        }

        /* Button Styling - Orange color from the screenshot */
        button {
            width: 100%;
            background-color: #ff5e3a; 
            color: white;
            padding: 14px 20px;
            margin-top: 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.2s, background 0.3s;
        }

        button:hover {
            background-color: #ff451d;
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(0);
        }

        /* Message Styling */
        .error {
            background-color: rgba(255, 75, 75, 0.2);
            color: #ff9e9e;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 75, 75, 0.3);
        }

        .success {
            background-color: rgba(76, 175, 80, 0.2);
            color: #a5d6a7;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 15px;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        /* Footer Link */
        .footer-link {
            display: block;
            margin-top: 25px;
            font-size: 14px;
            color: #00d2ff; /* Cyan color to match the theme */
            text-decoration: none;
            transition: 0.3s;
        }

        .footer-link:hover {
            text-decoration: underline;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Login</h2>

        <?php if (isset($_GET['error'])): ?>
            <p class="error">Invalid username or password</p>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <p class="success">Login successful!</p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="Username" required maxlength="50">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        
        <a href="registration-form.php" class="footer-link">Don't have an account? Register</a>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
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
            /* Matches the blue to cyan gradient in your image */
            background: linear-gradient(135deg, #135058 0%,  #02204a 100% );
            color: white;
        }

        /* The Main Card Container */
        .form-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        h2 {
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: 600;
        }

        /* Input Styling */
        input {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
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
            color: rgba(255, 255, 255, 0.6);
        }

        input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #00d2ff;
        }

        /* Button Styling - Matching the Logout color */
        button {
            width: 100%;
            background-color: #ff5e3a; /* Coral/Orange from your image */
            color: white;
            padding: 14px 20px;
            margin-top: 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #ff451d;
        }

        /* Messages */
        .error {
            background-color: rgba(255, 0, 0, 0.2);
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .success {
            background-color: rgba(0, 255, 0, 0.2);
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 15px;
        }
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
        <h2>Register Now</h2>

        <?php if (isset($_GET['error'])): ?>
            <p class="error">Error: <?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <p class="success">Registration successful! Redirecting to login...</p>
            <script> setTimeout(() => window.location.href = 'login.php', 2000); </script>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <input type="text" name="full_name" placeholder="Full Name" required maxlength="100">
            <input type="email" name="email" placeholder="Email Address" required maxlength="100">
            <input type="text" name="username" placeholder="Username" required maxlength="50">
            <input type="password" name="password" placeholder="Password" required minlength="6">
            <button type="submit">Register</button>
        </form>

         <a href="login-form.php" class="footer-link">Already have an account? Login</a>
    </div>
    </div>

</body>
</html>
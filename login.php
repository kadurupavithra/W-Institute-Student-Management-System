
<?php
session_start();

$loginMessage = $_SESSION['loginMessage'] ?? '';
unset($_SESSION['loginMessage']);
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <title>Login Form</title>

    <link rel="stylesheet" href="Style.css">

    <link rel="stylesheet"
    href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <style>

        .back-home {
            display: inline-block;
            padding: 10px 18px;
            background-color: #1769aa;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .back-home:hover {
            background-color: #0d4775;
            color: white;
            text-decoration: none;
        }

    </style>

</head>

<body class="body_deg">

<div class="main-container">

    <!-- BACK TO HOME BUTTON -->

    <a href="index.php" class="back-home">
        ← Back to Home
    </a>

    <h1 class="main-title">LOGIN / SIGNUP FORM</h1>

    <p class="subtitle">Student Management System</p>

    <div class="form-container">

        <!-- LOGIN SECTION -->

        <div class="login-section">

            <h2>Sign In</h2>

            <p>or use your account</p>

            <?php if($loginMessage != '') { ?>

                <h4 class="error-message">
                    <?php echo htmlspecialchars($loginMessage); ?>
                </h4>

            <?php } ?>

            <form action="login_check.php"
                  method="POST"
                  class="login_form">

                <input type="text"
                       name="username"
                       placeholder="Username"
                       required>

                <input type="password"
                       name="password"
                       placeholder="Password"
                       required>

                <button type="submit" name="submit">
                    LOGIN
                </button>

                <p>
                    <a href="student_reset_password.php">
                        Forgot Student Password?
                    </a>
                </p>

            </form>

            <p class="bottom-text">

                Don't have an account?

                <a href="signup.php">Sign Up</a>

            </p>

        </div>

    </div>

</div>

</body>
</html>

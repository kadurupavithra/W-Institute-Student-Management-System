
<?php
$conn = mysqli_connect("localhost", "root", "", "schoolproject", 3307);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$error = "";

if (isset($_POST['signup'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    }
    elseif (strlen($password) < 6) {
        $error = "Password must contain at least 6 characters!";
    }
    else {

        $check = mysqli_prepare(
            $conn,
            "SELECT Username FROM user WHERE Username = ? OR email = ?"
        );

        mysqli_stmt_bind_param($check, "ss", $username, $email);
        mysqli_stmt_execute($check);

        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {
            $error = "Username or Email already exists!";
        }
        else {

            $userType = "student";
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO user (Username, email, phone, UserType, password)
                 VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $username,
                $email,
                $phone,
                $userType,
                $hashedPassword
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?registered=1");
                exit();
            }
            else {
                $error = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Signup</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: black;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .signup-form {
            background: white;
            width: 400px;
            padding: 35px;
            border-radius: 15px;
            text-align: center;
        }

        .signup-form h2 {
            margin-bottom: 25px;
        }

        .signup-form input {
            width: 100%;
            padding: 13px;
            margin: 10px 0;
            background: #eee;
            border: none;
            border-radius: 5px;
        }

        .signup-form button {
            width: 100%;
            padding: 13px;
            margin-top: 15px;
            background: #ff512f;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 17px;
            cursor: pointer;
        }

        .signup-form a {
            color: #ed008c;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="signup-form">

    <h2>Create Account</h2>

    <?php if($error != "") { ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="tel"
               name="phone"
               placeholder="Phone Number"
               pattern="[0-9]{10}"
               maxlength="10"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               minlength="6"
               required>

        <input type="password"
               name="confirm"
               placeholder="Confirm Password"
               minlength="6"
               required>

        <button type="submit" name="signup">
            SIGN UP
        </button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>
